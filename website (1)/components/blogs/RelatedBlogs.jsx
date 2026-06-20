"use client";
import Link from "next/link";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import { Swiper, SwiperSlide } from "swiper/react";
import { Pagination } from "swiper/modules";
import { useRoutes } from "@/hooks/useRoutes";


export default function RelatedBlogs() {
  const [blogs, setBlogs] = useState([]);
  const [loading, setLoading] = useState(true);
  const { routes } = useRoutes();
  useEffect(() => {
    async function fetchBlogs() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/blog/posts?page=1&per_page=50`, {
          cache: "no-store",
        });
        const json = await res.json();

        if (json.success && Array.isArray(json.data.data)) {
          // Shuffle and take 5 random blogs
          const shuffled = [...json.data.data].sort(() => 0.5 - Math.random());
          setBlogs(shuffled.slice(0, 5));
        }
      } catch (err) {
        console.error("Failed to fetch blogs:", err);
      } finally {
        setLoading(false);
      }
    }

    fetchBlogs();
  }, []);

  if (loading) return <p className="text-center mt-10">Loading related blogs...</p>;
  if (!blogs.length) return <p className="text-center mt-10">No related blogs found</p>;

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="row">
          <div className="col-12">
            <div className="heading-section text-center">
              <h3>Related Articles</h3>
              <p className="body-text-1">
                Discover the Hottest Fashion News and Trends Straight from the Runway
              </p>
            </div>
            <Swiper
              dir="ltr"
              className="swiper tf-sw-recent"
              slidesPerView={3}
              spaceBetween={15}
              breakpoints={{
                0: { slidesPerView: 1, spaceBetween: 15 },
                768: { slidesPerView: 2, spaceBetween: 15 },
                1024: { slidesPerView: 3, spaceBetween: 30 },
              }}
              pagination={{ clickable: true, el: ".spd123" }}
              modules={[Pagination]}
            >
              {blogs.map((post) => (
                <SwiperSlide key={post.id} className="swiper-slide">
                  <div className="wg-blog style-1 hover-image">
                    <div className="image">
                      <Image
                        className="lazyload"
                        alt={post.title}
                        src={post?.featured_image?.urls?.large || "/images/products/item/material-1.jpg"}
                        style={{ width: "100%", height: "230px", objectFit: "cover" }}
                        width={615}
                        height={461}
                      />
                    </div>
                    <div className="content">
                      <div className="meta">
                        <div className="meta-item gap-8">
                          <div className="icon">
                            <i className="icon-calendar" />
                          </div>
                          <p className="text-caption-1">{new Date(post.published_at).toLocaleDateString()}</p>
                        </div>
                      </div>
                      <div>
                        <h6 className="title fw-5">
                          <Link className="link" href={`${routes.blogDetail}/${post.slug}`}>
                            {post.title}
                          </Link>
                        </h6>
                        <div className="body-text">
                          {post.excerpt || post.title}
                        </div>
                      </div>
                    </div>
                  </div>
                </SwiperSlide>
              ))}

              <div className="sw-pagination-recent sw-dots type-circle d-flex justify-content-center spd123" />
            </Swiper>
          </div>
        </div>
      </div>
    </section>
  );
}
