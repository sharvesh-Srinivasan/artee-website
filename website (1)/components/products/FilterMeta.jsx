"use client";

export default function FilterMeta({ 
  productLength, 
  allProps,
  totalProducts = 0,
  from = 0,
  to = 0 
}) {
  const {
    clearFilter,
    category,
    price,
    availability,
    brands: legacyBrands = [],
    selectedGroups = [],
    selectedDesigns = [],
    selectedApplications = [],
    selectedProductContents = [],
    selectedUses = [],
    selectedCharacteristics = [],
    selectedSpecialties = [],
    selectedColors = [],
    size = "All",
    color = "All",
    activeFilterOnSale = false,
  } = allProps;

  const selectedBrands = allProps.selectedBrands || legacyBrands;

  const baseFilters = [
    category && category !== "all" && category !== "All",
    price[0] !== 0 || price[1] !== 2000,
    availability !== "all" && availability !== "All",
    size !== "All",
    color !== "All",
    activeFilterOnSale,
  ];

  const groupedSelections = [
    selectedBrands,
    selectedGroups,
    selectedDesigns,
    selectedApplications,
    selectedProductContents,
    selectedUses,
    selectedCharacteristics,
    selectedSpecialties,
    selectedColors,
  ];

  const appliedFiltersCount =
    baseFilters.filter(Boolean).length +
    groupedSelections.reduce((total, arr = []) => total + (arr.length > 0 ? 1 : 0), 0);

  const hasActiveFilters = appliedFiltersCount > 0;
  const subtitleText = hasActiveFilters
    ? `${appliedFiltersCount} filter${appliedFiltersCount > 1 ? "s" : ""} active`
    : "Filters are off";

  return (
    <>
      <div className="filter-meta-wrapper d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div className="products-count">
          {totalProducts > 0 ? (
            <>
              <p className="mb-0 fw-semibold">
                Showing <strong>{from}</strong> - <strong>{to}</strong> of {" "}
                <strong>{totalProducts}</strong> products
              </p>
              <span className="meta-subtitle">{subtitleText}</span>
            </>
          ) : (
            <p className="mb-0">No products found</p>
          )}
        </div>

        <div className="meta-actions d-flex align-items-center gap-2">
          {hasActiveFilters ? (
            <button
              onClick={clearFilter}
              className="reset-btn d-flex align-items-center gap-2"
            >
              <i className="icon-refresh" aria-hidden="true"></i>
              Reset filters
            </button>
          ) : (
            <span className="meta-hint text-muted">
              Tip: combine filters to narrow results
            </span>
          )}
        </div>
      </div>

      <style jsx>{`
        .meta-subtitle {
          display: block;
          font-size: 13px;
          color: #6b6b6b;
        }

        .reset-btn {
          border: 1px solid #d7d7d7;
          background: #fff;
          border-radius: 999px;
          font-size: 13px;
          padding: 6px 14px;
          cursor: pointer;
          transition: all 0.2s ease;
        }

        .reset-btn:hover {
          background: #111;
          color: #fff;
          border-color: #111;
        }

        .meta-hint {
          font-size: 13px;
        }
      `}</style>
    </>
  );
}