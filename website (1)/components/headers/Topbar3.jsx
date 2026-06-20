"use client";

export default function Topbar3({ settings }) {
  // Agar settings nahi aayi (loading state), skeleton dikhao
  if (!settings) {
    return (
      <div className="tf-topbar topbar-white bg-main">
        <div className="container">
          <div className="row justify-content-center">
            <div className="col-xl-8 col-12 text-center">
              <div className="wrapper-slider-topbar">
                {/* SKELETON LOADER */}
                <div className="skeleton-loader">
                  <div className="skeleton-text"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    );
  }

  // Jab data aa jaye, actual content dikhao
  return (
    <div className="tf-topbar topbar-white bg-main">
      <div className="container">
        <div className="row justify-content-center">
          <div className="col-xl-8 col-12 text-center">
            <div className="wrapper-slider-topbar">
              <p className="top-bar-text text-line-clamp-1 text-btn-uppercase fw-semibold letter-1">
                {settings?.top_bar || "Free shipping on all orders over $20.00"}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}