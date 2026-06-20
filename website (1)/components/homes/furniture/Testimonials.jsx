"use client";

import { Swiper, SwiperSlide } from "swiper/react";
import Image from "next/image";
import { Pagination } from "swiper/modules";
import Link from "next/link";
import { useRoutes } from "@/hooks/useRoutes";

export default function Testimonials({ reviews }) {

    const { routes } = useRoutes();
  
  // SKELETON LOADER
  if (!reviews || reviews.length === 0) {
    return (
      <section className="flat-spacing">
        <div className="container">
          <div className="heading-section text-center">
            <div className="skeleton-heading-testimonial"></div>
            <div className="skeleton-subheading-testimonial"></div>
          </div>

          <div className="testimonials-skeleton">
            {[1, 2].map((item) => (
              <div key={item} className="skeleton-testimonial-item">
                <div className="skeleton-testimonial-image"></div>
                <div className="skeleton-testimonial-content">
                  <div className="skeleton-stars"></div>
                  <div className="skeleton-review-text"></div>
                  <div className="skeleton-review-text-short"></div>
                  <div className="skeleton-author"></div>
                  <div className="skeleton-product-info">
                    <div className="skeleton-avatar-circle"></div>
                    <div>
                      <div className="skeleton-product-title"></div>
                      <div className="skeleton-verified"></div>
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>
    );
  }

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="heading-section text-center wow fadeInUp">
          <h3 className="heading">Customer Say!</h3>
          <p className="subheading">
            Our customers adore our products, and we constantly aim to delight them.
          </p>
        </div>

        <Swiper
          dir="ltr"
          spaceBetween={15}
          slidesPerView={2}
          breakpoints={{
            1024: { slidesPerView: 2, spaceBetween: 30 },
            768: { slidesPerView: 1.3, spaceBetween: 30 },
            0: { slidesPerView: 1, spaceBetween: 15 },
          }}
          modules={[Pagination]}
          pagination={{ clickable: true, el: ".spd53" }}
          className="swiper tf-sw-testimonial wow fadeInUp"
        >
          {reviews.slice(0, 3).map((review) => (
            <SwiperSlide key={review.id}>
              <div className="testimonial-item hover-img">
                <div className="img-style">
                  <Image
                    src={review.product_image}
                    alt={review.product_title}
                    width={351}
                    height={468}
                  />
                  <Link
                    href={`${routes.productDetails}/${review.product_slug}`}
                    className="box-icon hover-tooltip center"
                  >
                    <span className="icon icon-eye" />
                    <span className="tooltip">View Details</span>
                  </Link>
                </div>
                <div className="content">
                  <div className="content-top">
                    <div className="list-star-default">
                      {[...Array(review.rating)].map((_, i) => (
                        <i key={i} className="icon icon-star" />
                      ))}
                    </div>
                    <p className="text-secondary">{review.review}</p>
                    <div className="box-author">
                      <div className="text-title author">{review.customer_name}</div>
                    </div>
                  </div>
                  <div className="box-avt">
                    <div className="avatar avt-60 round">
                      {review.customer_image && typeof review.customer_image === 'string' && review.customer_image.trim() !== '' ? (
                        <Image
                          alt={review.customer_name || "User avatar"}
                          src={review.customer_image}
                          width={104}
                          height={104}
                          style={{ borderRadius: "50%" }}
                        />
                      ) : (
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <g id="SVGRepo_bgCarrier" strokeWidth="0"></g>
                          <g id="SVGRepo_tracerCarrier" strokeLinecap="round" strokeLinejoin="round"></g>
                          <g id="SVGRepo_iconCarrier">
                            <path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#000000" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"></path>
                          </g>
                        </svg>
                      )}
                    </div>
                    <div className="box-price">
                      <p className="text-title text-line-clamp-1">
                        {review.product_title}
                      </p>
                      <div className="text-button price">
                        Verified Review
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </SwiperSlide>
          ))}
        </Swiper>

        <div className="sw-pagination-testimonial sw-dots type-circle d-flex justify-content-center spd53" />
      </div>
    </section>
  );
}