"use client";

import { useState } from "react";
import RangeSlider from "react-range-slider-input";
import "react-range-slider-input/dist/style.css";

export default function FilterModal({ allProps }) {
  const {
    price,
    setPrice,
    availability,
    setAvailability,
    clearFilter,
    category,
    setCategory,
    allCategories,
    subCategories,
    parentCategory,
    isSubCategory,
  } = allProps;

  const [categorySearch, setCategorySearch] = useState("");

  // Determine which categories to show
  const displayCategories = isSubCategory && subCategories.length > 0
    ? subCategories
    : allCategories;

  // Filter categories by search
  const filteredCategories = displayCategories.filter((cat) =>
    cat.name.toLowerCase().includes(categorySearch.toLowerCase())
  );

  return (
    <div className="offcanvas offcanvas-start canvas-filter" id="filterShop">
      <div className="canvas-wrapper">
        {/* Header */}
        <div className="canvas-header">
          <h5>Filters</h5>
          <span
            className="icon-close icon-close-popup"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
          />
        </div>

        {/* Body */}
        <div className="canvas-body">
          {/* Parent Category Link (if viewing subcategory) */}
          {isSubCategory && parentCategory && (
            <div className="widget-facet mb-4 pb-3 border-bottom">
              <a
                href={`/shop?category=${parentCategory.slug}`}
                className="d-flex align-items-center text-decoration-none"
                data-bs-dismiss="offcanvas"
              >
                <i className="icon-arrow-left me-2"></i>
                <span>Back to {parentCategory.name}</span>
              </a>
            </div>
          )}

          {/* Product Categories */}
          <div className="widget-facet facet-categories">
            <h6 className="facet-title">
              {isSubCategory ? "Sub Categories" : "Product Categories"}
            </h6>

            {/* Search Box */}
            {displayCategories.length > 10 && (
              <div className="category-search mb-3">
                <input
                  type="text"
                  className="form-control form-control-sm"
                  placeholder="Search categories..."
                  value={categorySearch}
                  onChange={(e) => setCategorySearch(e.target.value)}
                />
              </div>
            )}

            {/* Categories List */}
            <div 
              className="facet-content-scroll"
              style={{
                maxHeight: "250px",
                overflowY: "auto",
                overflowX: "hidden",
                paddingRight: "10px",
                marginBottom: "15px"
              }}
            >
              <ul className="facet-content">
                {/* All Products Option */}
                {!isSubCategory && (
                  <li>
                    <a
                      href="#"
                      className={`categories-item ${
                        category === "all" ? "active fw-bold" : ""
                      }`}
                      onClick={(e) => {
                        e.preventDefault();
                        setCategory("all");
                        setCategorySearch("");
                      }}
                      data-bs-dismiss="offcanvas"
                    >
                      All Products
                    </a>
                  </li>
                )}

                {/* No Results */}
                {filteredCategories.length === 0 && (
                  <li className="text-muted small">No categories found</li>
                )}

                {/* Dynamic Categories */}
                {filteredCategories.map((cat) => (
                  <li key={cat.id}>
                    <a
                      href={`/shop?category=${cat.slug}`}
                      className={`categories-item ${
                        category === cat.slug ? "active fw-bold" : ""
                      }`}
                      onClick={(e) => {
                        e.preventDefault();
                        setCategory(cat.slug);
                      }}
                      data-bs-dismiss="offcanvas"
                    >
                      <span className="text-truncate d-inline-block" style={{ maxWidth: "200px" }}>
                        {cat.name}
                      </span>
                      {cat.products_count !== undefined && (
                        <span className="count-cate ms-2">({cat.products_count})</span>
                      )}
                    </a>
                  </li>
                ))}
              </ul>
            </div>

            {/* Category Count Info */}
            {displayCategories.length > 10 && (
              <div className="text-muted small">
                Showing {filteredCategories.length} of {displayCategories.length}
              </div>
            )}
          </div>

          {/* Price Range Filter */}
          <div className="widget-facet facet-price">
            <h6 className="facet-title">Price</h6>

            <RangeSlider
              min={0}
              max={2000}
              step={10}
              value={price}
              onInput={(value) => setPrice(value)}
            />
            
            <div className="box-price-product mt-3">
              <div className="box-price-item">
                <span className="title-price">Min price</span>
                <div className="price-val" data-currency="$">
                  ${price[0]}
                </div>
              </div>
              <div className="box-price-item">
                <span className="title-price">Max price</span>
                <div className="price-val" data-currency="$">
                  ${price[1]}
                </div>
              </div>
            </div>
          </div>

          {/* Availability Filter */}
          <div className="widget-facet facet-fieldset">
            <h6 className="facet-title">Availability</h6>
            <div className="box-fieldset-item">
              {[
                { label: "All", value: "all" },
                { label: "In Stock", value: "1" },
                { label: "Out of Stock", value: "0" },
              ].map((option, index) => (
                <fieldset
                  key={index}
                  className="fieldset-item"
                  onClick={() => setAvailability(option.value)}
                >
                  <input
                    type="radio"
                    name="availability"
                    className="tf-check"
                    readOnly
                    checked={availability === option.value}
                  />
                  <label>{option.label}</label>
                </fieldset>
              ))}
            </div>
          </div>

          {/* Active Filters Summary */}
          {(category !== "all" || price[0] !== 0 || price[1] !== 2000 || availability !== "all") && (
            <div className="widget-facet">
              <h6 className="facet-title">Active Filters</h6>
              <div className="active-filters-list">
                {category !== "all" && (
                  <span className="badge bg-dark me-2 mb-2">
                    Category: {category}
                    <button
                      className="btn-close btn-close-white btn-sm ms-2"
                      style={{ fontSize: "10px" }}
                      onClick={() => setCategory("all")}
                    ></button>
                  </span>
                )}
                {(price[0] !== 0 || price[1] !== 2000) && (
                  <span className="badge bg-dark me-2 mb-2">
                    ${price[0]} - ${price[1]}
                    <button
                      className="btn-close btn-close-white btn-sm ms-2"
                      style={{ fontSize: "10px" }}
                      onClick={() => setPrice([0, 2000])}
                    ></button>
                  </span>
                )}
                {availability !== "all" && (
                  <span className="badge bg-dark me-2 mb-2">
                    {availability === "1" ? "In Stock" : "Out of Stock"}
                    <button
                      className="btn-close btn-close-white btn-sm ms-2"
                      style={{ fontSize: "10px" }}
                      onClick={() => setAvailability("all")}
                    ></button>
                  </span>
                )}
              </div>
            </div>
          )}
        </div>

        {/* Footer - Reset Button */}
        <div className="canvas-bottom">
          <button
            id="reset-filter"
            onClick={() => {
              clearFilter();
              setCategorySearch("");
            }}
            className="tf-btn btn-reset w-100"
            data-bs-dismiss="offcanvas"
          >
            <i className="icon-refresh me-2"></i>
            Reset Filters
          </button>
        </div>
      </div>

      {/* Custom Styles */}
      <style jsx>{`
        .facet-content-scroll::-webkit-scrollbar {
          width: 6px;
        }
        .facet-content-scroll::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 3px;
        }
        .facet-content-scroll::-webkit-scrollbar-thumb {
          background: #888;
          border-radius: 3px;
        }
        .facet-content-scroll::-webkit-scrollbar-thumb:hover {
          background: #555;
        }
        .categories-item {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 8px 12px;
          border-radius: 4px;
          transition: all 0.2s ease;
          text-decoration: none;
          color: inherit;
        }
        .categories-item:hover {
          background-color: #f8f9fa;
          transform: translateX(5px);
        }
        .categories-item.active {
          background-color: #e7f3ff;
          color: #0d6efd;
        }
        .active-filters-list {
          display: flex;
          flex-wrap: wrap;
          gap: 8px;
        }
        .badge {
          display: inline-flex;
          align-items: center;
          padding: 8px 12px;
          font-size: 13px;
          font-weight: 500;
        }
        .widget-facet {
          margin-bottom: 24px;
          padding-bottom: 24px;
          border-bottom: 1px solid #e5e7eb;
        }
        .widget-facet:last-child {
          border-bottom: none;
          padding-bottom: 0;
        }
        .facet-title {
          font-size: 16px;
          font-weight: 600;
          margin-bottom: 16px;
          color: #1f2937;
        }
        .fieldset-item {
          display: flex;
          align-items: center;
          margin-bottom: 12px;
          cursor: pointer;
          padding: 8px;
          border-radius: 4px;
          transition: background-color 0.2s ease;
        }
        .fieldset-item:hover {
          background-color: #f9fafb;
        }
        .fieldset-item input[type="radio"] {
          margin-right: 10px;
          cursor: pointer;
        }
        .fieldset-item label {
          cursor: pointer;
          margin-bottom: 0;
          flex: 1;
        }
        .canvas-bottom {
          padding: 20px;
          border-top: 1px solid #e5e7eb;
          background: #fff;
        }
        .btn-reset {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 8px;
        }
      `}</style>
    </div>
  );
}