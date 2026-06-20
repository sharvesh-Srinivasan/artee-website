"use client";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import Link from "next/link";
import CountdownTimer from "../common/Countdown";
import { useContextElement } from "@/context/Context";
import { useRoutes } from "@/hooks/useRoutes";

export default function ProductCard1({
  product,
  gridClass = "",
  parentClass = "card-product wow fadeInUp",
  isNotImageRatio = false,
  radiusClass = "",
}) {
  const { routes } = useRoutes();
  const {
    setQuickAddItem,
    addToWishlist,
    isAddedtoWishlist,
    addToCompareItem,
    isAddedtoCompareItem,
    setQuickViewItem,
    addProductToCart,
    handleWishlist,
    isAddedToCartProducts,
  } = useContextElement();

  // Fix hydration mismatch - sync state with product data
  const [isClient, setIsClient] = useState(false);
  
  useEffect(() => {
    setIsClient(true);
  }, []);

  const validColorMap = {
    Red: { bgColor: "bg-red", imgSrc: "/swatches/red.png" },
    Blue: { bgColor: "bg-blue", imgSrc: "/swatches/blue.png" },
    Green: { bgColor: "bg-green", imgSrc: "/swatches/green.png" },
    Black: { bgColor: "bg-black", imgSrc: "/swatches/black.png" },
    White: { bgColor: "bg-white", imgSrc: "/swatches/white.png" },
  };

  const rawColorString =
    typeof product?.colors === "string" ? product.colors : "";

  const colorNames = rawColorString
    .split(",")
    .map((c) => c.trim())
    .filter((c) => c.length > 0);

  const validColors = colorNames
    .filter((name) => validColorMap[name])
    .map((name) => ({
      label: name,
      bgColor: validColorMap[name].bgColor,
      imgSrc: validColorMap[name].imgSrc,
    }));

  const defaultImage = "/images/products/item/material-1.jpg";

  // Helper to get display name - use big_description or small_description as fallback
  const getDisplayName = () => {
    const title = (product?.title || "").trim();
    const bigDesc = (product?.big_description || "").trim();
    const smallDesc = (product?.small_description || "").trim();
    
    // If title is empty or a placeholder like "Product-1", "Product-123", etc.
    if (!title || /^Product-\d+$/i.test(title)) {
      // Use the first line of big_description as the product name
      if (bigDesc) {
        const firstLine = bigDesc.split(/[\r\n]/)[0].trim();
        if (firstLine) return firstLine;
      }
      // Fallback to first line of small_description
      if (smallDesc) {
        const firstLine = smallDesc.split(/[\r\n]/)[0].trim();
        if (firstLine && firstLine.length <= 100) return firstLine;
      }
      // If we have a placeholder title, use it as last resort
      if (title) return title;
      return "Untitled Product";
    }
    
    return title;
  };
  const [currentImage, setCurrentImage] = useState(product?.imgSrc || defaultImage);
  const [imageError, setImageError] = useState(false);

  useEffect(() => {
    setCurrentImage(product?.imgSrc || defaultImage);
  }, [product?.imgSrc]);

  // Normalize sizes
  const sizes = Array.isArray(product?.sizes)
    ? product.sizes
    : product?.sizes
      ? [product.sizes]
      : ["xyz"];

  // Normalize colors
  const colors =
    Array.isArray(product?.colors) && product.colors.length > 0
      ? product.colors.map((color) => ({
        imgSrc: product.imgSrc || defaultImage,
        bgColor: "bg-white",
        label: color || "xyz",
      }))
      : [
        {
          imgSrc: product.imgSrc || defaultImage,
          bgColor: "bg-white",
          label: "xyz",
        },
      ];

const hoverImage = (product?.imgHover && product.imgHover !== 'null' && product.imgHover.trim() !== '') 
  ? product.imgHover 
  : (product?.imgSrc || defaultImage);
  const salePercentage =
    product?.oldPrice && product?.price
      ? Math.round(((product.oldPrice - product.price) / product.oldPrice) * 100)
      : "xyz";


  const categorySlug = product?.parent_category?.slug || "uncategorized";
  const subCategorySlug = product?.category?.slug || "uncategorized";
  const productSlug = product?.slug || product?.id;
  const productUrl = `${routes.productDetails}/${productSlug}`;

  if (!isClient) {
    return (
      <div className={`${parentClass} ${gridClass}`}>
        <div className={`card-product-wrapper ${isNotImageRatio ? "aspect-ratio-0" : ""} ${radiusClass}`}>
          <div className="product-img" style={{ aspectRatio: "600/800", backgroundColor: "#f0f0f0" }} />
        </div>
        <div className="card-product-info">
          <div style={{ height: "20px", backgroundColor: "#f0f0f0", marginBottom: "8px" }} />
          <div style={{ height: "16px", backgroundColor: "#f0f0f0" }} />
        </div>
      </div>
    );
  }

  return (
    <div
      className={`${parentClass} ${gridClass} ${product?.isOnSale ? "on-sale" : ""} ${sizes.length > 0 ? "card-product-size" : ""}`}
    >
      <div
        className={`card-product-wrapper ${isNotImageRatio ? "aspect-ratio-0" : ""} ${radiusClass}`}
      >
        <Link href={productUrl} className="product-img">
          <Image
            className="lazyload img-product"
            src={currentImage}
            alt={product?.title || "xyz"}
            width={600}
            height={800}
            priority={false}
          />
          <Image
            className="lazyload img-hover"
            src={hoverImage}
            alt={product?.title || "xyz"}
            width={600}
            height={800}
            priority={false}
          />
        </Link>

        {product?.hotSale &&
          product?.oldPrice &&
          product.oldPrice > product.price && (
            <div className="">
             
            </div>
          )}

        {product?.isOnSale && (
          <div className="on-sale-wrap">
            <span className="on-sale-item">{salePercentage}%</span>
          </div>
        )}

        <div className="list-product-btn">
          <a
            onClick={() => handleWishlist(product?.id)}
            className="box-icon wishlist btn-icon-action"
          >
            <span className="icon icon-heart" />
            <span className="tooltip">
              {isAddedtoWishlist(product?.id) ? "Already Wishlisted" : "Wishlist"}
            </span>
          </a>
        </div>

        <div className="list-btn-main">
          {product?.addToCart === "Quick Add" ? (
            <a
              className="btn-main-product"
              href="#quickAdd"
              onClick={() => setQuickAddItem(product?.id)}
              data-bs-toggle="modal"
            >
              Quick Add
            </a>
          ) : (
            <a
              className="btn-main-product"
              onClick={() => addProductToCart(product?.id)}
            >
              {isAddedToCartProducts(product?.id)
                ? "Already Added"
                : "ADD TO CART"}
            </a>
          )}
        </div>
      </div>

      <div className="card-product-info">
        <Link href={productUrl} className="title link">
          {getDisplayName()}
        </Link>

        <span className="price">
          {Number(product?.oldPrice) > 0 && Number(product.oldPrice) > Number(product.price) && (
            <span className="old-price">${Number(product.oldPrice).toFixed(2)}</span>
          )}{" "}
          ${product?.price ? Number(product.price).toFixed(2) : "N/A"}
        </span>
      </div>
    </div>
  );
}