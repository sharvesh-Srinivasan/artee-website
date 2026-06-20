"use client";

import React, { useState, useEffect, use } from "react";
import BlogDetail1 from "@/components/blogs/BlogDetail1";
import RelatedBlogs from "@/components/blogs/RelatedBlogs";
import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import Loader from "@/components/common/Loader";

export default function BlogDetailsPage({ params }) {
  // ✅ unwrap the params promise
  const { id } = use(params);

  const [loading, setLoading] = useState(true);
  const [blog, setBlog] = useState(null);

  useEffect(() => {
    async function fetchData() {
      const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/blog/posts/${id}`);
      const json = await res.json();
      if (json.success) {
        setBlog(json.data);
      }
      setLoading(false);
    }

    fetchData();
  }, [id]);

  if (loading) return <Loader />;
  if (!blog) return <p className="text-center mt-10">Blog not found</p>;

  return (
    <>
      <Topbar3 />
      <Header1 />
      <BlogDetail1 blog={blog} />
      <RelatedBlogs />
      <Footer1 />
    </>
  );
}
