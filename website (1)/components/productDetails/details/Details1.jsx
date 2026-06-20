"use client";

import axios from "axios";
import React, { useState, useEffect } from "react";
import Slider1 from "../sliders/Slider1";
import QuantitySelect from "../QuantitySelect";
import { useContextElement } from "@/context/Context";
import ProductStikyBottom from "../ProductStikyBottom";

const API_URL = process.env.NEXT_PUBLIC_API_URL;

export default function Details1({ product }) {
  const [activeColor, setActiveColor] = useState("gray");
  const [quantity, setQuantity] = useState(1);
  const [errorMessage, setErrorMessage] = useState("");
  const [reviews, setReviews] = useState([]);
  const [loadingReviews, setLoadingReviews] = useState(true);

  const {
    addProductToCart,
    isAddedToCartProducts,
    addToWishlist,
    removeFromWishlist,
    isAddedtoWishlist,
    cartProducts,
    updateQuantity,
  } = useContextElement();

  // Fetch reviews for the product
  useEffect(() => {
    async function fetchReviews() {
      try {
        setLoadingReviews(true);
        // Use product-specific endpoint for better performance
        const res = await axios.get(`${API_URL}/reviews/product/${product.id}`);
        const data = res.data;
        setReviews(data.data || []);
      } catch (error) {
        console.error("Failed to fetch reviews:", error);
      } finally {
        setLoadingReviews(false);
      }
    }
    if (product?.id) {
      fetchReviews();
    }
  }, [product.id]);

  // Calculate average rating and total reviews
  const totalReviews = reviews.length;
  const averageRating =
    totalReviews === 0
      ? 0
      : reviews.reduce((acc, r) => acc + r.rating, 0) / totalReviews;

  // Add to cart handler
  const handleAddToCart = async () => {
    try {
      setErrorMessage(""); // reset previous errors
      await addProductToCart(product.id, quantity);
    } catch (err) {
      if (err.response?.status === 422) {
        const errors = err.response.data.errors;
        setErrorMessage(Object.values(errors)[0][0]);
      } else {
        setErrorMessage("Login is required.");
      }
    }
  };

  // Wishlist toggle handler
  const handleWishlist = async (productId) => {
    try {
      setErrorMessage("");
      const token = localStorage.getItem("token");
      if (!token) {
        setErrorMessage("Login is required to use wishlist.");
        return;
      }

      if (isAddedtoWishlist(productId)) {
        await axios.delete(`${API_URL}/wishlist/${productId}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        removeFromWishlist && removeFromWishlist(productId);
      } else {
        await axios.post(
          `${API_URL}/wishlist`,
          { product_id: productId },
          { headers: { Authorization: `Bearer ${token}` } }
        );
        addToWishlist && addToWishlist(productId);
      }
    } catch (err) {
      console.error("Wishlist error:", err.response?.data || err.message);
      setErrorMessage("Something went wrong while updating wishlist.");
    }
  };

  return (
    <section className="flat-spacing">
      <div className="tf-main-product section-image-zoom">
        <div className="container">
          <div className="row">
            {/* Product images slider */}
            <div className="col-md-6">
              <div className="tf-product-media-wrap sticky-top">
                <Slider1
                  product={product}
                  setActiveColor={setActiveColor}
                  activeColor={activeColor}
                  firstItem={product.imgSrc}
                />
              </div>
            </div>

            {/* Product details */}
            <div className="col-md-6">
              <div className="tf-product-info-wrap position-relative mw-100p-hidden">
                <div className="tf-zoom-main" />
                <div className="tf-product-info-list other-image-zoom">
                  <div className="tf-product-info-heading">
                    <div className="tf-product-info-name">
                      <div className="text text-btn-uppercase">
                        {product?.category?.name}
                      </div>
                      <h3 className="name">{product.title}</h3>
                      <div className="sub">
                        {/* Star rating */}
                        <div className="tf-product-info-rate" style={{ display: "flex", alignItems: "center", gap: 8 }}>
                          <div className="list-star" style={{ display: "flex", gap: 4 }}>
                            {[...Array(5)].map((_, i) => {
                              const filled = i < Math.round(averageRating);
                              return (
                                <i
                                  key={i}
                                  className={`icon icon-star${filled ? " filled" : ""}`}
                                  style={{ color: filled ? "gold" : "#ccc" }}
                                />
                              );
                            })}
                          </div>
                          <div className="text text-caption-1">
                            ({totalReviews} {totalReviews === 1 ? "review" : "reviews"})
                          </div>
                        </div>

                        <div className="tf-product-info-sold">
                          <i className="icon icon-lightning" />
                          <div className="text text-caption-1">
                            {product.soldItem}&nbsp;solds
                          </div>
                        </div>
                      </div>
                    </div>

                    <div className="tf-product-info-desc">
  <div className="tf-product-info-price">
    <h5 className="price-on-sale font-2">
      ${Number(product.price).toFixed(2)}
    </h5>
    {product.oldPrice ? (
      <>
        <div className="compare-at-price font-2">
          ${Number(product.oldPrice).toFixed(2)}
        </div>
        <div className="badges-on-sale text-btn-uppercase">
          {product?.oldPrice > 0 && product?.price > 0
            ? Math.round(((product.oldPrice - product.price) / product.oldPrice) * 100)
            : "xyz"}
          %
        </div>
      </>
    ) : (
      ""
    )}
  </div>

  {/* Sample Price Button - Matching Color Scheme */}
{product?.sample_price && Number(product.sample_price) > 0 && (
  <div className="mb-3">
    <a 
      href="#" 
      style={{ 
        display: 'inline-block',
        padding: '8px 20px',
        fontSize: '13px',
        fontWeight: '500',
        border: '1px solid #000',
        borderRadius: '4px',
        color: '#000',
        textDecoration: 'none',
        transition: 'all 0.3s ease'
      }}
      onMouseEnter={(e) => {
        e.target.style.backgroundColor = '#000';
        e.target.style.color = '#fff';
      }}
      onMouseLeave={(e) => {
        e.target.style.backgroundColor = 'transparent';
        e.target.style.color = '#000';
      }}
    >
      Order Sample - ${Number(product.sample_price).toFixed(2)}
    </a>
  </div>
)}

  <div dangerouslySetInnerHTML={{ __html: product.small_description }}></div>
</div>
                  </div>

                  <div className="tf-product-info-choose-option">
                    <div className="tf-product-info-quantity">
                      <div className="title mb_12">Quantity:</div>
                      <QuantitySelect
                        quantity={
                          isAddedToCartProducts(product.id)
                            ? cartProducts.filter(
                              (elm) => elm.id == product.id
                            )[0].quantity
                            : quantity
                        }
                        setQuantity={(qty) => {
                          const maxQty = Number(product.stock) || 0;
                          const finalQty = qty > maxQty ? maxQty : qty;

                          if (isAddedToCartProducts(product.id)) {
                            updateQuantity(product.id, finalQty);
                          } else {
                            setQuantity(finalQty);
                          }
                        }}
                        max={Number(product.stock) || 0}
                      />
                    </div>

                        <div>
  <div className="tf-product-info-by-btn mb_10">
    <a
      onClick={Number(product.stock) > 0 ? handleAddToCart : null}
      className={`btn-style-2 flex-grow-1 text-btn-uppercase fw-6 btn-add-to-cart ${
        Number(product.stock) <= 0 ? "disabled opacity-50" : ""
      }`}
      style={Number(product.stock) <= 0 ? { cursor: "not-allowed", pointerEvents: "none" } : {}}
    >
      <span>
        {Number(product.stock) <= 0
          ? "Out of Stock"
          : isAddedToCartProducts(product.id)
          ? "Already Added"
          : "Add to cart -"}
      </span>
      {Number(product.stock) > 0 && (
        <span className="tf-qty-price total-price">
          $
          {isAddedToCartProducts(product.id)
            ? (
                product.price *
                cartProducts.filter((elm) => elm.id == product.id)[0].quantity
              ).toFixed(2)
            : (product.price * quantity).toFixed(2)}{" "}
        </span>
      )}
    </a>

    <a
      onClick={() => handleWishlist(product.id)}
      className="box-icon hover-tooltip text-caption-2 wishlist btn-icon-action"
    >
      <span className="icon icon-heart" />
      <span className="tooltip text-caption-2">
        {isAddedtoWishlist(product.id) ? "Already Wishlisted" : "Wishlist"}
      </span>
    </a>
  </div>
  {errorMessage && <p className="text-danger mt-2">{errorMessage}</p>}
</div>

                    <div className="tf-product-info-help">
                      <div className="tf-product-info-extra-link">
                        <a
                          href="#delivery_return"
                          data-bs-toggle="modal"
                          className="tf-product-extra-icon"
                        >
                          <div className="icon">
                            <i className="icon-shipping" />
                          </div>
                          <p className="text-caption-1">Delivery &amp; Return</p>
                        </a>
                        <a
                          href="#ask_question"
                          data-bs-toggle="modal"
                          className="tf-product-extra-icon"
                        >
                          <div className="icon">
                            <i className="icon-question" />
                          </div>
                          <p className="text-caption-1">Ask A Question</p>
                        </a>
                        <a
                          href="#share_social"
                          data-bs-toggle="modal"
                          className="tf-product-extra-icon"
                        >
                          <div className="icon">
                            <i className="icon-share" />
                          </div>
                          <p className="text-caption-1">Share</p>
                        </a>
                      </div>

                      <div className="tf-product-info-time">
                        <div className="icon">
                          <i className="icon-timer" />
                        </div>
                        <p className="text-caption-1">
                          Estimated Delivery:&nbsp;&nbsp;
                          <span>12-26 days</span> (International),{" "}
                          <span>3-6 days</span> (United States)
                        </p>
                      </div>

                      <div className="tf-product-info-return">
                        <div className="icon">
                          <i className="icon-arrowClockwise" />
                        </div>
                        <p className="text-caption-1">
                          Return within <span>45 days</span> of purchase. Duties
                          &amp; taxes are non-refundable.
                        </p>
                      </div>

                      <div className="dropdown dropdown-store-location">
                        <div
                          className="dropdown-title dropdown-backdrop"
                          data-bs-toggle="dropdown"
                          aria-haspopup="true"
                        >
                          <div className="tf-product-info-view link">
                            <div className="icon">
                              <i className="icon-map-pin" />
                            </div>
                            <span>View Store Information</span>
                          </div>
                        </div>
                        <div className="dropdown-menu dropdown-menu-end">
                          <div className="dropdown-content">
                            <div className="dropdown-content-heading">
                              <h5>Store Location</h5>
                              <i className="icon icon-close" />
                            </div>
                            <div className="line-bt" />
                            <div>
                              <h6>Fashion Modave</h6>
                              <p>Pickup available. Usually ready in 24 hours</p>
                            </div>
                            <div>
                              <p>766 Rosalinda Forges Suite 044,</p>
                              <p>Gracielahaven, Oregon</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <ul className="tf-product-info-sku">
                      <li>
                        <p className="text-caption-1">SKU:</p>
                        <p className="text-caption-1 text-1">{product.sku}</p>
                      </li>
                      <li>
                        <p className="text-caption-1">Available:</p>
                        <p className="text-caption-1 text-1">
                          {Number(product.stock) > 0
                            ? "In Stock"
                            : "Out of Stock"}
                        </p>
                      </li>
                      <li>
                        <p className="text-caption-1">Categories:</p>
                        <p className="text-caption-1">
                          <a href="#" className="text-1 link">
                            {product?.category_name}
                          </a>
                        </p> 
                      </li>
                      {/* {product?.weight && (
                        <li>
                          <p className="text-caption-1">Weight:</p>
                          <p className="text-caption-1">
                            <a href="#" className="text-1 link">
                              {product.weight}
                            </a>
                          </p>
                        </li>
                      )} */}
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            {/* /tf-product-info-list */}
          </div>
        </div>
      </div>
      <ProductStikyBottom />
    </section>
  );
}
