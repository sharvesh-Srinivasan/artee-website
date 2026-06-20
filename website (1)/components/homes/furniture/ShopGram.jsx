"use client";
import React from "react";
import Image from "next/image";
import Link from "next/link";
import { useRoutes } from "@/hooks/useRoutes";

export default function ShopGram() {
    const { routes, loading } = useRoutes();
  
  return (
    <section className="py-5">
      <div className="container">
        {/* Row 30 / 70 */}
        <div className="row align-items-center mb-4">
          {/* Left (30%) */}
          <div className="col-md-4">
            <h2 className="heading">Visit our Stores</h2>
          </div>

          {/* Right (70%) */}
          <div className="col-md-8">
            <p className="mb-0 fs-5">
              The festive spirit takes over Good Earth stores – with vibrant
              silks, classic silhouettes, and occasionwear that gleams for every
              celebration.
            </p>
          </div>
        </div>

        {/* Image + Button */}
        <div className="position-relative d-inline-block">
          <Image
            src="https://res.cloudinary.com/makerinc/c_fill,g_auto,f_auto,q_auto:best,fl_preserve_transparency,dpr_1,w_1366,h_770/maker-live/uploads/6d26b5eafedc18654c5f684a52b8c83a/85e440b8cc20a3eb24dda60abd7a63e3/Rectangle_28.jpg"
            alt="Good Earth Store"
            width={1400}
            height={500}
            className="img-fluid rounded-3"
          />

          {/* Button inside image */}
          <Link
            href={routes.shop}
            className="tf-btn btn-fill btn-white position-absolute bottom-0 start-50 translate-middle-x mb-3"
          >
            <span className="text">Discover</span>
            <i className="icon icon-arrowUpRight" />
          </Link>
        </div>


        {/* Store Locations */}
        <div className="mt-4">
          <div className="d-flex justify-content-between flex-wrap text-uppercase fw-semibold small">
            <span>DELHI</span>|
            <span>MUMBAI</span>|
            <span>JODHPUR</span>|
            <span>KOLKATA</span>|
            <span>LUCKNOW</span>|
            <span>BANGALORE</span>|
            <span>CHENNAI</span>
          </div>
        </div>
      </div>
    </section>
  );
}
