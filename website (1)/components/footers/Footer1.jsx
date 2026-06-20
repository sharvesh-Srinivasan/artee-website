"use client";
import React, { useEffect, useState } from "react";
import Image from "next/image";
import Link from "next/link";

import CurrencySelect from "../common/CurrencySelect";
import LanguageSelect from "../common/LanguageSelect";
import ToolbarBottom from "../headers/ToolbarBottom";
import ScrollTop from "../common/ScrollTop";
import { getFooterLinks, socialLinks } from "@/data/footerLinks";
import axios from "axios";
import { useRoutes } from "@/contexts/RouteContext";

export default function Footer1({
  border = true,
  dark = false,
  hasPaddingBottom = false,
  settings, // PROPS SE SETTINGS RECEIVE KARO
  footerData, // Footer API data
}) {
  const { routes, loading: routesLoading } = useRoutes();
  const [success, setSuccess] = useState(true);
  const [showMessage, setShowMessage] = useState(false);
  const footerLinks = getFooterLinks(routes);

  // Build dynamic social links from footer API data, fallback to static
  const dynamicSocialLinks = footerData?.social_links ? [
    footerData.social_links.facebook && { href: footerData.social_links.facebook, className: "social-facebook", iconClass: "icon-fb" },
    footerData.social_links.twitter && { href: footerData.social_links.twitter, className: "social-twiter", iconClass: "icon-x" },
    footerData.social_links.instagram && { href: footerData.social_links.instagram, className: "social-instagram", iconClass: "icon-instagram" },
  ].filter(Boolean) : socialLinks;

  const handleShowMessage = () => {
    setShowMessage(true);
    setTimeout(() => {
      setShowMessage(false);
    }, 2000);
  };

  const sendEmail = async (e) => {
    e.preventDefault();
    const email = e.target.email.value;

    try {
      const response = await axios.post(
        "https://express-brevomail.vercel.app/api/contacts",
        { email }
      );

      if ([200, 201].includes(response.status)) {
        e.target.reset();
        setSuccess(true);
        handleShowMessage();
      } else {
        setSuccess(false);
        handleShowMessage();
      }
    } catch (error) {
      console.error("Error:", error.response?.data || "An error occurred");
      setSuccess(false);
      handleShowMessage();
      e.target.reset();
    }
  };

  useEffect(() => {
    const headings = document.querySelectorAll(".footer-heading-mobile");

    const toggleOpen = (event) => {
      const parent = event.target.closest(".footer-col-block");
      const content = parent.querySelector(".tf-collapse-content");

      if (parent.classList.contains("open")) {
        parent.classList.remove("open");
        content.style.height = "0px";
      } else {
        parent.classList.add("open");
        content.style.height = content.scrollHeight + 10 + "px";
      }
    };

    headings.forEach((heading) => {
      heading.addEventListener("click", toggleOpen);
    });

    return () => {
      headings.forEach((heading) => {
        heading.removeEventListener("click", toggleOpen);
      });
    };
  }, []);

  // SKELETON LOADER - Jab settings nahi aayi
  if (!settings) {
    return (
      <>
        <footer
          id="footer"
          className={`footer ${dark ? "bg-main" : ""} ${hasPaddingBottom ? "has-pb" : ""}`}
        >
          <div className={`footer-wrap ${!border ? "border-0" : ""}`}>
            <div className="footer-body">
              <div className="container">
                <div className="row">
                  <div className="col-lg-4">
                    <div className="footer-infor">
                      <div className="skeleton-footer-logo"></div>
                      <div className="skeleton-footer-address"></div>
                      <div className="skeleton-footer-address-short"></div>
                      <div className="skeleton-footer-button"></div>
                      <div className="skeleton-footer-contact">
                        <div className="skeleton-contact-item"></div>
                        <div className="skeleton-contact-item"></div>
                      </div>
                      <div className="skeleton-social-icons"></div>
                    </div>
                  </div>
                  <div className="col-lg-4">
                    <div className="footer-menu">
                      {[1, 2].map((item) => (
                        <div className="footer-col-block" key={item}>
                          <div className="skeleton-footer-heading"></div>
                          <div className="skeleton-footer-links">
                            {[1, 2, 3, 4].map((link) => (
                              <div key={link} className="skeleton-footer-link"></div>
                            ))}
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                  <div className="col-lg-4">
                    <div className="footer-col-block">
                      <div className="skeleton-footer-heading"></div>
                      <div className="skeleton-newsletter-text"></div>
                      <div className="skeleton-newsletter-input"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </footer>
        <ScrollTop hasPaddingBottom={hasPaddingBottom} />
        <ToolbarBottom />
      </>
    );
  }

  return (
    <>
      <footer
        id="footer"
        className={`footer ${dark ? "bg-main" : ""} ${hasPaddingBottom ? "has-pb" : ""}`}
      >
        <div className={`footer-wrap ${!border ? "border-0" : ""}`}>
          <div className="footer-body">
            <div className="container">
              <div className="row">
                <div className="col-lg-4">
                  <div className="footer-infor">
                    <div className="footer-logo">
                      <Link href={`/`}>
                        <Image
                          alt=""
                          src={dark ? "/images/logo.jpg" : "/images/logo.jpg"}
                          width={127}
                          height={24}
                          style={{ marginTop: "-50px", width: "auto", height: "80px" }}
                        />
                      </Link>
                    </div>
                    <div className="footer-address">
                      <p>{settings.contact_address}</p>
                      <Link
                        href={routes.contact}
                        className={`tf-btn-default fw-6 ${dark ? "style-white" : ""}`}
                      >
                        GET DIRECTION
                        <i className="icon-arrowUpRight" />
                      </Link>
                    </div>
                    <ul className="footer-info">
                      <li>
                        <i className="icon-mail" />
                        <p>{settings.contact_email}</p>
                      </li>
                      <li>
                        <i className="icon-phone" />
                        <p>{settings.contact_phone}</p>
                      </li>
                    </ul>
                    <ul className={`tf-social-icon ${dark ? "style-white" : ""}`}>
                      {dynamicSocialLinks.map((link, index) => (
                        <li key={index}>
                          <a href={link.href} className={link.className} target="_blank" rel="noopener noreferrer">
                            <i className={`icon ${link.iconClass}`} />
                          </a>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
                <div className="col-lg-4">
                  <div className="footer-menu">
                    {footerLinks.map((section, sectionIndex) => (
                      <div className="footer-col-block" key={sectionIndex}>
                        <div className="footer-heading text-button footer-heading-mobile">
                          {section.heading}
                        </div>
                        <div className="tf-collapse-content">
                          <ul className="footer-menu-list">
                            {section.items.map((item, itemIndex) => (
                              <li className="text-caption-1" key={itemIndex}>
                                {item.isLink && item.href ? (
                                  <Link href={item.href} className="footer-menu_item">
                                    {item.label}
                                  </Link>
                                ) : (
                                  <a href={item.href} className="footer-menu_item">
                                    {item.label}
                                  </a>
                                )}
                              </li>
                            ))}
                          </ul>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
                <div className="col-lg-4">
                  <div className="footer-col-block">
                    <div className="footer-heading text-button footer-heading-mobile">
                      Newsletter
                    </div>
                    <div className="tf-collapse-content">
                      <div className="footer-newsletter">
                        <p className="text-caption-1">
                          {footerData?.newsletter_text || "Sign up for our newsletter and get 10% off your first purchase"}
                        </p>
                        <div
                          className={`tfSubscribeMsg footer-sub-element ${
                            showMessage ? "active" : ""
                          }`}
                        >
                          {success ? (
                            <p style={{ color: "rgb(52, 168, 83)" }}>
                              You have successfully subscribed.
                            </p>
                          ) : (
                            <p style={{ color: "red" }}>Something went wrong</p>
                          )}
                        </div>
                        <form
                          onSubmit={sendEmail}
                          className={`form-newsletter subscribe-form ${
                            dark ? "style-black" : ""
                          }`}
                        >
                          <div className="subscribe-content">
                            <fieldset className="email">
                              <input
                                type="email"
                                name="email"
                                className="subscribe-email"
                                placeholder="Enter your e-mail"
                                tabIndex={0}
                                aria-required="true"
                              />
                            </fieldset>
                            <div className="button-submit">
                              <button className="subscribe-button" type="submit">
                                <i className="icon icon-arrowUpRight" />
                              </button>
                            </div>
                          </div>
                          <div className="subscribe-msg" />
                        </form>
                        <div className="tf-cart-checkbox">
                          <div className="tf-checkbox-wrapp">
                            <input
                              className=""
                              type="checkbox"
                              id="footer-Form_agree"
                              name="agree_checkbox"
                            />
                            <div>
                              <i className="icon-check" />
                            </div>
                          </div>
                          <label className="text-caption-1" htmlFor="footer-Form_agree">
                            By clicking subscribe, you agree to the{" "}
                            <Link className="fw-6 link" href={`/term-of-use`}>
                              Terms of Service
                            </Link>{" "}
                            and{" "}
                            <a className="fw-6 link" href="#">
                              Privacy Policy
                            </a>
                            .
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>
      <ScrollTop hasPaddingBottom={hasPaddingBottom} />
      <ToolbarBottom />
    </>
  );
}