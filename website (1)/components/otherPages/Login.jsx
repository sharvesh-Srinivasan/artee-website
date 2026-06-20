"use client";
import React, { useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { useRoutes } from "@/hooks/useRoutes";

export default function Login() {
  const router = useRouter();
  const [passwordType, setPasswordType] = useState("password");
  const { routes } = useRoutes();

  const [formData, setFormData] = useState({
    username_or_email: "",
    password: "",
    remember: false,
  });
  const [loading, setLoading] = useState(false);
  const [fieldErrors, setFieldErrors] = useState({});
  const [generalError, setGeneralError] = useState("");
  const API_URL = process.env.NEXT_PUBLIC_API_URL;
  const togglePassword = () => {
    setPasswordType((prev) => (prev === "password" ? "text" : "password"));
  };

  const handleChange = (e) => {
    const { name, value, type, checked } = e.target;
    setFormData({
      ...formData,
      [name]: type === "checkbox" ? checked : value,
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setFieldErrors({});
    setGeneralError("");

    if (!formData.username_or_email) {
      setFieldErrors({ username_or_email: ["Username or email is required."] });
      setLoading(false);
      return;
    }

    if (!formData.password) {
      setFieldErrors({ password: ["Password is required."] });
      setLoading(false);
      return;
    }

    try {
    const res = await fetch(`${API_URL}/login`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify({
          username_or_email: formData.username_or_email,
          password: formData.password,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        if (data.errors) {
          setFieldErrors(data.errors);
        } else {
          setGeneralError(data.message || "Login failed");
        }
        return;
      }

      // Save token and user in localStorage
      localStorage.setItem("token", data.token);
      localStorage.setItem("user", JSON.stringify(data.user));

      // Redirect to dashboard or homepage
      router.push("/my-account");
    } catch (err) {
      setGeneralError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="login-wrap">
          <div className="left">
            <div className="heading">
              <h4>Login</h4>
            </div>
            <form onSubmit={handleSubmit} className="form-login form-has-password">
              <div className="wrap">
                {/* Username or Email */}
                <fieldset>
                  <input
                    type="text"
                    placeholder="Username or email*"
                    name="username_or_email"
                    value={formData.username_or_email}
                    onChange={handleChange}
                  />
                  {fieldErrors.username_or_email && (
                    <p className="text-danger">{fieldErrors.username_or_email[0]}</p>
                  )}
                </fieldset>

                {/* Password */}
                <fieldset className="position-relative password-item">
                  <input
                    type={passwordType}
                    placeholder="Password*"
                    name="password"
                    value={formData.password}
                    onChange={handleChange}
                  />
                  <span
                    className={`toggle-password ${
                      passwordType === "password" ? "unshow" : ""
                    }`}
                    onClick={togglePassword}
                  >
                    <i
                      className={`icon-eye-${
                        passwordType === "password" ? "hide" : "show"
                      }-line`}
                    />
                  </span>
                  {fieldErrors.password && (
                    <p className="text-danger">{fieldErrors.password[0]}</p>
                  )}
                </fieldset>

                {/* Remember me */}
                <div className="d-flex align-items-center justify-content-between">
                  <div className="tf-cart-checkbox">
                    <div className="tf-checkbox-wrapp">
                      <input
                        checked={formData.remember}
                        type="checkbox"
                        id="login-form_agree"
                        name="remember"
                        onChange={handleChange}
                      />
                      <div>
                        <i className="icon-check" />
                      </div>
                    </div>
                    <label htmlFor="login-form_agree"> Remember me </label>
                  </div>
                  <Link
                    href={routes.forgetPassword}
                    className="font-2 text-button forget-password link"
                  >
                    Forgot Your Password?
                  </Link>
                </div>

                {/* General Error */}
                {generalError && <p className="text-danger mt-2">{generalError}</p>}

                <div className="button-submit">
                  <button className="tf-btn btn-fill" type="submit" disabled={loading}>
                    <span className="text text-button">
                      {loading ? "Logging in..." : "Login"}
                    </span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div className="right">
            <h4 className="mb_8">New Customer</h4>
            <p className="text-secondary">
              Be part of our growing family of new customers! Join us today and
              unlock a world of exclusive benefits, offers, and personalized
              experiences.
            </p>
            <Link href={routes.register} className="tf-btn btn-fill">
              <span className="text text-button">Register</span>
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
