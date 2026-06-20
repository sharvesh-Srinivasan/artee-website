"use client";

import { Swiper, SwiperSlide } from "swiper/react";
import Image from "next/image";
import Link from "next/link";
import { Navigation, Pagination } from "swiper/modules";
import React, { useEffect, useState } from "react";
import { useRoutes } from "@/hooks/useRoutes";

export default function Collections({ categories, isLoading }) {
  const { routes } = useRoutes();
  const [cachedCategories, setCachedCategories] = useState([]);

  // Load from localStorage on mount
  useEffect(() => {
    const stored = localStorage.getItem('categories');
    if (stored) {
      try {
        setCachedCategories(JSON.parse(stored));
      } catch (error) {
        console.error('Failed to parse cached categories:', error);
      }
    }
  }, []);

  // Update localStorage when categories change
  useEffect(() => {
    if (categories && categories.length > 0) {
      localStorage.setItem('categories', JSON.stringify(categories));
      setCachedCategories(categories);
    }
  }, [categories]);

  // Display data: prefer new data, fallback to cached
  const displayCategories = categories && categories.length > 0 ? categories : cachedCategories;

  // Show loader only if loading AND no cached data
  if (isLoading && displayCategories.length === 0) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="heading-section-2">
            <h3>Top Collection</h3>
            <Link href={routes.shopCollection} className="btn-line">
              View All Collection
            </Link>
          </div>
          <div 
            className="loading-wrapper" 
            style={{ 
              display: 'flex', 
              justifyContent: 'center', 
              alignItems: 'center', 
              minHeight: '300px' 
            }}
          >
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </section>
    );
  }

  // No data at all
  if (displayCategories.length === 0) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="heading-section-2">
            <h3>Top Collection</h3>
          </div>
          <p className="text-center">No collections found.</p>
        </div>
      </section>
    );
  }

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="heading-section-2 wow fadeInUp">
          <h3>Top Collection</h3>
          <Link href={routes.shopCollection} className="btn-line">
            View All Collection
          </Link>
        </div>
        <div
          className="flat-collection-circle wow fadeInUp"
          data-wow-delay="0.1s"
        >
          <Swiper
            slidesPerView={5}
            dir="ltr"
            className="swiper tf-sw-categories"
            spaceBetween={20}
            breakpoints={{
              1024: { slidesPerView: 5 },
              768: { slidesPerView: 3 },
              0: { slidesPerView: 2 },
            }}
            modules={[Pagination, Navigation]}
            pagination={{
              clickable: true,
              el: ".spd49",
            }}
            navigation={{
              prevEl: ".snbp10",
              nextEl: ".snbn10",
            }}
          >
            {displayCategories.slice(0, 8).map((item) => (
              <SwiperSlide key={item.id}>
                <div className="collection-circle hover-img">
                  <Link href={`${routes.shop}?category=${item.slug}`} className="img-style">
                    <Image
                      alt={item.image_alt || item.name}
                      src={item.cdn_url}
                      width={363}
                      height={363}
                      loading="lazy"
                      className="w-100 h-auto rounded-circle"
                    />
                  </Link>
                  <div className="collection-content text-center">
                    <div>
                      <Link href={`${routes.shop}?category=${item.slug}`} className="cls-title">
                        <h6 className="text">{item.name}</h6>
                        <i className="icon icon-arrowUpRight" />
                      </Link>
                    </div>
                    <div className="count text-secondary">
                      {item.products_count} Items
                    </div>
                  </div>
                </div>
              </SwiperSlide>
            ))}

            {/* Mobile Pagination */}
            <div className="d-flex d-lg-none sw-pagination-categories sw-dots type-circle justify-content-center spd49" />
          </Swiper>

          {/* Desktop Navigation */}
          <div className="nav-prev-categories d-none d-lg-flex nav-sw style-line nav-sw-left snbp10">
            <i className="icon icon-arrLeft" />
          </div>
          <div className="nav-next-categories d-none d-lg-flex nav-sw style-line nav-sw-right snbn10">
            <i className="icon icon-arrRight" />
          </div>
        </div>
      </div>
    </section>
  );
}