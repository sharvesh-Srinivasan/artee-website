"use client";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import Link from "next/link";
import Pagination from "../common/Pagination";
import { useRoutes } from "@/hooks/useRoutes";


export default function Collections() {
  const [categories, setCategories] = useState([]);
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 12; // show only 1 card per page
  const { routes, loading } = useRoutes();

  useEffect(() => {
    async function fetchCategories() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/categories`, {
          cache: "no-store",
        });
        const json = await res.json();

        if (Array.isArray(json.data)) {
          setCategories(json.data);
        } else {
          console.error("Unexpected API response:", json);
        }
      } catch (error) {
        console.error("Failed to load categories:", error);
      }
    }

    fetchCategories();
  }, []);

  // calculate total pages
  const totalPages = Math.ceil(categories.length / itemsPerPage);

  // slice data for current page
  const startIndex = (currentPage - 1) * itemsPerPage;
  const currentItems = categories.slice(startIndex, startIndex + itemsPerPage);

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="tf-grid-layout tf-col-2 lg-col-4">
          {currentItems.map((item) => (
            <div
              key={item.id}
              className="collection-position-2 radius-lg style-3 hover-img"
            >
              <Link href={`${routes.shop}?category=${item.slug}`} className="img-style">
                <Image
                  src={item.cdn_url}
                  alt={item.cdn_url || item.name}
                  width={450}
                  height={600}
                />
              </Link>
              <div className="content">
                <Link href={`${routes.shop}?category=${item.slug}`} className="cls-btn">
                  <h6 className="text">{item.name}</h6>
                  <span className="count-item text-secondary">
                    {item.products_count} Items
                  </span>
                  <i className="icon icon-arrowUpRight" />
                </Link>
              </div>
            </div>
          ))}
        </div>

        {/* pagination */}
        {totalPages > 1 && (
          <ul className="wg-pagination justify-content-center">
            <Pagination
              totalPages={totalPages}
              currentPage={currentPage}
              setCurrentPage={setCurrentPage}
            />
          </ul>
        )}
      </div>
    </section>
  );
}
