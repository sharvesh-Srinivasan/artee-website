"use client";

export default function Pagination({ totalPages, currentPage, setCurrentPage }) {
  // Generate page numbers to display
  const getPageNumbers = () => {
    const pages = [];
    const maxVisible = 5;
    
    let start = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let end = Math.min(totalPages, start + maxVisible - 1);

    if (end - start < maxVisible - 1) {
      start = Math.max(1, end - maxVisible + 1);
    }

    for (let i = start; i <= end; i++) {
      pages.push(i);
    }

    return pages;
  };

  const pageNumbers = getPageNumbers();

  // Handle page change
  const handlePageChange = (page) => {
    if (page >= 1 && page <= totalPages && page !== currentPage) {
      setCurrentPage(page);
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  };

  // Don't show pagination if only 1 page
  if (totalPages <= 1) return null;

  return (
    <div className="tf-pagination-wrap mt-5">
      <ul className="tf-pagination-list">
        {/* Previous Button */}
        <li className={currentPage === 1 ? "disabled" : ""}>
          <button
            className="pagination-link pagination-arrow animate-hover-btn"
            onClick={() => handlePageChange(currentPage - 1)}
            disabled={currentPage === 1}
            aria-label="Previous page"
          >
            <svg 
              width="16" 
              height="16" 
              viewBox="0 0 16 16" 
              fill="none" 
              xmlns="http://www.w3.org/2000/svg"
            >
              <path 
                d="M10 12L6 8L10 4" 
                stroke="currentColor" 
                strokeWidth="1.5" 
                strokeLinecap="round" 
                strokeLinejoin="round"
              />
            </svg>
          </button>
        </li>

        {/* First Page */}
        {pageNumbers[0] > 1 && (
          <>
            <li>
              <button
                className="pagination-link animate-hover-btn"
                onClick={() => handlePageChange(1)}
              >
                1
              </button>
            </li>
            {pageNumbers[0] > 2 && (
              <li className="pagination-dots">
                <span>...</span>
              </li>
            )}
          </>
        )}

        {/* Page Numbers */}
        {pageNumbers.map((page) => (
          <li key={page}>
            <button
              className={`pagination-link animate-hover-btn ${
                currentPage === page ? "active" : ""
              }`}
              onClick={() => handlePageChange(page)}
            >
              {page}
            </button>
          </li>
        ))}

        {/* Last Page */}
        {pageNumbers[pageNumbers.length - 1] < totalPages && (
          <>
            {pageNumbers[pageNumbers.length - 1] < totalPages - 1 && (
              <li className="pagination-dots">
                <span>...</span>
              </li>
            )}
            <li>
              <button
                className="pagination-link animate-hover-btn"
                onClick={() => handlePageChange(totalPages)}
              >
                {totalPages}
              </button>
            </li>
          </>
        )}

        {/* Next Button */}
        <li className={currentPage === totalPages ? "disabled" : ""}>
          <button
            className="pagination-link pagination-arrow animate-hover-btn"
            onClick={() => handlePageChange(currentPage + 1)}
            disabled={currentPage === totalPages}
            aria-label="Next page"
          >
            <svg 
              width="16" 
              height="16" 
              viewBox="0 0 16 16" 
              fill="none" 
              xmlns="http://www.w3.org/2000/svg"
            >
              <path 
                d="M6 12L10 8L6 4" 
                stroke="currentColor" 
                strokeWidth="1.5" 
                strokeLinecap="round" 
                strokeLinejoin="round"
              />
            </svg>
          </button>
        </li>
      </ul>

      {/* Pagination Info */}
      <div className="pagination-info text-center mt-3">
        <span className="text-muted">
          Page {currentPage} of {totalPages}
        </span>
      </div>

      {/* Custom Styles */}
      <style jsx>{`
        .tf-pagination-wrap {
          display: flex;
          flex-direction: column;
          align-items: center;
          gap: 1rem;
        }

        .tf-pagination-list {
          display: flex;
          align-items: center;
          gap: 0.5rem;
          list-style: none;
          padding: 0;
          margin: 0;
          flex-wrap: wrap;
          justify-content: center;
        }

        .tf-pagination-list li {
          display: flex;
        }

        .pagination-link {
          display: flex;
          align-items: center;
          justify-content: center;
          min-width: 40px;
          height: 40px;
          padding: 0.5rem;
          border: 1px solid #e5e7eb;
          background: #fff;
          color: #374151;
          font-size: 14px;
          font-weight: 500;
          border-radius: 6px;
          cursor: pointer;
          transition: all 0.3s ease;
          text-decoration: none;
        }

        .pagination-arrow {
          min-width: 40px;
          padding: 0.5rem;
        }

        .pagination-arrow svg {
          display: block;
          transition: transform 0.2s ease;
        }

        .pagination-link:hover:not(:disabled) {
          background: #f9fafb;
          border-color: #d1d5db;
          transform: translateY(-2px);
          box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .pagination-arrow:hover:not(:disabled) svg {
          transform: scale(1.1);
        }

        .pagination-link.active {
          background: #000;
          color: #fff;
          border-color: #000;
          pointer-events: none;
        }

        .pagination-link:disabled {
          opacity: 0.5;
          cursor: not-allowed;
        }

        .tf-pagination-list li.disabled .pagination-link {
          opacity: 0.4;
          cursor: not-allowed;
          pointer-events: none;
        }

        .pagination-dots {
          display: flex;
          align-items: center;
          padding: 0 0.5rem;
          color: #9ca3af;
          font-weight: 500;
        }

        .pagination-info {
          font-size: 14px;
          color: #6b7280;
        }

        /* Responsive */
        @media (max-width: 576px) {
          .pagination-link {
            min-width: 36px;
            height: 36px;
            font-size: 13px;
          }

          .pagination-arrow {
            min-width: 36px;
          }

          .pagination-arrow svg {
            width: 14px;
            height: 14px;
          }

          .tf-pagination-list {
            gap: 0.25rem;
          }
        }
      `}</style>
    </div>
  );
}