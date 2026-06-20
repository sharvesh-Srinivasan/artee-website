"use client";
import { allProducts } from "@/data/products";
import { openCartModal } from "@/utlis/openCartModal";
import { openWistlistModal } from "@/utlis/openWishlist";
import React, { useEffect, useState, useContext } from "react";
import axios from "axios";

const dataContext = React.createContext();
export const useContextElement = () => useContext(dataContext);

const API_URL = process.env.NEXT_PUBLIC_API_URL;

export default function Context({ children }) {
  const [cartProducts, setCartProducts] = useState([]);
  const [wishList, setWishList] = useState([]);
  const [compareItem, setCompareItem] = useState([]);
  const [quickViewItem, setQuickViewItem] = useState(allProducts[0]);
  const [quickAddItem, setQuickAddItem] = useState(1);
  const [totalPrice, setTotalPrice] = useState(0);
  const [userToken, setUserToken] = useState(null);
  const [errorMessage, setErrorMessage] = useState("");
  // ✅ guest token
  const getGuestToken = () => {
    let token = localStorage.getItem("guest_token");
    if (!token) {
      token = crypto.randomUUID();
      localStorage.setItem("guest_token", token);
    }
    return token;
  };

  // ✅ common axios headers
  const getAuthHeaders = () => {
    if (userToken) {
      return { Authorization: `Bearer ${userToken}` };
    }
    return {};
  };

  // ✅ Fetch cart
  const fetchCart = async () => {
    try {
      const params = userToken ? {} : { guest_token: getGuestToken() };
      const res = await axios.get(`${API_URL}/cart`, {
        params,
        headers: getAuthHeaders(),
      });

      console.log("Cart API response:", res.data);
      setCartProducts(res.data.cartItems ?? res.data ?? []);

    } catch (error) {
      console.error("Error fetching cart:", error.response?.data || error.message);
    }
  };

  useEffect(() => {
    fetchCart();
  }, [userToken]);

  useEffect(() => {
    const subtotal = cartProducts.reduce((acc, p) => {
      const price = parseFloat(p.price ?? p.product?.price ?? 0);
      return acc + (p.quantity * price);
    }, 0);

    setTotalPrice(subtotal);
  }, [cartProducts]);



  const addProductToCart = async (id, qty = 1, isModal = true) => {
    try {
      setErrorMessage(""); // clear previous error
      const body = {
        productId: id,
        quantity: qty,
        ...(userToken ? {} : { guest_token: getGuestToken() }),
      };

      await axios.post(`${API_URL}/cart/add`, body, { headers: getAuthHeaders() });

      await fetchCart();
      if (isModal) openCartModal();

    } catch (error) {
      if (error.response?.status === 422) {
        // validation errors
        const validationErrors = error.response.data.errors;
        setErrorMessage(Object.values(validationErrors)[0][0]);
      } else if (error.response?.data?.message) {
        // Laravel returned a custom message, e.g., "Login is required"
        setErrorMessage(error.response.data.message);
      } else {
        setErrorMessage("Something went wrong. Please try again.");
      }
      throw error; // allow component to catch if needed
    }
  };



  // ✅ Update quantity
  const updateQuantity = async (id, qty) => {
    try {
      const body = {
        productId: id,
        quantity: qty,
        ...(userToken ? {} : { guest_token: getGuestToken() }),
      };
      await axios.put(`${API_URL}/cart/update`, body, { headers: getAuthHeaders() });
      await fetchCart();
    } catch (error) {
      console.error("Error updating cart:", error.response?.data || error.message);
    }
  };

  const removeFromCart = async (productId) => {
    try {
      const params = userToken ? {} : { guest_token: getGuestToken() };

      await axios.delete(`${API_URL}/cart/remove/${productId}`, {
        params, // 👈 Laravel will get guest_token if no user
        headers: getAuthHeaders(),
      });

      // refresh cart
      await fetchCart();

    } catch (error) {
      console.error("Error removing item:", error.response?.data || error.message);
    }
  };


  const isAddedToCartProducts = (id) => cartProducts.some((p) => p.id == id);

  const handleWishlist = async (productId) => {
    const token = localStorage.getItem("token");
    if (!token) {
      alert("Please login first to use wishlist.");
      return;
    }

    try {
      if (isAddedtoWishlist(productId)) {
        await axios.delete(`${API_URL}/wishlist/${productId}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        removeFromWishlist(productId);
      } else {
        await axios.post(
          `${API_URL}/wishlist`,
          { product_id: productId },
          { headers: { Authorization: `Bearer ${token}` } }
        );
        addToWishlist(productId);
      }
    } catch (err) {
      console.error("Wishlist API error:", err.response?.data || err.message);
    }
  };




  // ================= Wishlist =================
  const addToWishlist = (productId, action = "add") => {
    setWishList((prev) => {
      if (action === "remove") {
        return prev.filter((id) => id !== productId);
      }
      if (!prev.includes(productId)) {
        return [...prev, productId];
      }
      return prev;
    });
  };



  // inside ContextProvider
const updateCartQuantity = async (productId, quantity, guestToken = null) => {
  try {
const res = await axios.get(
  `${process.env.NEXT_PUBLIC_API_URL}/cart/update/${productId}`,
  {
    params: {
      quantity,
      guest_token: !userToken ? getGuestToken() : undefined,
    },
    withCredentials: true,
    headers: {
      "Content-Type": "application/json",
    },
  }
);


    // success response
    console.log("Cart updated:", res.data);

    // refresh cart after update
    fetchCart();
  } catch (err) {
    if (err.response) {
      console.error("Failed to update cart:", err.response.data);
    } else {
      console.error("Error updating cart:", err.message);
    }
  }
};



  const removeFromWishlist = (id) =>
    setWishList((pre) => pre.filter((elm) => elm !== id));


  const isAddedtoWishlist = (id) => wishList.includes(id);

  // ================= Compare =================
  const addToCompareItem = (id) => {
    if (!compareItem.includes(id)) {
      setCompareItem((pre) => [...pre, id]);
    }
  };

  const removeFromCompareItem = (id) =>
    setCompareItem((pre) => pre.filter((elm) => elm !== id));

  const isAddedtoCompareItem = (id) => compareItem.includes(id);

  // ================= Persist wishlist =================
  useEffect(() => {
    const items = JSON.parse(localStorage.getItem("wishlist"));
    if (items?.length) setWishList(items);
  }, []);

  useEffect(() => {
    localStorage.setItem("wishlist", JSON.stringify(wishList));
  }, [wishList]);



  const contextElement = {
    cartProducts,
    setCartProducts,
    totalPrice,
    addProductToCart,
    updateQuantity,
    removeFromCart,
    isAddedToCartProducts,
    fetchCart,
    updateCartQuantity,
    // login
    userToken,
    setUserToken, // ✅ set this after login

    // wishlist
    addToWishlist,
    removeFromWishlist,
    isAddedtoWishlist,
    wishList,
    handleWishlist,

    // compare
    addToCompareItem,
    removeFromCompareItem,
    isAddedtoCompareItem,
    compareItem,

    // quick view/add
    quickViewItem,
    setQuickViewItem,
    quickAddItem,
    setQuickAddItem,

    getAuthHeaders,    // ✅ add this
    getGuestToken,     // ✅ add this
    userToken,
  };

  return (
    <dataContext.Provider value={contextElement}>
      {children}
    </dataContext.Provider>
  );
}
