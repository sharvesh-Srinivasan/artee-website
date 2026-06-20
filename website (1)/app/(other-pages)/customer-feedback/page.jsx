"use client";

import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Testimonials2 from "@/components/otherPages/Testimonials2";
import React, { useEffect, useState } from "react";
import Link from "next/link";
import Topbar3 from "@/components/headers/Topbar3";
import Loader from "@/components/common/Loader"; // Use your loader spinner component

export default function CustomerFeedbackPage() {
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    async function fetchReviews() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/reviews`, {
          cache: "no-store",
        });
        if (!res.ok) throw new Error("Network response was not ok");

        const json = await res.json();

        if (Array.isArray(json.data)) {
          const normalized = json.data.map((item) => ({
            ...item,
            customer_image:
              item.customer_image && typeof item.customer_image === "string"
                ? item.customer_image
                : "/images/default-user.jpg",
          }));
          setReviews(normalized);
        } else {
          setReviews([]);
        }
      } catch (err) {
        console.error("Failed to fetch reviews:", err);
        setError("Failed to load customer feedbacks.");
      } finally {
        setLoading(false);
      }
    }

    fetchReviews();
  }, []);

  return (
    <>
      <Topbar3 />
      <Header1 />
      <div
        className="page-title"
        style={{ backgroundImage: "url(/images/section/page-title.jpg)" }}
      >
        <div className="container-full">
          <div className="row">
            <div className="col-12">
              <h3 className="heading text-center">Customer Feedbacks</h3>
              <ul className="breadcrumbs d-flex align-items-center justify-content-center">
                <li>
                  <Link className="link" href={`/`}>
                    Homepage
                  </Link>
                </li>
                <li>
                  <i className="icon-arrRight" />
                </li>
                <li>
                  <a className="link" href="#">
                    Pages
                  </a>
                </li>
                <li>
                  <i className="icon-arrRight" />
                </li>
                <li>Customer Feedbacks</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      {loading ? (
        <Loader />
      ) : error ? (
        <p className="text-center mt-10 text-red-600">{error}</p>
      ) : reviews.length ? (
        <Testimonials2 reviews={reviews} />
      ) : (
        <p className="text-center mt-10">No customer feedbacks found.</p>
      )}

      <Footer1 />
    </>
  );
}
