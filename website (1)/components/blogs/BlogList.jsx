"use client";

import React, { useEffect, useState } from "react";
import Sidebar from "./Sidebar";
import Pagination from "../common/Pagination";
import Link from "next/link";
import Image from "next/image";
import { useRoutes } from "@/hooks/useRoutes";

export default function BlogList() {
  const [blogs, setBlogs] = useState([]);
  const [currentPage, setCurrentPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const [loading, setLoading] = useState(true);
  const { routes } = useRoutes();
  const postsPerPage = 5;

  // Fetch blogs from API
  useEffect(() => {
    async function fetchBlogs() {
      setLoading(true);
      try {
        const res = await fetch(
          `${process.env.NEXT_PUBLIC_API_URL}/blog/posts?page=${currentPage}&per_page=${postsPerPage}`
        );
        const json = await res.json();
        if (json.success && json.data && Array.isArray(json.data.data)) {
          setBlogs(json.data.data);
          setTotalPages(json.data.meta.last_page || 1);
        }
      } catch (error) {
        console.error("Failed to fetch blogs:", error);
      } finally {
        setLoading(false);
      }
    }
    fetchBlogs();
  }, [currentPage]);

  return (
    <div className="main-content-page">
      <div className="container">
        <div className="row">
          <div className="col-lg-8 mb-lg-30">
            {loading ? (
              // Simple spinner loader
              <div className="text-center py-5">
                <div className="spinner-border text-primary" role="status" style={{ width: "3rem", height: "3rem" }}>
                  <span className="visually-hidden">Loading...</span>
                </div>
                <p className="mt-3 text-muted">Loading blogs...</p>
              </div>
            ) : blogs.length ? (
              blogs.map((post) => (
                <div key={post.slug} className="wg-blog style-row hover-image mb_40">
                  <div className="image">
                    <Image
                      className="lazyload"
                      alt={post.title}
                      src={post.featured_image?.urls.large || "/images/products/item/material-1.jpg"}
                      style={{ width: "100%", height: "200px", objectFit: "cover" }}
                      width={600}
                      height={399}
                    />
                  </div>
                  <div className="content">
                    <div className="d-flex align-items-center justify-content-between flex-wrap gap-10">
                      <div className="meta">
                        <div className="meta-item gap-8">
                          <div className="icon">
                            <i className="icon-calendar" />
                          </div>
                          <p className="text-caption-1">{new Date(post.published_at).toLocaleDateString()}</p>
                        </div>
                      </div>
                    </div>
                    <h5 className="title">
                      <Link className="link" href={`${routes.blogDetail}/${post.slug}`}>
                        {post.title}
                      </Link>
                    </h5>
                    <p>{post.excerpt || post.content.replace(/<[^>]*>/g, "").split(" ").slice(0, 10).join(" ")}</p>
                    <Link
                      href={`${routes.blogDetail}/${post.slug}`}
                      className="link text-button bot-button"
                    >
                      Read More
                    </Link>
                  </div>
                </div>
              ))
            ) : (
              <div className="text-center py-5">
                <p className="text-muted">No blog posts found.</p>
              </div>
            )}

            {/* Pagination */}
            {!loading && blogs.length > 0 && (
              <ul className="wg-pagination">
                <Pagination
                  totalPages={totalPages}
                  currentPage={currentPage}
                  setCurrentPage={setCurrentPage}
                />
              </ul>
            )}
          </div>

          <div className="col-lg-4">
            <Sidebar />
          </div>
        </div>
      </div>
    </div>
  );
}