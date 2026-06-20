"use client";
import { usePathname, useRouter } from "next/navigation";
import "../public/scss/main.scss";
import "photoswipe/style.css";
import "react-range-slider-input/dist/style.css";
import "../public/css/image-compare-viewer.min.css";
import { useEffect, useState } from "react";
import ScrollTop from "@/components/common/ScrollTop";
import Context from "@/context/Context";
import CartModal from "@/components/modals/CartModal";
import QuickView from "@/components/modals/QuickView";
import QuickAdd from "@/components/modals/QuickAdd";
import Compare from "@/components/modals/Compare";
import MobileMenu from "@/components/modals/MobileMenu";
import SearchModal from "@/components/modals/SearchModal";
import SizeGuide from "@/components/modals/SizeGuide";
import Wishlist from "@/components/modals/Wishlist";
import DemoModal from "@/components/modals/DemoModal";
import Categories from "@/components/modals/Categories";
import AccountSidebar from "@/components/modals/AccountSidebar";
import { RouteProvider } from "@/contexts/RouteContext";

export default function RootLayout({ children }) {
  const pathname = usePathname();
  const router = useRouter();
  const [scrollDirection, setScrollDirection] = useState("down");
  const [loading, setLoading] = useState(false);

  // Full screen loader for route changes
  useEffect(() => {
    const handleStart = () => setLoading(true);
    const handleComplete = () => setLoading(false);

    router.events?.on("routeChangeStart", handleStart);
    router.events?.on("routeChangeComplete", handleComplete);
    router.events?.on("routeChangeError", handleComplete);

    return () => {
      router.events?.off("routeChangeStart", handleStart);
      router.events?.off("routeChangeComplete", handleComplete);
      router.events?.off("routeChangeError", handleComplete);
    };
  }, [router]);

  // Header scroll background
  useEffect(() => {
    const handleScroll = () => {
      const header = document.querySelector("header");
      if (window.scrollY > 100) {
        header?.classList.add("header-bg");
      } else {
        header?.classList.remove("header-bg");
      }
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  // Scroll direction
  useEffect(() => {
    setScrollDirection("up");
    const lastScrollY = { current: window.scrollY };

    const handleScroll = () => {
      const currentScrollY = window.scrollY;
      if (currentScrollY > 250) {
        setScrollDirection(
          currentScrollY > lastScrollY.current ? "down" : "up"
        );
      } else {
        setScrollDirection("down");
      }
      lastScrollY.current = currentScrollY;
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, [pathname]);

  // Close modals/offcanvas on route change
  useEffect(() => {
    const bootstrap = require("bootstrap");
    document.querySelectorAll(".modal.show").forEach((modal) => {
      const modalInstance = bootstrap.Modal.getInstance(modal);
      modalInstance?.hide();
    });
    document.querySelectorAll(".offcanvas.show").forEach((offcanvas) => {
      const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvas);
      offcanvasInstance?.hide();
    });
  }, [pathname]);

  // Header hide/show
  useEffect(() => {
    const header = document.querySelector("header");
    if (header) {
      header.style.top = scrollDirection === "up" ? "0px" : "-185px";
    }
  }, [scrollDirection]);

  // Replace your current useEffect with this more comprehensive version
  useEffect(() => {
    if (process.env.NODE_ENV === "production") {
      const style = document.createElement("style");
      style.innerHTML = `
      /* Hide Next.js error overlay */
      [data-nextjs-toast] { display: none !important; }
      [data-nextjs-toast="false"] { display: none !important; }
      [data-nextjs-toast="true"] { display: none !important; }
      
      /* Hide React error overlay */
      [data-react-error-overlay] { display: none !important; }
      
      /* Hide any toast containers */
      .Toastify__toast-container { display: none !important; }
      
      /* Hide Next.js compile error overlay */
      [data-nextjs-compile-error] { display: none !important; }
      
      /* Hide development error boundaries */
      [data-nextjs-dialog-overlay] { display: none !important; }
      
      /* Generic error toast hiding */
      .error-toast,
      .toast-error,
      [class*="error-toast"],
      [class*="toast-error"] { display: none !important; }
    `;
      document.head.appendChild(style);
    }
  }, []);

  // WOW animations
  useEffect(() => {
    const WOW = require("@/utlis/wow");
    const wow = new WOW.default({ mobile: false, live: false });
    wow.init();
  }, [pathname]);

  return (
    <html lang="en">
      <title>artéé fabrics &amp; home Home Fabrics</title>
      <link rel="icon" href="/images/favicon.jpg" />
      <body className="preload-wrapper popup-loader">
        {/* Full-screen loader */}
        {loading && (
          <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div className="loader ease-linear rounded-full border-8 border-t-8 border-gray-200 h-20 w-20"></div>
            <style jsx>{`
              .loader {
                border-top-color: #3498db;
                animation: spin 1s linear infinite;
              }
              @keyframes spin {
                0% {
                  transform: rotate(0deg);
                }
                100% {
                  transform: rotate(360deg);
                }
              }
            `}</style>
          </div>
        )}
        <RouteProvider>
          <Context>
            <div id="wrapper">{children}</div>
            <CartModal />
            <QuickView />
            <QuickAdd />
            <Compare />
            <MobileMenu />
            <SearchModal />
            <SizeGuide />
            <Wishlist />
            <DemoModal />
            <Categories />
            <AccountSidebar />
          </Context>
        </RouteProvider>
      </body>
    </html>
  );
}
