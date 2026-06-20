"use client";
import React, { useRef, useState } from "react";

export default function Contact3() {
  const formRef = useRef();
  const [success, setSuccess] = useState(true);
  const [showMessage, setShowMessage] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [errors, setErrors] = useState({});

  const handleShowMessage = () => {
    setShowMessage(true);
    setTimeout(() => {
      setShowMessage(false);
    }, 3000);
  };

  const validateForm = (formData) => {
    const newErrors = {};
    const name = formData.get("name")?.trim();
    const email = formData.get("email")?.trim();
    const phone = formData.get("phone")?.trim();
    const message = formData.get("message")?.trim();

    // Name validation
    if (!name) {
      newErrors.name = "Name is required";
    } else if (name.length < 2) {
      newErrors.name = "Name must be at least 2 characters";
    }

    // Email validation
    if (!email) {
      newErrors.email = "Email is required";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      newErrors.email = "Please enter a valid email address";
    }

    // Phone validation (optional, but validate format if provided)
    if (phone && !/^\d{10,15}$/.test(phone)) {
      newErrors.phone = "Please enter a valid phone number (10-15 digits)";
    }

    // Message validation
    if (!message) {
      newErrors.message = "Message is required";
    } else if (message.length < 10) {
      newErrors.message = "Message must be at least 10 characters";
    }

    return newErrors;
  };

  const sendMail = async (e) => {
    e.preventDefault();
    
    // Clear previous errors
    setErrors({});

    // Get form data and validate
    const formData = new FormData(formRef.current);
    const validationErrors = validateForm(formData);

    // If there are validation errors, show them and don't submit
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/contact`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          name: formData.get("name"),
          email: formData.get("email"),
          phone: formData.get("phone") || "",
          message: formData.get("message"),
        }),
      });

      const data = await response.json();

      if (response.ok) {
        setSuccess(true);
        handleShowMessage();
        formRef.current.reset();
      } else {
        setSuccess(false);
        handleShowMessage();
      }
    } catch (error) {
      console.error("Error:", error);
      setSuccess(false);
      handleShowMessage();
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <section className="flat-spacing pt-0">
      <div className="container">
        <div className="heading-section text-center">
          <h3 className="heading">Get In Touch</h3>
          <p className="subheading">
            Use the form below to get in touch with the sales team
          </p>
        </div>
        <div
          className={`tfSubscribeMsg footer-sub-element ${
            showMessage ? "active" : ""
          }`}
        >
          {success ? (
            <p style={{ color: "rgb(52, 168, 83)" }}>
              Message Sent Successfully
            </p>
          ) : (
            <p style={{ color: "red" }}>Something went wrong. Please try again.</p>
          )}
        </div>
        <form
          onSubmit={sendMail}
          ref={formRef}
          id="contactform"
          className="form-leave-comment"
          noValidate
        >
          <div className="wrap">
            <div className="cols">
              <fieldset className="">
                <input
                  className={errors.name ? "error-input" : ""}
                  type="text"
                  placeholder="Your Name*"
                  name="name"
                  id="name"
                  tabIndex={1}
                  disabled={isLoading}
                />
                {errors.name && (
                  <span style={{ color: "red", fontSize: "12px", marginTop: "4px", display: "block" }}>
                    {errors.name}
                  </span>
                )}
              </fieldset>
              <fieldset className="">
                <input
                  className={errors.email ? "error-input" : ""}
                  type="email"
                  placeholder="Your Email*"
                  name="email"
                  id="email"
                  tabIndex={2}
                  disabled={isLoading}
                />
                {errors.email && (
                  <span style={{ color: "red", fontSize: "12px", marginTop: "4px", display: "block" }}>
                    {errors.email}
                  </span>
                )}
              </fieldset>
              <fieldset className="">
                <input
                  className={errors.phone ? "error-input" : ""}
                  type="tel"
                  placeholder="Your phone (optional)"
                  name="phone"
                  id="phone"
                  tabIndex={3}
                  disabled={isLoading}
                />
                {errors.phone && (
                  <span style={{ color: "red", fontSize: "12px", marginTop: "4px", display: "block" }}>
                    {errors.phone}
                  </span>
                )}
              </fieldset>
            </div>
            <fieldset className="">
              <textarea
                className={errors.message ? "error-input" : ""}
                name="message"
                id="message"
                rows={4}
                placeholder="Your Message*"
                tabIndex={4}
                disabled={isLoading}
              />
              {errors.message && (
                <span style={{ color: "red", fontSize: "12px", marginTop: "4px", display: "block" }}>
                  {errors.message}
                </span>
              )}
            </fieldset>
          </div>
          <div className="button-submit send-wrap">
            <button 
              className="tf-btn btn-fill" 
              type="submit"
              disabled={isLoading}
              style={{ 
                opacity: isLoading ? 0.7 : 1,
                cursor: isLoading ? "not-allowed" : "pointer"
              }}
            >
              <span className="text text-button">
                {isLoading ? "Sending..." : "Send message"}
              </span>
            </button>
          </div>
        </form>
      </div>
    </section>
  );
}