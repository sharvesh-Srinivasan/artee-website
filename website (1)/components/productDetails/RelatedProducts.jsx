"use client";
import React, { useEffect, useState } from "react";
import { Swiper, SwiperSlide } from "swiper/react";
import { Pagination } from "swiper/modules";
import ProductCard1 from "../productCards/ProductCard1";

export default function RelatedProducts({ productId, categoryId }) {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchProducts = async () => {
      setLoading(true);
      setError(null);
      
      try {
        // Try to fetch related products by product ID first
        let productsArray = [];
        
        if (productId) {
          const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/products/${productId}/related`, {
            cache: "no-store"
          });
          
          if (res.ok) {
            const json = await res.json();
            productsArray = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);
          }
        }
        
        // Fallback to category products if no related products found
        if (productsArray.length === 0 && categoryId) {
          const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/categories/${categoryId}/products?per_page=8`, {
            cache: "no-store"
          });
          
          if (res.ok) {
            const json = await res.json();
            productsArray = Array.isArray(json.data) ? json.data : [];
            // Filter out current product
            productsArray = productsArray.filter(p => p.id !== productId);
          }
        }
        
        // Fallback to random products if still empty
        if (productsArray.length === 0) {
          const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/random-products`, {
            cache: "no-store"
          });

          if (res.ok) {
            const json = await res.json();
            productsArray = Array.isArray(json.data) ? json.data : [];
          }
        }

        // Shuffle and pick 4
        const shuffled = productsArray.sort(() => 0.5 - Math.random());
        setProducts(shuffled.slice(0, 4));
      } catch (error) {
        console.error("Failed to fetch products:", error);
        setError(error.message);
      } finally {
        setLoading(false);
      }
    };

    fetchProducts();
  }, [productId, categoryId]);

  return (
    <section className="flat-spacing">
      <div className="container flat-animate-tab">
        <ul
          className="tab-product justify-content-sm-center wow fadeInUp"
          data-wow-delay="0s"
          role="tablist"
        >
          <li className="nav-tab-item" role="presentation">
            <a href="#ralatedProducts" className="active" data-bs-toggle="tab">
              Related Products
            </a>
          </li>
        </ul>

        <div className="tab-content">
          <div className="tab-pane active show" id="ralatedProducts" role="tabpanel">
            {/* Loading State */}
            {loading && (
              <div className="text-center py-5">
                <div className="spinner-border text-primary" role="status">
                  <span className="visually-hidden">Loading...</span>
                </div>
                <p className="mt-3 text-muted">Loading related products...</p>
              </div>
            )}

            {/* Error State */}
            {error && !loading && (
              <div className="alert alert-warning text-center" role="alert">
                <i className="icon-alert-circle me-2"></i>
                Unable to load related products.
              </div>
            )}

            {/* Products Display */}
            {!loading && !error && products.length > 0 && (
              <Swiper
                className="swiper tf-sw-latest"
                dir="ltr"
                spaceBetween={15}
                breakpoints={{
                  0: { slidesPerView: 2, spaceBetween: 15 },
                  768: { slidesPerView: 3, spaceBetween: 30 },
                  1200: { slidesPerView: 4, spaceBetween: 30 },
                }}
                modules={[Pagination]}
                pagination={{ clickable: true, el: ".spd4" }}
              >
                {products.map((product, i) => (
                  <SwiperSlide key={product.id || i} className="swiper-slide">
                    <ProductCard1 product={product} />
                  </SwiperSlide>
                ))}

                <div className="sw-pagination-latest spd4 sw-dots type-circle justify-content-center" />
              </Swiper>
            )}

            {/* No Products State */}
            {!loading && !error && products.length === 0 && (
              <div className="text-center py-5">
                <p className="text-muted">No related products available.</p>
              </div>
            )}
          </div>
        </div>
      </div>
    </section>
  );
}