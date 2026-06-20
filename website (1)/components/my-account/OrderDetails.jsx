"use client";
import React, { useState, useEffect } from "react";
import { useSearchParams, useRouter } from "next/navigation";

export default function OrderDetails() {
  const searchParams = useSearchParams();
  const router = useRouter();
  const orderId = searchParams.get("id");
  const [activeTab, setActiveTab] = useState(1);
  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    if (!orderId) return;

    const fetchOrder = async () => {
      try {
        const token = localStorage.getItem("token"); // or wherever you store it
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/orders/${orderId}`, {
          method: "GET",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "Authorization": `Bearer ${token}`,
          },
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Failed to fetch order");
        setOrder(data.order);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchOrder();
  }, [orderId]);

  if (loading) return <p className="text-center mt-4">Loading order details...</p>;
  if (error) return <p className="text-center mt-4 text-red-500">{error}</p>;
  if (!order) return <p className="text-center mt-4">Order not found</p>;

  return (
    <div className="my-account-content">
      <div className="account-order-details">
        <div className="wd-form-order">
          {/* Order Header */}
          <div className="order-head">
            <div className="content">
              <div className="badge">{order.status}</div>
              <h6 className="mt-8 fw-5">Order #{order.id}</h6>
              <p className="text-2 mt-2">Placed on {order.created_at}</p>
            </div>
          </div>

          {/* Basic Info Grid */}
          <div className="tf-grid-layout md-col-2 gap-15 mt-6">
            <div className="item">
              <div className="text-2 text_black-2">Total Amount</div>
              <div className="text-2 mt_4 fw-6">${order.total_amount}</div>
            </div>
            <div className="item">
              <div className="text-2 text_black-2">Discount</div>
              <div className="text-2 mt_4 fw-6">${order.discount}</div>
            </div>
            <div className="item">
              <div className="text-2 text_black-2">Final Amount</div>
              <div className="text-2 mt_4 fw-6">${order.final_amount}</div>
            </div>
            <div className="item">
              <div className="text-2 text_black-2">Address</div>
              <div className="text-2 mt_4 fw-6">
                {order.address.line1}, {order.address.city}, {order.address.state}, {order.address.pincode}
              </div>
            </div>
          </div>

          {/* Tabs */}
          <div className="widget-tabs style-3 widget-order-tab mt-6">
            <ul className="widget-menu-tab">
              <li
                className={`item-title ${activeTab === 1 ? "active" : ""}`}
                onClick={() => setActiveTab(1)}
              >
                <span className="inner">Order Items</span>
              </li>
              <li
                className={`item-title ${activeTab === 2 ? "active" : ""}`}
                onClick={() => setActiveTab(2)}
              >
                <span className="inner">Summary</span>
              </li>
            </ul>

            <div className="widget-content-tab mt-4">
              {/* Order Items Tab */}
              <div className={`widget-content-inner ${activeTab === 1 ? "active" : ""}`}>
                <ul className="order-items-list">
                  {order.items.map((item, index) => (
                    <li key={index} className="mb-3">
                      <div className="fw-6 text-blue-600 cursor-pointer"
                           onClick={() => router.push(`/product-detail/${item.product_id}`)}>
                        {item.product_name}
                      </div>
                      <div>Quantity: {item.quantity}</div>
                    </li>
                  ))}
                </ul>
              </div>

              {/* Summary Tab */}
              <div className={`widget-content-inner ${activeTab === 2 ? "active" : ""}`}>
                <div className="text-2 mt-2">
                  <div>Total Amount: ${order.total_amount}</div>
                  <div>Discount: ${order.discount}</div>
                  <div>Final Amount: ${order.final_amount}</div>
                  <div>Payment Status: {order.payment_status}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
