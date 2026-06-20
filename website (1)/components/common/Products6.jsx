"use client";

import ProductCard1 from "@/components/productCards/ProductCard1";
import { Swiper, SwiperSlide } from "swiper/react";
import React, { useEffect, useState } from "react";

export default function Products6() {
  const [products, setProducts] = useState([]);

  useEffect(() => {
    async function fetchProducts() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/products`, {
          cache: "no-store",
        });
        const json = await res.json();

        // ✅ API gives array directly
        if (Array.isArray(json)) {
          const bestSellers = json.filter(
            (product) => product.bestSeller === true
          );
          setProducts(bestSellers);
        } else {
        }
      } catch (error) {
      }
    }

    fetchProducts();
  }, []);

  // return (
  //   <section className="flat-spacing">
  //     <div className="container">
  //       <div className="heading-section text-center wow fadeInUp">
  //         <h3 className="heading">Top Trending</h3>
  //         <p className="subheading text-secondary">
  //           Browse our Top Trending: the hottest picks loved by all.
  //         </p>
  //       </div>

  //       <Swiper
  //         spaceBetween={15}
  //         dir="ltr"
  //         className="swiper tf-sw-latest"
  //         breakpoints={{
  //           0: { slidesPerView: 2, spaceBetween: 15 },
  //           768: { slidesPerView: 3, spaceBetween: 30 },
  //           1200: { slidesPerView: 4, spaceBetween: 30 },
  //         }}
  //       >
  //         {products.slice(0,8).map((product) => (
  //           <SwiperSlide key={product.id}>
  //             <ProductCard1 product={product} />
  //           </SwiperSlide>
  //         ))}
  //       </Swiper>
  //     </div>
  //   </section>
  // );
}
