"use client";

import { iconboxItems } from "@/data/features";
import { Pagination } from "swiper/modules";
import { Swiper, SwiperSlide } from "swiper/react";
import { useEffect, useState } from "react";

export default function Features({ parentClass = "flat-spacing" }) {
  const [features, setFeatures] = useState(iconboxItems);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchFeatures = async () => {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/support/session`, {
          cache: "no-store"
        });
        
        if (res.ok) {
          const data = await res.json();
          if (Array.isArray(data) && data.length > 0) {
            // Map API data to iconbox format
            const apiFeatures = data.map((item, index) => ({
              id: item.id || index + 1,
              // API returns "icon icon-return", normalize to just "icon-return"
              icon: item.icon ? item.icon.replace(/^icon\s+/, '') : "icon-sealCheck",
              title: item.title,
              description: item.description
            }));
            setFeatures(apiFeatures);
          }
        }
      } catch (error) {
        console.error("Failed to fetch support features:", error);
        // Keep using static iconboxItems as fallback
      } finally {
        setLoading(false);
      }
    };

    fetchFeatures();
  }, []);

  return (
    <section className={parentClass}>
      <div className="container">
        <Swiper
          dir="ltr"
          className="swiper tf-sw-iconbox"
          spaceBetween={15}
          breakpoints={{
            1200: { slidesPerView: 4 },
            768: { slidesPerView: 3 },
            576: { slidesPerView: 2 },
            0: { slidesPerView: 1 },
          }}
          modules={[Pagination]}
          pagination={{
            clickable: true,
            el: ".spd2",
          }}
        >
          {features.map((item) => (
            <SwiperSlide key={item.id}>
              <div className="tf-icon-box">
                <div className="icon-box">
                  <span className={`icon ${item.icon}`} />
                </div>
                <div className="content text-center">
                  <h6>{item.title}</h6>
                  <p className="text-secondary">{item.description}</p>
                </div>
              </div>
            </SwiperSlide>
          ))}
          <div className="sw-pagination-iconbox spd2 sw-dots type-circle justify-content-center" />
        </Swiper>
      </div>
    </section>
  );
}
