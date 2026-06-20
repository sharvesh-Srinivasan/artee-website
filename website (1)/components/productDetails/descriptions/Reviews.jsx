"use client";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import axios from "axios";

export default function Reviews({ productId }) {
  const [reviews, setReviews] = useState([]);
  const [stats, setStats] = useState({ total: 0, average_rating: 0, star_counts: {} });
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);

  // Form state
  const [rating, setRating] = useState(0);
  const [title, setTitle] = useState("");
  const [reviewText, setReviewText] = useState("");
  const [customerName, setCustomerName] = useState("");
  const [customerEmail, setCustomerEmail] = useState("");
  const [savingInfo, setSavingInfo] = useState(false);
  const [submitError, setSubmitError] = useState("");
  const [submitSuccess, setSubmitSuccess] = useState("");

  useEffect(() => {
    async function fetchReviews() {
      try {
        // Use product-specific endpoint for better performance
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/reviews/product/${productId}`);
        if (!res.ok) throw new Error("Failed to fetch reviews");
        const data = await res.json();

        setReviews(data.data || []);
        setStats(data.stats || { total: 0, average_rating: 0, star_counts: {} });
      } catch (err) {
        console.error(err);
      } finally {
        setLoading(false);
      }
    }
    if (productId) {
      fetchReviews();
    }
  }, [productId]);

  if (loading) return <p>Loading reviews...</p>;

  const totalReviews = stats.total;
  const averageRating = stats.average_rating?.toFixed(1) || "0.0";

  const starCounts = [5, 4, 3, 2, 1].map((star) => ({
    star,
    count: stats.star_counts?.[star] || 0,
  }));

  // Submit handler
  const handleSubmit = async (e) => {
    e.preventDefault();
    setSubmitError("");
    setSubmitSuccess("");

    if (!rating) {
      setSubmitError("Please select a rating.");
      return;
    }

    if (!reviewText.trim() || !customerName.trim() || !customerEmail.trim()) {
      setSubmitError("Please fill all required fields.");
      return;
    }

    setSavingInfo(true);

    try {
      const res = await axios.post(
        `${process.env.NEXT_PUBLIC_API_URL}/reviews/store`,
        {
          customer_name: customerName,
          product_id: productId,
          rating,
          review: reviewText,
        },
        {
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
          }
        }
      );

      // Show this custom success message
      setSubmitSuccess("Review created, admin will review it.");

      // Reset form fields and hide form
      setRating(0);
      setTitle("");
      setReviewText("");
      setCustomerName("");
      setCustomerEmail("");
      setShowForm(false);

    } catch (error) {
      console.error(error);
      setSubmitError(
        error.response?.data?.message || "Failed to submit review."
      );
    } finally {
      setSavingInfo(false);
    }
  };


  return (
    <>
      {/* Summary */}
      <div className="tab-reviews-heading">
        <div className="text-center">
          <div className="number title-display">{averageRating}</div>
          <div className="list-star">
            {[...Array(5)].map((_, i) => (
              <i key={i} className="icon icon-star" />
            ))}
          </div>
          <p>({totalReviews} Ratings)</p>
        </div>

        <div className="rating-score">
          {starCounts.map(({ star, count }) => {
            const percentage = totalReviews === 0 ? 0 : (count / totalReviews) * 100;
            return (
              <div key={star} className="item">
                <div className="number-1 text-caption-1">{star}</div>
                <i className="icon icon-star" />
                <div
                  className="line-bg"
                  style={{
                    background: "#e0e0e0",
                    borderRadius: "4px",
                    overflow: "hidden",
                  }}
                >
                  <div
                    style={{
                      width: `${percentage}%`,
                      background: "black",
                      height: "8px",
                      borderRadius: "4px",
                    }}
                  />
                </div>
                <div className="number-2 text-caption-1">{count}</div>
              </div>
            );
          })}
        </div>

        <div>
          {showForm ? (
            <div
              className="btn-style-4 text-btn-uppercase letter-1 btn-comment-review btn-cancel-review"
              onClick={() => setShowForm(false)}
            >
              Cancel Review
            </div>
          ) : (
            <div
              className="btn-style-4 text-btn-uppercase letter-1 btn-comment-review btn-write-review"
              onClick={() => setShowForm(true)}
            >
              Write a review
            </div>
          )}
        </div>
      </div>

      {/* Reviews list */}
      <div className="reply-comment style-1 cancel-review-wrap">
        <div className="d-flex mb_24 gap-20 align-items-center justify-content-between flex-wrap">
          <h4>{totalReviews} Comments</h4>
        </div>

        <div className="reply-comment-wrap">
          {totalReviews === 0 && <p>No reviews found.</p>}
          {reviews.map((review) => (
            <div
              key={review.id}
              className={`reply-comment-item ${review.reply ? "type-reply" : ""}`}
            >
              <div className="user">
                <div className="image">
                  {review.customer_image && typeof review.customer_image === 'string' && review.customer_image.trim() !== '' ? (
                    <Image
                      alt={review.customer_name || "User avatar"}
                      src={review.customer_image}
                      width={104}
                      height={104}
                      style={{ borderRadius: "50%" }}
                    />
                  ) : (
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                  )}


                </div>
                <div>
                  <h6>
                    <a href="#" className="link">
                      {review.customer_name}
                    </a>
                  </h6>
                  <div className="day text-secondary-2 text-caption-1">
                    {new Date(review.review_date).toLocaleDateString()} &nbsp;-
                  </div>
                </div>
              </div>
              <p className="text-secondary">{review.review}</p>
            </div>
          ))}
        </div>
      </div>

      {/* Review form */}
      {showForm && (
        <form
          className="form-write-review write-review-wrap"
          style={{ display: "block" }}
          onSubmit={handleSubmit}
        >
          <div className="heading">
            <h4>Write a review:</h4>
            <div className="list-rating-check">
              {[5, 4, 3, 2, 1].map((star) => (
                <React.Fragment key={star}>
                  <input
                    type="radio"
                    id={`star${star}`}
                    name="rate"
                    value={star}
                    checked={rating === star}
                    onChange={() => setRating(star)}
                  />
                  <label htmlFor={`star${star}`} />
                </React.Fragment>
              ))}
            </div>
          </div>

          <div className="mb_32">


            <div className="mb_8">Review</div>
            <fieldset className="d-flex mb_20">
              <textarea
                rows={4}
                placeholder="Write your comment here"
                required
                value={reviewText}
                onChange={(e) => setReviewText(e.target.value)}
              />
            </fieldset>

            <div className="cols mb_20">
              <fieldset>
                <input
                  type="text"
                  placeholder="Your Name (Public)"
                  required
                  value={customerName}
                  onChange={(e) => setCustomerName(e.target.value)}
                />
              </fieldset>
              <fieldset>
                <input
                  type="email"
                  placeholder="Your Email (Private)"
                  required
                  value={customerEmail}
                  onChange={(e) => setCustomerEmail(e.target.value)}
                />
              </fieldset>
            </div>

          </div>

          {submitError && <p style={{ color: "red" }}>{submitError}</p>}
          {submitSuccess && <p style={{ color: "green" }}>{submitSuccess}</p>}

          <div className="button-submit">
            <button className="text-btn-uppercase" type="submit" disabled={savingInfo}>
              {savingInfo ? "Submitting..." : "Submit Reviews"}
            </button>
          </div>
        </form>
      )}
    </>
  );
}
