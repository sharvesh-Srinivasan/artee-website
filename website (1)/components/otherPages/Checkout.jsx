"use client";

import { useContextElement } from "@/context/Context";
import Image from "next/image";
import Link from "next/link";
import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import axios from "axios";

export default function Checkout() {
  const { cartProducts, totalPrice, fetchCart, userToken, getGuestToken, getAuthHeaders } =
    useContextElement();
  const router = useRouter();

  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState("");
  const [taxes, setTaxes] = useState([]);
  const [selectedTax, setSelectedTax] = useState(0);
  const [selectedTaxId, setSelectedTaxId] = useState(null);


  const [formData, setFormData] = useState({
    username_or_email: "",
    password: "",
  });

  // Coupon states
  const [couponCode, setCouponCode] = useState("");
  const [appliedCoupon, setAppliedCoupon] = useState(null);
  const [couponMessage, setCouponMessage] = useState("");
  const [discount, setDiscount] = useState(0);
  const [couponLoading, setCouponLoading] = useState(false);

  const [submitted, setSubmitted] = useState(false); // Track form submission

  const [address, setAddress] = useState({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    country: "USA", // fixed
    state: "",
    city: "",
    street: "",
    postal_code: "",
    note: "",
  });

  const API_URL = process.env.NEXT_PUBLIC_API_URL;

  // ✅ Calculate shipping & totals
  const totalQuantity = cartProducts.reduce((sum, item) => sum + item.quantity, 0);
  const shippingAmount = totalQuantity > 0 ? Math.ceil(totalQuantity / 3) * 15 : 0;
  const subtotal = Number(totalPrice || 0);
  const discountedTotal = subtotal - Number(discount || 0);
  const withShipping = discountedTotal + shippingAmount;
  const taxAmount = (withShipping * selectedTax) / 100;
  const finalTotal = withShipping + taxAmount;

  // Get logged-in user from localStorage
  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    if (storedUser) setUser(JSON.parse(storedUser));
  }, []);

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData({ ...formData, [name]: value });
  };

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoading(true);
    setErrorMessage("");

    try {
      const res = await fetch(`${API_URL}/login`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(formData),
      });

      const data = await res.json();

      if (!res.ok) {
        setErrorMessage(data.message || "Login failed");
        return;
      }

      localStorage.setItem("token", data.token);
      localStorage.setItem("user", JSON.stringify(data.user));
      setUser(data.user);
      router.refresh();
    } catch (err) {
      setErrorMessage(err.message);
    } finally {
      setLoading(false);
    }
  };

  // Coupon functions
  const applyCoupon = async () => {
    setCouponLoading(true);
    try {
      const guestToken = getGuestToken();
      const res = await axios.post(`${API_URL}/coupons/apply`, {
        code: couponCode,
        ...(guestToken ? { guest_token: guestToken } : {}),
      });

      if (!res.data.error) {
        const coupon = res.data.coupon;
        const discountAmount = res.data.cart_summary.discount;

        setCouponMessage(res.data.message);
        setDiscount(discountAmount);
        setAppliedCoupon(coupon);

        localStorage.setItem("applied_coupon", JSON.stringify(coupon));
        localStorage.setItem("coupon_discount", discountAmount);
        setCouponCode("");
        fetchCart();
      } else {
        setCouponMessage(res.data.message);
        setDiscount(0);
      }
    } catch (err) {
      setCouponMessage(err.response?.data?.message || "Something went wrong");
      setDiscount(0);
    } finally {
      setCouponLoading(false);
    }
  };

  const removeCoupon = async () => {
    setCouponLoading(true);
    try {
      const guestToken = getGuestToken();
      const res = await axios.post(`${API_URL}/coupons/remove`, {
        code: appliedCoupon.code,
        ...(guestToken ? { guest_token: guestToken } : {}),
      });

      if (!res.data.error) {
        setCouponMessage(res.data.message);
        setDiscount(0);
        setAppliedCoupon(null);

        localStorage.removeItem("applied_coupon");
        localStorage.removeItem("coupon_discount");

        fetchCart();
      } else {
        setCouponMessage(res.data.message);
      }
    } catch (err) {
      setCouponMessage(err.response?.data?.message || "Failed to remove coupon");
    } finally {
      setCouponLoading(false);
    }
  };

  // Handle payment
  const handlePayment = async () => {
    setSubmitted(true); // mark as submitted
    setErrorMessage("");
    setLoading(true);

    // Required fields
    const requiredFields = [
      "first_name",
      "last_name",
      "email",
      "phone",
      "city",
      "street",
      "state",
      "postal_code",
    ];

    for (const field of requiredFields) {
      if (!address[field]) {
        setErrorMessage(`Please fill in your ${field.replace("_", " ")}`);
        setLoading(false);
        return;
      }
    }

    try {
      const guestTokenPayload = userToken ? {} : { guest_token: getGuestToken() };

      // 1️⃣ Create Order
      const placeOrderBody = {
        payment_method: "square",
        coupon_code: appliedCoupon?.code || null,
        coupon_id: appliedCoupon?.id || null,   
        discount: discount,                     
        address,
        shipping_amount: shippingAmount,
        tax_id: selectedTaxId,                  
        tax_amount: taxAmount,                  
        final_amount: finalTotal,
        ...guestTokenPayload,
      };

      const orderResponse = await axios.post(
        `${API_URL}/placeOrder`,
        placeOrderBody,
        {
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${localStorage.getItem("token")}`,
          },
        }
      );

      const order = orderResponse.data.order;

      if (!order?.id) throw new Error("Order creation failed.");

      // 2️⃣ Trigger Square payment
      const paySquareBody = {
        source_id: "cnon:card-nonce-ok",
        amount: order.final_amount,
        currency: "USD",
        order_id: order.id,
        idempotency_key: `order_${order.id}_${Date.now()}`,
        ...guestTokenPayload,
      };

      const paymentResponse = await axios.post(
        `${API_URL}/pay/square`,
        paySquareBody,
        { headers: getAuthHeaders() }
      );

      if (paymentResponse.data?.payment_link) {
        window.location.href = paymentResponse.data.payment_link;
        localStorage.removeItem("appliedCoupon");
      } else {
        throw new Error("Payment link not received.");
      }
    } catch (error) {
      console.error("Payment error:", error.response?.data || error.message);
      setErrorMessage(
        error.response?.data?.message || error.message || "Payment failed. Please try again."
      );
    } finally {
      setLoading(false);
    }
  };

  // Rehydrate coupon on refresh
  useEffect(() => {
    const storedCoupon = localStorage.getItem("applied_coupon");
    const storedDiscount = localStorage.getItem("coupon_discount");

    if (storedCoupon) {
      setAppliedCoupon(JSON.parse(storedCoupon));
      setDiscount(parseFloat(storedDiscount) || 0);
      setCouponMessage(`Coupon ${JSON.parse(storedCoupon).code} re-applied`);
    }
  }, []);

useEffect(() => {
  const fetchTaxes = async () => {
    try {
      const res = await axios.get(`${API_URL}/taxes`);
      if (res.data) setTaxes(res.data);
    } catch (err) {
      console.error("Failed to fetch taxes:", err.message);
    }
  };
  fetchTaxes();
}, []);


  return (
    <section>
      <div className="container">
        <div className="row">
          <div className="col-xl-6">
            <div className="flat-spacing tf-page-checkout">
              {/* Login Section */}
              <div className="wrap">
                {!user ? (
                  <>
                    <div className="title-login">
                      <p>Already have an account?</p>
                      <Link href={`/login`} className="text-button">
                        Login here
                      </Link>
                    </div>
                    <form className="login-box" onSubmit={handleLogin}>
                      <div className="grid-2">
                        <input
                          type="text"
                          name="username_or_email"
                          placeholder="Your name/Email"
                          value={formData.username_or_email}
                          onChange={handleChange}
                        />
                        <input
                          type="password"
                          name="password"
                          placeholder="Password"
                          value={formData.password}
                          onChange={handleChange}
                        />
                      </div>
                      {errorMessage && (
                        <p className="text-danger mt-2">{errorMessage}</p>
                      )}
                      <button className="tf-btn" type="submit" disabled={loading}>
                        <span className="text">
                          {loading ? "Logging in..." : "Login"}
                        </span>
                      </button>
                    </form>
                  </>
                ) : (
                  <p className="text-green-600">
                    Welcome back, {user.name || user.username}!
                  </p>
                )}
              </div>

              {/* Address Form */}
              <div className="wrap">
                <h5 className="title">Information</h5>
                <form className="info-box" onSubmit={(e) => e.preventDefault()}>
                  {/* first & last name */}
                  <div className="grid-2">
                    <div>
                      <input
                        type="text"
                        placeholder="First Name*"
                        value={address.first_name}
                        onChange={(e) =>
                          setAddress({ ...address, first_name: e.target.value })
                        }
                      />
                      {submitted && !address.first_name && (
                        <p className="text-danger text-sm">First Name is required</p>
                      )}
                    </div>
                    <div>
                      <input
                        type="text"
                        placeholder="Last Name*"
                        value={address.last_name}
                        onChange={(e) =>
                          setAddress({ ...address, last_name: e.target.value })
                        }
                      />
                      {submitted && !address.last_name && (
                        <p className="text-danger text-sm">Last Name is required</p>
                      )}
                    </div>
                  </div>

                  {/* email & phone */}
                  <div className="grid-2">
                    <div>
                      <input
                        type="text"
                        placeholder="Email Address*"
                        value={address.email}
                        onChange={(e) =>
                          setAddress({ ...address, email: e.target.value })
                        }
                      />
                      {submitted && !address.email && (
                        <p className="text-danger text-sm">Email is required</p>
                      )}
                    </div>
                    <div>
                      <input
                        type="text"
                        placeholder="Phone Number*"
                        value={address.phone}
                        onChange={(e) =>
                          setAddress({ ...address, phone: e.target.value })
                        }
                      />
                      {submitted && !address.phone && (
                        <p className="text-danger text-sm">Phone is required</p>
                      )}
                    </div>
                  </div>

                  {/* city & street */}
                  <div className="grid-2">
                    <div>
                      <input
                        type="text"
                        placeholder="Town/City*"
                        value={address.city}
                        onChange={(e) =>
                          setAddress({ ...address, city: e.target.value })
                        }
                      />
                      {submitted && !address.city && (
                        <p className="text-danger text-sm">City is required</p>
                      )}
                    </div>
                    <div>
                      <input
                        type="text"
                        placeholder="Street*"
                        value={address.street}
                        onChange={(e) =>
                          setAddress({ ...address, street: e.target.value })
                        }
                      />
                      {submitted && !address.street && (
                        <p className="text-danger text-sm">Street is required</p>
                      )}
                    </div>
                  </div>

                  {/* state & postal code */}
                  <div className="grid-2">
                    <div className="tf-select">
                    <select
                      value={address.state}
                      onChange={(e) => {
                        const selectedState = e.target.value;
                        setAddress({ ...address, state: selectedState });

                        // find tax for this state
                        const stateTax = taxes.find((t) => t.state === selectedState);
                        if (stateTax) {
                          setSelectedTax(parseFloat(stateTax.tax));
                          setSelectedTaxId(stateTax.id); // backend tax id
                        } else {
                          setSelectedTax(0);
                          setSelectedTaxId(null);
                        }
                      }}
                    >
                      <option value="">Choose State</option>
                      {taxes.map((t, i) => (
                        <option key={i} value={t.state}>
                          {t.state}
                        </option>
                      ))}
                    </select>
                    {submitted && !address.state && (
                      <p className="text-danger text-sm">State is required</p>
                    )}
                  </div>


                    <div>
                      <input
                        type="text"
                        placeholder="Postal Code*"
                        value={address.postal_code}
                        onChange={(e) =>
                          setAddress({ ...address, postal_code: e.target.value })
                        }
                      />
                      {submitted && !address.postal_code && (
                        <p className="text-danger text-sm">Postal Code is required</p>
                      )}
                    </div>
                  </div>

                  <div>
                    <textarea
                      placeholder="Write note..."
                      value={address.note}
                      onChange={(e) =>
                        setAddress({ ...address, note: e.target.value })
                      }
                    />
                  </div>
                </form>
              </div>

              {/* Payment Section */}
              <div className="wrap">
                <h5 className="title">Square payment:</h5>
                <form className="form-payment" onSubmit={(e) => e.preventDefault()}>
                  <div className="payment-box" id="payment-box">
                    <div className="payment-item payment-choose-card active">
                      <label
                        htmlFor="credit-card-method"
                        className="payment-header"
                        data-bs-toggle="collapse"
                        data-bs-target="#credit-card-payment"
                        aria-controls="credit-card-payment"
                      >
                        <input
                          type="radio"
                          name="payment-method"
                          className="tf-check-rounded"
                          id="credit-card-method"
                          defaultChecked
                        />
                        <span className="text-title">Square</span>
                      </label>
                      <div
                        id="credit-card-payment"
                        className="collapse show"
                        data-bs-parent="#payment-box"
                      >
                        <div className="payment-body">
                          <p className="text-secondary">
                            After clicking the payment button, you will be redirected to Square's secure checkout to complete your payment.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <button
                    className="tf-btn btn-reset"
                    onClick={handlePayment}
                    disabled={loading}
                  >
                    <span className="text">
                      {loading ? "Processing..." : "Payment"}
                    </span>
                  </button>
                </form>
              </div>
            </div>
          </div>

          {/* Right Sidebar */}
          <div className="col-xl-1">
            <div className="line-separation" />
          </div>
          <div className="col-xl-5">
            <div className="flat-spacing flat-sidebar-checkout">
              <div className="sidebar-checkout-content">
                <h5 className="title">Shopping Cart</h5>
                <div className="list-product">
                  {cartProducts.length ? (
                    cartProducts.map((item, i) => (
                      <div key={i} className="item-product">
                        {/* Product Image */}
                        <Link
                          href={`/product-detail/${item.product?.id}`}
                          className="img-product"
                        >
                          <Image
                            alt={item.product?.title || "Product"}
                            src={item.product?.img_src || "/placeholder.png"}
                            width={100}
                            height={120}
                            className="lazyload"
                          />
                        </Link>

                        {/* Product Content */}
                        <div className="content-box">
                          <div className="info">
                            <Link
                              href={`/product-detail/${item.product?.id}`}
                              className="name-product link text-title"
                            >
                              {item.product?.title}
                            </Link>
                            <div className="variant text-caption-1 text-secondary">
                              {item.size && <span className="size">{item.size}</span>}
                              {item.color && <span className="color"> / {item.color}</span>}
                            </div>
                          </div>
                          <div className="total-price text-button">
                            <span className="count">{item.quantity}</span> x $
                            {parseFloat(item.product?.price || 0).toFixed(2)}
                          </div>
                        </div>
                      </div>
                    ))
                  ) : (
                    <p>Your cart is empty.</p>
                  )}
                </div>

                {/* Discount Section */}
                <div className="sec-discount">
                  {!appliedCoupon ? (
                    <div className="ip-discount-code">
                      <input
                        type="text"
                        placeholder="Add voucher discount"
                        value={couponCode}
                        onChange={(e) => setCouponCode(e.target.value)}
                        disabled={couponLoading}
                      />
                      <button
                        className="tf-btn"
                        onClick={applyCoupon}
                        disabled={couponLoading}
                      >
                        <span className="text">
                          {couponLoading ? "Applying..." : "Apply Code"}
                        </span>
                      </button>
                    </div>
                  ) : (
                    <div className="applied-coupon flex items-center justify-between">
                      <span className="text-green-600">
                        Coupon <b>{appliedCoupon.code}</b> applied!
                      </span>
                      <button
                        className="tf-btn btn-remove ml-2"
                        onClick={removeCoupon}
                        disabled={couponLoading}
                      >
                        <span className="text">
                          {couponLoading ? "Removing..." : "Remove"}
                        </span>
                      </button>
                    </div>
                  )}
                  {couponMessage && <p className="text-sm mt-2">{couponMessage}</p>}
                </div>

                {/* Total Price Section */}
               <div className="sec-total-price">
                  <div className="top">
                    <div className="item d-flex align-items-center justify-content-between text-button">
                      <span>Shipping</span>
                      <span>${shippingAmount.toFixed(2)}</span>
                    </div>
                    <div className="item d-flex align-items-center justify-content-between text-button">
                      <span>Discounts</span>
                      <span>${Number(discount || 0).toFixed(2)}</span> {/* ✅ ensure number */}
                    </div>
                  <div className="item d-flex align-items-center justify-content-between text-button">
                    <span>Tax ({selectedTax}%)</span>
                    <span>${taxAmount.toFixed(2)}</span>
                  </div>
                  </div>

                  <div className="bottom">
                    <h5 className="d-flex justify-content-between">
                      <span>Total</span>
                      <span className="total-price-checkout">
                        ${finalTotal.toFixed(2)}
                      </span>
                    </h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
