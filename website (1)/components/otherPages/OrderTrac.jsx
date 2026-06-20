"use client";
import React, { useState } from "react";
import Link from "next/link";
import { useRoutes } from "@/hooks/useRoutes";


export default function OrderTrac() {
  const [orderId, setOrderId] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [orderDetails, setOrderDetails] = useState(null);
  const { routes } = useRoutes();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError(null);
    setOrderDetails(null);

    try {
      const res = await fetch(
        `${process.env.NEXT_PUBLIC_API_URL}/order-tracking`,
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ order_id: orderId }),
        }
      );

      const data = await res.json();

      if (!res.ok) {
        setError(data.error || "Something went wrong");
        return;
      }

      setOrderDetails(data);
    } catch (err) {
      setError("Failed to connect to server");
    } finally {
      setLoading(false);
    }
  };

  // Render error messages
  const renderErrors = () => {
    if (!error) return null;

    if (typeof error === "string") {
      return <p className="text-red-500">{error}</p>;
    }

    // Validation errors object
    return (
      <ul className="text-red-500 list-disc pl-5 space-y-1">
        {Object.entries(error).map(([field, messages]) =>
          messages.map((msg, idx) => <li key={field + idx}>{msg}</li>)
        )}
      </ul>
    );
  };

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="login-wrap tracking-wrap">
          {/* LEFT SIDE FORM */}
          <div className="left">
            <div className="heading">
              <h4 className="mb_8">Order Tracking</h4>
              <p>
                To track your order please enter your Order ID in the box below
                and press the "Track" button.
              </p>
            </div>

            <form onSubmit={handleSubmit} className="form-login">
              <div className="wrap">
                <fieldset>
                  <input
                    type="text"
                    placeholder="Enter order ID*"
                    value={orderId}
                    onChange={(e) => setOrderId(e.target.value)}
                  />
                </fieldset>
              </div>
              <div className="button-submit">
                <button
                  className="tf-btn btn-fill"
                  type="submit"
                  disabled={loading}
                >
                  <span className="text">
                    {loading ? "Tracking..." : "Track Order"}
                  </span>
                </button>
              </div>
            </form>

            {/* ERROR MESSAGES */}
            <div className="mt-4">{renderErrors()}</div>

            {/* ORDER DETAILS */}
            {orderDetails && (
              <div className="order-details p-4 border rounded mt-4 bg-gray-50">
                <h5 className="font-semibold mb-3">Order Details</h5>
                <ul className="space-y-2 text-sm">
                  <li>
                    <strong>Order ID:</strong> {orderDetails.order_id}
                  </li>
                  <li>
                    <strong>Shipping Method:</strong>{" "}
                    {orderDetails.shipping_method}
                  </li>
                  <li>
                    <strong>Carrier:</strong> {orderDetails.carrier}
                  </li>
                  <li>
                    <strong>Tracking Number:</strong>{" "}
                    {orderDetails.tracking_number}
                  </li>
                  <li>
                    <strong>Tracking Link:</strong>{" "}
                    <a
                      href={orderDetails.tracking_link}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="text-blue-600 underline"
                    >
                      {orderDetails.tracking_link}
                    </a>
                  </li>
                  <li>
                    <strong>Status:</strong> {orderDetails.shipping_status}
                  </li>
                  <li>
                    <strong>Shipping Date:</strong> {orderDetails.shipping_date}
                  </li>
                  <li>
                    <strong>Estimated Delivery:</strong>{" "}
                    {orderDetails.estimated_delivery}
                  </li>
                </ul>
              </div>
            )}
          </div>

          {/* RIGHT SIDE LOGIN PROMPT */}
          <div className="right">
            <h4 className="mb_8">Already have an account?</h4>
            <p className="text-secondary">
              Welcome back. Sign in to access your personalized experience,
              saved preferences, and more. We're thrilled to have you with us
              again!
            </p>
            <Link href={routes.login} className="tf-btn btn-fill">
              <span className="text">Login</span>
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
