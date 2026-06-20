"use client";
import React, { useState, useEffect } from "react";
import ProductCard1 from "../productCards/ProductCard1";

export default function SearchModal() {
  const [loading, setLoading] = useState(false);
  const [products, setProducts] = useState([]);
  const [searchText, setSearchText] = useState("");
  const [pagination, setPagination] = useState(null);
  const [page, setPage] = useState(1);

  const ITEMS_PER_PAGE = 8;

  // Search products with debounce
  useEffect(() => {
    // If search is empty, don't fetch anything
    if (!searchText.trim()) {
      setProducts([]);
      setPagination(null);
      setPage(1);
      return;
    }

    const timer = setTimeout(async () => {
      setLoading(true);
      try {
        const res = await fetch(
          `${process.env.NEXT_PUBLIC_API_URL}/search-products?q=${encodeURIComponent(searchText)}&per_page=${ITEMS_PER_PAGE}&page=1`
        );
        const data = await res.json();
        setProducts(data.data || []);
        setPagination(data.pagination);
        setPage(1);
      } catch (err) {
        console.error("Search failed:", err);
        setProducts([]);
      }
      setLoading(false);
    }, 500);

    return () => clearTimeout(timer);
  }, [searchText]);

  // Handle load more
  const handleLoadMore = async () => {
    if (!pagination || page >= pagination.last_page || !searchText.trim() || loading) return;

    setLoading(true);
    const nextPage = page + 1;

    try {
      const res = await fetch(
        `${process.env.NEXT_PUBLIC_API_URL}/search-products?q=${encodeURIComponent(searchText)}&per_page=${ITEMS_PER_PAGE}&page=${nextPage}`
      );
      const data = await res.json();

      // ✅ Filter out duplicates before adding
      const newProducts = data.data || [];
      const existingIds = new Set(products.map(p => p.id));
      const uniqueNewProducts = newProducts.filter(p => !existingIds.has(p.id));

      setProducts((prev) => [...prev, ...uniqueNewProducts]);
      setPagination(data.pagination);
      setPage(nextPage);
    } catch (err) {
      console.error("Failed to load more:", err);
    }
    setLoading(false);
  };

  const hasMore = pagination && page < pagination.last_page;

  return (
    <div className="modal fade modal-search" id="search">
      <div className="modal-dialog modal-dialog-centered">
        <div className="modal-content">
          <div className="d-flex justify-content-between align-items-center">
            <h5>Search</h5>
            <span className="icon-close icon-close-popup" data-bs-dismiss="modal" />
          </div>

          <form className="form-search" onSubmit={(e) => e.preventDefault()}>
            <fieldset className="text">
              <input
                type="text"
                placeholder="Search for products..."
                value={searchText}
                onChange={(e) => setSearchText(e.target.value)}
                autoFocus
              />
            </fieldset>
          </form>

          <div>
            {searchText.trim() && (
              <h6 className="mb_16">
                Search Results for "{searchText}" 
                {pagination && ` (${pagination.total} found)`}
              </h6>
            )}

            {loading && products.length === 0 ? (
              <div className="text-center py-4">
                <div className="spinner-border" role="status">
                  <span className="visually-hidden">Loading...</span>
                </div>
              </div>
            ) : searchText.trim() && products.length > 0 ? (
              <div className="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                {products.map((product) => (
                  <ProductCard1 product={product} key={`product-${product.id}`} />
                ))}
              </div>
            ) : searchText.trim() && products.length === 0 && !loading ? (
              <div className="text-center py-4">
                <p className="text-muted">No products found for "{searchText}"</p>
              </div>
            ) : (
              <div className="text-center py-4">
                <p className="text-muted">Start typing to search products...</p>
              </div>
            )}
          </div>

          {hasMore && (
            <div className="wd-load view-more-button text-center">
              <button
                className={`tf-loading btn-loadmore tf-btn btn-reset ${loading ? "loading" : ""}`}
                disabled={loading}
                onClick={handleLoadMore}
              >
                <span className="text text-btn text-btn-uppercase">
                  {loading ? "Loading..." : "Load more"}
                </span>
              </button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}