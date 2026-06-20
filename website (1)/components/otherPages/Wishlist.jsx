"use client";

import { useContextElement } from "@/context/Context";
import { useEffect, useState } from "react";
import ProductCard1 from "../productCards/ProductCard1";
import Pagination from "../common/Pagination";
import Link from "next/link";
import axios from "axios";

const API_URL = process.env.NEXT_PUBLIC_API_URL;

export default function Wishlist() {
  const { wishList } = useContextElement();
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  // ✅ Fetch wishlist products from API
  const fetchWishlistProducts = async () => {
    const token = localStorage.getItem("token");

    if (!token) {
      setLoading(false);
      setItems([]);
      return;
    }

    try {
      const res = await axios.get(`${API_URL}/wishlist`, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      console.log("Wishlist API response:", res.data);

      // ✅ Only set the product objects inside 'wishlist'
      setItems(res.data?.wishlist || []);
    } catch (err) {
      console.error("Error fetching wishlist:", err.response?.data || err.message);
      setError("Failed to load wishlist.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchWishlistProducts();
  }, [wishList]);

  if (loading) {
    return (
      <section className="flat-spacing">
        <div className="container p-5 text-center">Loading your wishlist...</div>
      </section>
    );
  }

  return (
    <section className="flat-spacing">
      <div className="container">
        {items.length ? (
          <div className="tf-grid-layout tf-col-2 md-col-3 xl-col-4">
            {items.map((item, i) => (
              <ProductCard1 key={i} product={item.product} />
            ))}

            {/* Optional Pagination */}
            {/* <ul className="wg-pagination justify-content-center">
              <Pagination />
            </ul> */}
          </div>
        ) : (
          <div className="p-5 text-center">
            {error || (
              <>
                Your wishlist is empty. Start adding your favorite products to save them
                for later!{" "}
                <Link className="btn-line" href="/shop-default-grid">
                  Explore Products
                </Link>
              </>
            )}
          </div>
        )}
      </div>
    </section>
  );
}
