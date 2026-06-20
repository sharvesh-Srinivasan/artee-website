"use client";
import React, { useState } from "react";
import Image from "next/image";

export default function Testimonials2({ reviews }) {
  const [currentPage, setCurrentPage] = useState(1);
  const reviewsPerPage = 10;

  // Calculate total pages
  const totalPages = Math.ceil(reviews.length / reviewsPerPage);

  // Slice reviews for current page
  const currentReviews = reviews.slice(
    (currentPage - 1) * reviewsPerPage,
    currentPage * reviewsPerPage
  );

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="tf-grid-layout md-col-3 mb_30">
          {currentReviews.map((review, index) => (
            <div
              key={index}
              className="testimonial-item style-4 wow fadeInUp"
              data-wow-delay={`${index * 0.1}s`}
            >
              <div className="content-top">
                <div className="box-icon">
                  <i className="icon icon-quote" />
                </div>
                <div className="text-title">{review.product_title}</div>
                <p className="text-secondary">{review.review}</p>

                <div className="box-rate-author">
                  <div className="box-author d-flex align-items-center gap-10">
                    {review.customer_image && review.customer_image !== "http://127.0.0.1:8000" ? (
                      <Image
                        alt={review.customer_name}
                        src={review.customer_image}
                        width={40}
                        height={40}
                        className="rounded-circle"
                        style={{ height: "40px", width: "40px", objectFit: "cover" }}
                      />
                    ) : (
                      <div className="box-avt">
                        <div className="avatar avt-60 round">
                          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" ></g><g id="SVGRepo_tracerCarrier"></g><g id="SVGRepo_iconCarrier"> <path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#000000" ></path> </g></svg>

                        </div>
                      </div>
                    )}
                    <div className="text-title author">{review.customer_name}</div>
                  </div>

                  <div className="list-star-default">
                    {Array.from({ length: 5 }).map((_, starIndex) => (
                      <i
                        key={starIndex}
                        className="icon icon-star"
                        style={{ color: starIndex < review.rating ? "red" : "#ccc" }}
                      />
                    ))}
                  </div>
                </div>

                <div className="review-product-image mt-10">
                  <img
                    src={review.product_image}
                    alt={review.product_title}
                    style={{ height: "200px", width: "100px", objectFit: "cover" }}
                    className="w-100 rounded"
                  />
                </div>
              </div>
            </div>
          ))}
        </div>

        {/* Pagination Controls */}
        <ul className="wg-pagination justify-content-center mt-30">
          {Array.from({ length: totalPages }).map((_, i) => (
            <li key={i}>
              <button
                onClick={() => setCurrentPage(i + 1)}
                className={`pagination-item text-button ${currentPage === i + 1 ? "active" : ""}`}
              >
                {i + 1}
              </button>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
