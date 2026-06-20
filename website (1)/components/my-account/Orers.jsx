"use client"; // ← Add this at the very top

import React, { useEffect, useState } from "react";
import Link from "next/link";
import axios from "axios";
import { useRoutes } from "@/hooks/useRoutes";

export default function Orders() {
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [lastPage, setLastPage] = useState(1);
  const { routes } = useRoutes();

  useEffect(() => {
    fetchOrders(page);
  }, [page]);

  const fetchOrders = async (pageNumber) => {
    setLoading(true);
    try {
      const token = localStorage.getItem("token"); // Get logged-in user's token
      const response = await axios.get(
        `${process.env.NEXT_PUBLIC_API_URL}/myOrders?page=${pageNumber}&per_page=10`,
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );
      setOrders(response.data.data || []);
      setLastPage(response.data.last_page || 1);
    } catch (error) {
      console.error("Failed to fetch orders:", error);
    } finally {
      setLoading(false);
    }
  };

  const handlePrevPage = () => {
    if (page > 1) setPage(page - 1);
  };

  const handleNextPage = () => {
    if (page < lastPage) setPage(page + 1);
  };

  return (
    <div className="my-account-content">
      <div className="account-orders">
        <div className="wrap-account-order">
          {loading ? (
            <p>Loading orders...</p>
          ) : orders.length === 0 ? (
            <p>No orders found.</p>
          ) : (
            <table>
              <thead>
                <tr>
                  <th className="fw-6">Order</th>
                  <th className="fw-6">Date</th>
                  <th className="fw-6">Status</th>
                  <th className="fw-6">Total</th>
                  <th className="fw-6">Actions</th>
                </tr>
              </thead>
              <tbody>
                {orders.map((order) => (
                  <tr className="tf-order-item" key={order.id}>
                    <td>#{order.id}</td>
                    <td>{order.order_date}</td>
                    <td>{order.status}</td>
                    <td>${order.total_amount} for {order.total_items} item(s)</td>
                    <td>
                      <Link
                        href={`${routes.myAccountOrdersDetails}?id=${order.id}`}
                        className="tf-btn btn-fill radius-4"
                      >
                        <span className="text">View</span>
                      </Link>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}

          {orders.length > 0 && (
            <div className="pagination mt-4 flex justify-center items-center gap-2">
              <button
                onClick={handlePrevPage}
                disabled={page === 1}
                className="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Prev
              </button>

              <span className="px-2 text-sm text-gray-600">
                Page {page} of {lastPage}
              </span>

              <button
                onClick={handleNextPage}
                disabled={page === lastPage}
                className="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Next
              </button>
            </div>
          )}

        </div>
      </div>
    </div>
  );
}
