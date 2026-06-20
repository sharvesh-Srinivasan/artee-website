"use client";
import React, { useState, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import { useContextElement } from "@/context/Context";
import { useRoutes } from "@/hooks/useRoutes";

export default function CartModal() {
  const { cartProducts, removeFromCart, totalPrice, fetchCart } =
    useContextElement();
  
  const { routes, loading } = useRoutes();

  useEffect(() => {
    fetchCart();
  }, []);

  const [currentOpenPopup, setCurrentOpenPopup] = useState("");

  

  return (
    <div
      className="modal fullRight fade modal-shopping-cart"
      id="shoppingCart"
    >
      <div className="modal-dialog">
        <div className="modal-content">
          <div className="d-flex flex-column flex-grow-1 h-100">
            <div className="header">
              <h5 className="title">Shopping Cart</h5>
              <span
                className="icon-close icon-close-popup"
                data-bs-dismiss="modal"
              />
            </div>

            <div className="wrap">
              <div className="tf-mini-cart-threshold">
                <div className="tf-progress-bar">
                  <div
                    className="value"
                    style={{ width: "0%" }}
                    data-progress={75}
                  >
                    <i className="icon icon-shipping" />
                  </div>
                </div>
                <div className="text-caption-1">
                  Congratulations! You've got free shipping!
                </div>
              </div>

              <div className="tf-mini-cart-wrap">
                <div className="tf-mini-cart-main">
                  <div className="tf-mini-cart-sroll">
                    {cartProducts.length ? (
                      <div className="tf-mini-cart-items">
                        {cartProducts.map((item, i) => (
                          <div
                            key={i}
                            className="tf-mini-cart-item file-delete"
                          >
                            <div className="tf-mini-cart-image">
                              <Image
                                src={item.product.img_src}
                                alt={item.product.title}
                                width={600}
                                height={800}
                                className="lazyload"
                              />
                            </div>
                            <div className="tf-mini-cart-info flex-grow-1">
                              <div className="mb_12 d-flex align-items-center justify-content-between flex-wrap gap-12">
                                <div className="text-title">
                                  <Link
                                    href={`${routes.productDetails}/${item.product.slug}`}
                                    className="link text-line-clamp-1"
                                  >
                                    {item.product.title}
                                  </Link>
                                </div>
                                  <div
                                    className="text-button tf-btn-remove remove"
                                    onClick={() => removeFromCart(item.product_id)} 
                                  >
                                    Remove
                                  </div>

                              </div>
                              <div className="d-flex align-items-center justify-content-between flex-wrap gap-12">
                                <div className="text-secondary-2">
                                  {/* {item.product.sizes} /{" "}
                                  {Array.isArray(item.product.colors)
                                    ? item.product.colors.join(", ")
                                    : item.product.colors} */}
                                </div>
                                <div className="text-button">
                                  {item.quantity} x $
                                  {parseFloat(item.product.price).toFixed(2)}
                                </div>
                              </div>
                            </div>
                          </div>
                        ))}
                      </div>
                    ) : (
                      <div className="p-4">
                        Your Cart is empty. Start adding favorite products to
                        cart!{" "}
                        <Link className="btn-line" href={routes.shop}>
                          Explore Products
                        </Link>
                      </div>
                    )}
                  </div>
                </div>

                <div className="tf-mini-cart-bottom">
                  <div className="tf-mini-cart-bottom-wrap">
                    <div className="tf-cart-totals-discounts">
                      <h5>Subtotal</h5>
                      <h5 className="tf-totals-total-value">
                        ${totalPrice.toFixed(2)}
                      </h5>
                    </div>

                    <div className="tf-cart-checkbox">
                      <div className="tf-checkbox-wrapp">
                        <input
                          type="checkbox"
                          id="CartDrawer-Form_agree"
                          name="agree_checkbox"
                        />
                        <div>
                          <i className="icon-check" />
                        </div>
                      </div>
                      <label htmlFor="CartDrawer-Form_agree">
                        I agree with{" "}
                        <Link
                          href={routes.termOfUse}
                          title="Terms of Service"
                        >
                          Terms &amp; Conditions
                        </Link>
                      </label>
                    </div>
                    <div className="tf-mini-cart-view-checkout">
                      <Link
                        href={routes.shoppingCart}
                        className="tf-btn w-100 btn-white radius-4 has-border"
                      >
                        <span className="text">View cart</span>
                      </Link>
                      <Link
                        href={routes.checkout}
                        className="tf-btn w-100 btn-fill radius-4"
                      >
                        <span className="text">Check Out</span>
                      </Link>
                    </div>
                    <div className="text-center">
                      <Link
                        className="link text-btn-uppercase"
                        href={routes.shop}
                      >
                        Or continue shopping
                      </Link>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> 
    </div>
  );
}
