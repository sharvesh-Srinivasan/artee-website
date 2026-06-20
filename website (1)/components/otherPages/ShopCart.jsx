"use client";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import Link from "next/link";
import CountdownTimer from "../common/Countdown";
import { useContextElement } from "@/context/Context";

export default function ShopCart() {
  const [activeDiscountIndex, setActiveDiscountIndex] = useState(0);

  // 👇 context values
  const { cartProducts, setCartProducts, totalPrice, fetchCart, removeFromCart, updateCartQuantity } =
    useContextElement();

  // fetch cart on mount
  useEffect(() => {
    fetchCart();
    const progress = document.querySelector(".progress-cart .value");
    if (progress) progress.style.width = "70%";
  }, []);

  // update quantity locally
  const setQuantity = (id, quantity) => {
    if (quantity >= 1) {
      updateCartQuantity(id, quantity); // 👈 calls Laravel API
    }
  };

  // ✅ calculate shipping dynamically
  const totalQuantity = cartProducts.reduce((sum, item) => sum + item.quantity, 0);
  const shippingAmount = totalQuantity > 0 ? Math.ceil(totalQuantity / 3) * 15 : 0;
  const finalTotal = totalPrice + shippingAmount;

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="row">
          {/* CART PRODUCTS */}
          <div className="col-xl-8">
            <div className="tf-cart-sold">
              <div className="notification-sold bg-surface">
                <Image
                  className="icon"
                  alt="fire"
                  src="/images/logo/icon-fire.png"
                  width={48}
                  height={49}
                />
                <div className="count-text">
                  Your cart will expire in
                  <CountdownTimer
                    style={4}
                    targetDate={new Date(new Date().getTime() + 10 * 60000)}
                  />{" "}
                  minutes! Please checkout now before your items sell out!
                </div>
              </div>
              <div className="notification-progress">
                <div className="text">
                  Buy{" "}
                  <span className="fw-semibold text-primary">$70.00</span> more
                  to get <span className="fw-semibold">Free Shipping</span>
                </div>
                <div className="progress-cart">
                  <div className="value" style={{ width: "0%" }} data-progress={50}>
                    <span className="round" />
                  </div>
                </div>
              </div>
            </div>

            {cartProducts.length ? (
              <form onSubmit={(e) => e.preventDefault()}>
                <table className="tf-table-page-cart">
                  <thead>
                    <tr>
                      <th>Products</th>
                      <th>Price</th>
                      <th>Quantity</th>
                      <th>Total Price</th>
                      <th />
                    </tr>
                  </thead>
                  <tbody>
                    {cartProducts.map((item, i) => (
                      <tr key={i} className="tf-cart-item file-delete">
                        <td className="tf-cart-item_product">
                          <Link
                            href={`/product-detail/${item.product.id}`}
                            className="img-box"
                          >
                            <Image
                              alt={item.product.title}
                              src={item.product.img_src}
                              width={120}
                              height={120}
                            />
                          </Link>
                          <div className="cart-info">
                            <Link
                              href={`/product-detail/${item.product.id}`}
                              className="cart-title link"
                            >
                              {item.product.title}
                            </Link>
                          </div>
                        </td>
                        <td className="text-center">
                          ${parseFloat(item.product.price).toFixed(2)}
                        </td>
                        <td className="tf-cart-item_quantity">
                          <div className="wg-quantity mx-md-auto">
                            <span
                              className="btn-quantity btn-decrease"
                              onClick={() =>
                                setQuantity(item.product_id, item.quantity - 1)
                              }
                            >
                              -
                            </span>
                            <input
                              type="text"
                              className="quantity-product"
                              value={item.quantity}
                              readOnly
                            />
                            <span
                              className="btn-quantity btn-increase"
                              onClick={() =>
                                setQuantity(item.product_id, item.quantity + 1)
                              }
                            >
                              +
                            </span>
                          </div>
                        </td>
                        <td className="text-center">
                          $
                          {(
                            item.quantity * parseFloat(item.product.price)
                          ).toFixed(2)}
                        </td>
                        <td
                          className="remove-cart"
                          onClick={() => removeFromCart(item.product_id)}
                        >
                          <span className="remove icon icon-close" />
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </form>
            ) : (
              <div>
                Your cart is empty.{" "}
                <Link className="btn-line" href="/shop-default-grid">
                  Explore Products
                </Link>
              </div>
            )}
          </div>

          {/* ORDER SUMMARY */}
          <div className="col-xl-4">
            <div className="fl-sidebar-cart">
              <div className="box-order bg-surface">
                <h5 className="title">Order Summary</h5>

                <div className="subtotal d-flex justify-content-between">
                  <span>Subtotal</span>
                  <span>${totalPrice.toFixed(2)}</span>
                </div>

                <div className="ship">
                  <span className="text-button">Shipping</span>
                  <div className="flex-grow-1">
                    <div className="ship-item d-flex justify-content-between">
                      <span>Standard Shipping</span>
                      <span className="price">${shippingAmount.toFixed(2)}</span>
                    </div>
                  </div>
                </div>

                <h5 className="total-order d-flex justify-content-between">
                  <span>Total</span>
                  <span>${finalTotal.toFixed(2)}</span>
                </h5>

                <Link href={`/checkout`} className="tf-btn btn-reset w-100">
                  Process To Checkout
                </Link>
                <p className="text-button text-center">Or continue shopping</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
