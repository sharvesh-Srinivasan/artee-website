"use client";

import LayoutHandler from "./LayoutHandler";
import Sorting from "./Sorting";
import Listview from "./Listview";
import GridView from "./GridView";
import { useEffect, useReducer, useState, useRef, useCallback } from "react";
import FilterModal from "./FilterModal";
import { initialState, reducer } from "@/reducer/filterReducer";
import FilterMeta from "./FilterMeta";
import FilterSidebar from "./FilterSidebar";
import Pagination from "../common/Pagination";
import { useSearchParams } from "next/navigation";

const API_URL = process.env.NEXT_PUBLIC_API_URL;

export default function Products11({ 
  category: propCategory = "", 
  categoryData: propCategoryData,
  parentCategory,
  isSubCategory,
  subCategories = [],
  allCategories = []
}) {
  const searchParams = useSearchParams();
  // Only use URL params for price, NOT for category
  const urlMinPrice = searchParams.get("min_price");
  const urlMaxPrice = searchParams.get("max_price");

  const [activeLayout, setActiveLayout] = useState(4);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [products, setProducts] = useState([]);
  const [paginationData, setPaginationData] = useState({
    current_page: 1,
    last_page: 1,
    per_page: 12,
    total: 0,
    from: 0,
    to: 0,
  });

  const [categoryData, setCategoryData] = useState(propCategoryData || null);

  const isFetchingRef = useRef(false);
  const abortControllerRef = useRef(null);
  const debounceTimerRef = useRef(null);
  const isInitialMountRef = useRef(true);

  // Always start with "All" - ignore URL category parameter
  // User must manually select filters from the sidebar
  const defaultCategory = "All";
  
  const [state, dispatch] = useReducer(reducer, {
    ...initialState,
    category: defaultCategory,
    price: [
      urlMinPrice ? parseInt(urlMinPrice) : 0,
      urlMaxPrice ? parseInt(urlMaxPrice) : 2000,
    ],
  });

  // Don't sync category from props - keep filters user-controlled only
  // Removed the useEffect that synced propCategory to state

  const {
    price,
    availability,
    color,
    size,
    brands,
    category,
    sorted,
    sortingOption,
    activeFilterOnSale,
    currentPage,
    itemPerPage,
  } = state;

  useEffect(() => {
    if (propCategoryData) {
      setCategoryData(propCategoryData);
    }
  }, [propCategoryData]);

  // Fetch products from API
  const fetchProducts = useCallback(async () => {
    if (isFetchingRef.current) return;
    
    // Cancel previous request
    if (abortControllerRef.current) {
      abortControllerRef.current.abort();
    }
    
    abortControllerRef.current = new AbortController();
    isFetchingRef.current = true;
    setLoading(true);
    setError(null);
    
    try {
      // Build query params
      const params = new URLSearchParams();
      params.append('page', currentPage.toString());
      params.append('per_page', itemPerPage.toString());
      
      if (category && category !== "all" && category !== "All") {
        params.append('category', category);
      }
      
      // Always send both min and max together — backend uses whereBetween and needs both
      if (price[0] > 0 || price[1] < 2000) {
        params.append('min_price', price[0].toString());
        params.append('max_price', price[1].toString());
      }
      
      // Availability: send only when a real filter is chosen (not "all")
      const availNorm = (availability || "").toLowerCase();
      if (availNorm && availNorm !== "all") {
        params.append('availability', availability);
      }
      
      if (sortingOption === "Price Ascending") {
        params.append('sort', 'price');
        params.append('order', 'asc');
      } else if (sortingOption === "Price Descending") {
        params.append('sort', 'price');
        params.append('order', 'desc');
      } else if (sortingOption === "Title Ascending") {
        params.append('sort', 'title');
        params.append('order', 'asc');
      } else if (sortingOption === "Title Descending") {
        params.append('sort', 'title');
        params.append('order', 'desc');
      }

      const url = `${API_URL}/products?${params.toString()}`;
      console.log('🔄 Fetching products:', url);
      
      const response = await fetch(url, {
        signal: abortControllerRef.current.signal,
        cache: 'no-store'
      });
      
      if (!response.ok) {
        throw new Error(`API Error: ${response.status}`);
      }
      
      const result = await response.json();
      const productsData = result.data || [];
      const meta = result.pagination || {};
      
      setProducts(productsData);
      dispatch({ type: "SET_SORTED", payload: productsData });
      
      setPaginationData({
        current_page: meta.current_page || currentPage,
        last_page: meta.last_page || 1,
        per_page: meta.per_page || itemPerPage,
        total: meta.total || productsData.length,
        from: meta.from || 1,
        to: meta.to || productsData.length,
      });

      console.log("✅ Fetched products:", productsData.length, "of", meta.total);

    } catch (err) {
      if (err.name === 'AbortError') {
        console.log('Request aborted');
        return;
      }
      console.error("❌ Fetch Error:", err);
      setError(err.message);
      dispatch({ type: "SET_SORTED", payload: [] });
    } finally {
      setLoading(false);
      isFetchingRef.current = false;
    }
  }, [
    currentPage,
    itemPerPage,
    price,
    category,
    availability,
    sortingOption,
  ]);

  useEffect(() => {
    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current);
    }

    const shouldDebounce = price[0] !== 0 || price[1] !== 2000;
    const delay = shouldDebounce ? 300 : 0;

    debounceTimerRef.current = setTimeout(() => {
      fetchProducts();
    }, delay);

    return () => {
      if (debounceTimerRef.current) {
        clearTimeout(debounceTimerRef.current);
      }
    };
  }, [fetchProducts]);

  const allProps = {
    ...state,
    allCategories, // ✅ From props only
    subCategories,
    parentCategory,
    isSubCategory,
    setPrice: (value) => {
      dispatch({ type: "SET_PRICE", payload: value });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setColor: (value) => {
      const newColor = value === color ? "all" : value;
      dispatch({ type: "SET_COLOR", payload: newColor });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setSize: (value) => {
      const newSize = value === size ? "all" : value;
      dispatch({ type: "SET_SIZE", payload: newSize });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setAvailability: (value) => {
      dispatch({ type: "SET_AVAILABILITY", payload: value });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setBrands: (newBrand) => {
      const updated = brands.includes(newBrand)
        ? brands.filter((b) => b !== newBrand)
        : [...brands, newBrand];
      dispatch({ type: "SET_BRANDS", payload: updated });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    removeBrand: (newBrand) => {
      dispatch({
        type: "SET_BRANDS",
        payload: brands.filter((b) => b !== newBrand),
      });
    },
    setCategory: (cat) => {
      dispatch({ type: "SET_CATEGORY", payload: cat });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setSortingOption: (value) => {
      dispatch({ type: "SET_SORTING_OPTION", payload: value });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    toggleFilterWithOnSale: () => {
      dispatch({ type: "TOGGLE_FILTER_ON_SALE" });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
    },
    setCurrentPage: (value) => {
      dispatch({ type: "SET_CURRENT_PAGE", payload: value });
    },
    setItemPerPage: (value) => {
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
      dispatch({ type: "SET_ITEM_PER_PAGE", payload: value });
    },
    clearFilter: () => {
      dispatch({ type: "CLEAR_FILTER" });
      dispatch({ type: "SET_CURRENT_PAGE", payload: 1 });
      dispatch({ type: "SET_CATEGORY", payload: propCategory || "all" });
    },
    selectedBrands: brands,
  };

  return (
    <>
      <section className="flat-spacing">
        <div className="container">
            <div 
              className="category-description mb-5" 
              dangerouslySetInnerHTML={{ __html: categoryData?.description }} 
            />

          <div className="tf-shop-control">
            <div className="tf-control-filter">
              <button className="filterShop tf-btn-filter hidden-mx-1200">
                <span className="icon icon-filter" />
                <span className="text">Filters</span>
              </button>
              <a
                href="#filterShop"
                data-bs-toggle="offcanvas"
                aria-controls="filterShop"
                className="tf-btn-filter show-mx-1200"
              >
                <span className="icon icon-filter" />
                <span className="text">Filters</span>
              </a>
              <div
                onClick={allProps.toggleFilterWithOnSale}
                className={`d-none d-lg-flex shop-sale-text ${
                  activeFilterOnSale ? "active" : ""
                }`}
              >
                <i className="icon icon-checkCircle" />
                <p className="text-caption-1">Shop sale items only</p>
              </div>
            </div>
            <ul className="tf-control-layout">
              <LayoutHandler
                setActiveLayout={setActiveLayout}
                activeLayout={activeLayout}
                hasSidebar
              />
            </ul>
          </div>

          <div className="wrapper-control-shop">
            <FilterMeta 
              productLength={sorted.length} 
              allProps={allProps}
              totalProducts={paginationData.total}
              from={paginationData.from}
              to={paginationData.to}
            />

            <div className="row">
              <div className="col-xl-3">
                <FilterSidebar allProps={allProps} />
              </div>
              
              <div className="col-xl-9">
                {loading && (
                  <div className="loading-wrapper text-center py-5">
                    <div className="spinner-border text-primary" role="status">
                      <span className="visually-hidden">Loading products...</span>
                    </div>
                    <p className="mt-3 text-muted">Loading products...</p>
                  </div>
                )}

                {error && !loading && (
                  <div className="alert alert-danger" role="alert">
                    <i className="icon-alert-triangle me-2"></i>
                    Failed to load products. Please try again.
                  </div>
                )}

                {!loading && !error && (
                  <>
                    {sorted.length > 0 ? (
                      <>
                        {activeLayout === 1 ? (
                          <div className="tf-list-layout wrapper-shop" id="listLayout">
                            <Listview products={sorted} />
                          </div>
                        ) : (
                          <div
                            className={`tf-grid-layout wrapper-shop tf-col-${activeLayout}`}
                            id="gridLayout"
                          >
                            <GridView products={sorted} pagination={false} />
                          </div>
                        )}

                        {paginationData.total > 0 && (
                          <Pagination
                            totalPages={paginationData.last_page}
                            currentPage={currentPage}
                            setCurrentPage={allProps.setCurrentPage}
                          />
                        )}
                      </>
                    ) : (
                      <div className="text-center py-5">
                        <div className="mb-3">
                          <i className="icon-search" style={{ fontSize: "48px", color: "#ccc" }}></i>
                        </div>
                        <h4>No products found</h4>
                        <p className="text-muted">Try adjusting your filters</p>
                        <button 
                          className="btn btn-primary mt-3"
                          onClick={allProps.clearFilter}
                        >
                          Clear All Filters
                        </button>
                      </div>
                    )}
                  </>
                )}
              </div>
            </div>
          </div>

            <div 
              className="category-description-2 mt-5" 
              dangerouslySetInnerHTML={{ __html: categoryData?.description_2 }} 
            />
        </div>
      </section>
      
      <FilterModal allProps={allProps} />
    </>
  );
}