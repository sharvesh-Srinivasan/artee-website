"use client";
import ProductCard1 from "@/components/productCards/ProductCard1";
import React, { useEffect, useState } from "react";
import Link from "next/link";
import { useRoutes } from "@/hooks/useRoutes";

const tabItems = ["New Arrivals", "Best Seller", "On Sale"];

export default function Products() {
  const [activeItem, setActiveItem] = useState(tabItems[0]);
  const [selectedItems, setSelectedItems] = useState([]);
  const [isLoading, setIsLoading] = useState(true); // Loading state add kiya
  const { routes, loading } = useRoutes();

  useEffect(() => {
    async function fetchProducts() {
      setIsLoading(true); // Loading start
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/special-products`, {
          cache: "no-store",
        });
        const data = await res.json();

        const normalized = data.data.map((item) => {
          return {
            id: item.id,
            slug: item.slug,
            title: item.title,
            price: item.price,
            oldPrice: item.oldPrice,
            imgSrc: item.imgSrc,
            imgHover: item.imgHover,
            colors: Array.isArray(item.colors) ? item.colors.join(",") : item.colors,
            sizes: item.sizes,
            isOnSale: item.isOnSale,
            hotSale: item.hotSale,
            salePercentage: item.salePercentage,
            newer_product: item.newer_product,
            bestSeller: item.bestSeller,
            parent_category: item.parent_category,
            category: item.category, 
          };
        });

        let filtered = normalized;
        if (activeItem === "New Arrivals") {
          filtered = normalized.filter((p) => p.newer_product);
        } else if (activeItem === "Best Seller") {
          filtered = normalized.filter((p) => p.bestSeller);
        } else if (activeItem === "On Sale") {
          filtered = normalized.filter((p) => p.isOnSale);
        }

        setSelectedItems(filtered);
      } catch (err) {
        console.error("Failed to fetch products:", err);
      } finally {
        setIsLoading(false); // Loading end
      }
    }

    fetchProducts();
  }, [activeItem]);

  return (
    <section className="flat-spacing pt-0">
      <div className="container">
        <div className="flat-animate-tab">
          {/* Tabs */}
          <ul className="tab-product justify-content-sm-center wow fadeInUp">
            {tabItems.map((item) => (
              <li key={item} className="nav-tab-item" role="presentation">
                  <a
                  href="#"
                  className={activeItem === item ? "active" : ""}
                  onClick={(e) => {
                    e.preventDefault();
                    setActiveItem(item);
                  }}
                >
                  {item}
                </a>
              </li>
            ))}
          </ul>

          {/* Products */}
          <div className="tab-content">
            <div className="tab-pane active show tabFilter filtered">
              {isLoading ? (
                // Loader UI
                <div className="loading-wrapper" style={{ 
                  display: 'flex', 
                  justifyContent: 'center', 
                  alignItems: 'center', 
                  minHeight: '400px' 
                }}>
                  <div className="spinner-border text-primary" role="status">
                    <span className="visually-hidden">Loading...</span>
                  </div>
                </div>
              ) : (
                <>
                  <div className="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                    {selectedItems.length > 0 ? (
                      selectedItems.map((product) => (
                        <ProductCard1 key={product.id} product={product} />
                      ))
                    ) : (
                      <p>No products found.</p>
                    )}
                  </div>

                  <div className="sec-btn text-center">
                    <Link href={routes.shop} className="btn-line">
                      View All Products
                    </Link>
                  </div>
                </>
              )}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}