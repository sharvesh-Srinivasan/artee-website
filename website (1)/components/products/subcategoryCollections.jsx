"use client";

import React, { useEffect, useState } from "react";
import Image from "next/image";
import Link from "next/link";
import Pagination from "../common/Pagination";
import { useRoutes } from "@/hooks/useRoutes";

export default function SubcategoryCollections({ categorySlug }) {
  const [categories, setCategories] = useState([]);
  const [parentCategory, setParentCategory] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 12;
  const { routes } = useRoutes();

  useEffect(() => {
    async function fetchCategories() {
      if (!categorySlug) {
        setLoading(false);
        return;
      }

      try {
        setLoading(true);
        const res = await fetch(
          `${process.env.NEXT_PUBLIC_API_URL}/sub-categories/${categorySlug}`,
          {
            cache: "no-store",
            headers: {
              'Content-Type': 'application/json',
            }
          }
        );

        if (!res.ok) {
          throw new Error(`API error: ${res.status}`);
        }

        const json = await res.json();

        if (json.success && Array.isArray(json.data)) {
          setCategories(json.data);
          setParentCategory(json.parent || null);
        } else {
          console.error("Unexpected API response:", json);
          setError("Failed to load categories");
        }
      } catch (error) {
        console.error("Failed to load categories:", error);
        setError(error.message);
      } finally {
        setLoading(false);
      }
    }

    fetchCategories();
  }, [categorySlug]);

  // Calculate total pages
  const totalPages = Math.ceil(categories.length / itemsPerPage);

  // Slice data for current page
  const startIndex = (currentPage - 1) * itemsPerPage;
  const currentItems = categories.slice(startIndex, startIndex + itemsPerPage);

  if (loading) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="text-center py-5">
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Loading...</span>
            </div>
            <p className="mt-3">Loading sub-categories...</p>
          </div>
        </div>
      </section>
    );
  }

  if (error) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="text-center py-5">
            <i className="icon-alert-circle text-danger" style={{ fontSize: '48px' }}></i>
            <p className="text-danger mt-3">Error: {error}</p>
            <button 
              onClick={() => window.location.reload()} 
              className="btn btn-outline-dark mt-3"
            >
              Retry
            </button>
          </div>
        </div>
      </section>
    );
  }

  if (categories.length === 0) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="text-center py-5">
            <i className="icon-box" style={{ fontSize: '48px', color: '#ccc' }}></i>
            <p className="mt-3">No sub-categories found for this category.</p>
            <Link href={routes.shop || '/'} className="btn btn-outline-dark mt-3">
              Browse All Products
            </Link>
          </div>
        </div>
      </section>
    );
  }
  
  return (
    <section className="flat-spacing">
      <div className="container">

        {/* Parent category info */}
        {parentCategory && (
          <div className="text-center mb-5">
            <h2 className="heading">{parentCategory.name}</h2>
            <p className="text-muted">Explore our {parentCategory.name} sub-categories</p>
            {parentCategory.description && (
              <p className="mt-3">{parentCategory.description}</p>
            )}
          </div>
        )}

        <div className="tf-grid-layout tf-col-2 lg-col-4">
          {currentItems.map((item) => (
            <div
              key={item.id}
              className="collection-position-2 radius-lg style-3 hover-img"
            >
              <Link href={`${routes.shop}?category=${item.slug}`} className="img-style">
                <Image
                  src={item.cdn_url || item.image_url || "/images/default-category.jpg"}
                  alt={item.image_alt || item.name}
                  width={450}
                  height={600}
                  className="lazyload"
                  loading="lazy"
                />
              </Link>
              <div className="content">
                <Link href={`${routes.shop}?category=${item.slug}`} className="cls-btn">
                  <h6 className="text">{item.name}</h6>
                  <span className="count-item text-secondary">
                    {item.products_count || 0} {item.products_count === 1 ? 'item' : 'items'}
                  </span>
                  <i className="icon icon-arrowUpRight" />
                </Link>
              </div>
            </div>
          ))}
        </div>

        {/* Description 2 - ab safe hai */}
        {parentCategory?.description_2 && (
          <div className="text-center mt-5">
            <p>{parentCategory.description_2}</p>
          </div>
        )}

        {/* Pagination */}
        {totalPages > 1 && (
          <ul className="wg-pagination justify-content-center mt-5">
            <Pagination
              totalPages={totalPages}
              currentPage={currentPage}
              setCurrentPage={setCurrentPage}
            />
          </ul>
        )}

        {/* Total count */}
        <div className="text-center mt-4">
          <p className="text-muted">
            Showing {startIndex + 1} - {Math.min(startIndex + itemsPerPage, categories.length)} of {categories.length} sub-categories
          </p>
        </div>
      </div>
    </section>
  );
}