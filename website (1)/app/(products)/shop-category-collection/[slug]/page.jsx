"use client";

import React, { useEffect, useState } from "react";
import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import SubcategoryCollections from "@/components/products/subcategoryCollections";
import Link from "next/link";
import Loader from "@/components/common/Loader";

export default function ShopCategoryCollectionPage({ params }) {
  const [loading, setLoading] = useState(true);
  const [categorySlug, setCategorySlug] = useState(null);

  useEffect(() => {
    // Get slug from params (if using dynamic route)
    // Or from URL if using query params
    const slug = params?.slug || new URLSearchParams(window.location.search).get('category');
    setCategorySlug(slug);
    
    const timer = setTimeout(() => {
      setLoading(false);
    }, 1500);

    return () => clearTimeout(timer);
  }, [params]);

  if (loading) return <Loader />;

  return (
    <>
      <Topbar3 />
      <Header1 />
      <div
        className="page-title"
        style={{ backgroundImage: "url(/images/section/page-title.jpg)" }}
      >
        <div className="container-full">
          <div className="row">
            <div className="col-12">
              <h3 className="heading text-center">Sub Categories</h3>
              <ul className="breadcrumbs d-flex align-items-center justify-content-center">
                <li>
                  <Link className="link" href={`/`}>
                    Homepage
                  </Link>
                </li>
                <li>
                  <i className="icon-arrRight" />
                </li>
                <li>Sub Category</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <SubcategoryCollections categorySlug={categorySlug} />
      <Footer1 />
    </>
  );
}