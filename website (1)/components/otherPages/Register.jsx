"use client";

import Link from "next/link";
import { useState } from "react";
import { useRoutes } from "@/hooks/useRoutes";

export default function Register() {
  const [passwordType, setPasswordType] = useState("password");
  const [confirmPasswordType, setConfirmPasswordType] = useState("password");
  const API_URL = process.env.NEXT_PUBLIC_API_URL;
  const { routes } = useRoutes();

  const [formData, setFormData] = useState({
    username: "",
    email: "",
    password: "",
    confirmPassword: "",
    agree: true,
  });

  const [loading, setLoading] = useState(false);
  const [fieldErrors, setFieldErrors] = useState({});
  const [success, setSuccess] = useState("");

  const togglePassword = () => {
    setPasswordType((prev) => (prev === "password" ? "text" : "password"));
  };

  const toggleConfirmPassword = () => {
    setConfirmPasswordType((prev) =>
      prev === "password" ? "text" : "password"
    );
  };

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setFieldErrors({});
    setSuccess("");

    if (formData.password !== formData.confirmPassword) {
      setFieldErrors({ confirmPassword: ["Passwords do not match!"] });
      setLoading(false);
      return;
    }

    try {
      const res = await fetch(`${API_URL}/register`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify({
          username: formData.username,
          email: formData.email,
          password: formData.password,
          password_confirmation: formData.confirmPassword,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        if (data.errors) {
          setFieldErrors(data.errors);
        } else {
          setFieldErrors({ general: [data.message || "Registration failed!"] });
        }
        return;
      }

      setSuccess("Registration successful! You can login now.");
      setFormData({
        username: "",
        email: "",
        password: "",
        confirmPassword: "",
        agree: true,
      });
    } catch (err) {
      setFieldErrors({ general: [err.message] });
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
              <h4>Register</h4>
            </div>
            <form
              onSubmit={handleSubmit}
              className="form-login form-has-password"
            >
              <div className="wrap">
                {/* Username */}
                <fieldset>
                  <input
                    type="text"
                    placeholder="Username*"
                    name="username"
                    value={formData.username}
                    onChange={handleChange}
                  />
                  {fieldErrors.username && (
                    <p className="text-danger">{fieldErrors.username[0]}</p>
                  )}
                </fieldset>

                {/* Email */}
                <fieldset>
                  <input
                    type="email"
                    placeholder="Email address*"
                    name="email"
                    value={formData.email}
                    onChange={handleChange}
                  />
                  {fieldErrors.email && (
                    <p className="text-danger">{fieldErrors.email[0]}</p>
                  )}
                </fieldset>

                {/* Password */}
                <fieldset className="position-relative password-item">
                  <input
                    className="input-password"
                    type={passwordType}
                    placeholder="Password*"
                    name="password"
                    value={formData.password}
                    onChange={handleChange}
                  />
                  <span
                    className={`toggle-password ${
                      !(passwordType === "text") ? "unshow" : ""
                    }`}
                    onClick={togglePassword}
                  >
                    <i
                      className={`icon-eye-${
                        !(passwordType === "text") ? "hide" : "show"
                      }-line`}
                    />
                  </span>
                  {fieldErrors.password && (
                    <p className="text-danger">{fieldErrors.password[0]}</p>
                  )}
                </fieldset>

                {/* Confirm Password */}
                <fieldset className="position-relative password-item">
                  <input
                    className="input-password"
                    type={confirmPasswordType}
                    placeholder="Confirm Password*"
                    name="confirmPassword"
                    value={formData.confirmPassword}
                    onChange={handleChange}
                  />
                  <span
                    className={`toggle-password ${
                      !(confirmPasswordType === "text") ? "unshow" : ""
                    }`}
                    onClick={toggleConfirmPassword}
                  >
                    <i
                      className={`icon-eye-${
                        !(confirmPasswordType === "text") ? "hide" : "show"
                      }-line`}
                    />
                  </span>
                  {fieldErrors.confirmPassword && (
                    <p className="text-danger">
                      {fieldErrors.confirmPassword[0]}
                    </p>
                  )}
                </fieldset>

                {/* Terms */}
                <div className="d-flex align-items-center">
                  <div className="tf-cart-checkbox">
                    <div className="tf-checkbox-wrapp">
                      <input
                        checked={formData.agree}
                        type="checkbox"
                        id="login-form_agree"
                        name="agree"
                        onChange={(e) =>
                          setFormData({ ...formData, agree: e.target.checked })
                        }
                      />
                      <div>
                        <i className="icon-check" />
                      </div>
                    </div>
                    <label
                      className="text-secondary-2"
                      htmlFor="login-form_agree"
                    >
                      I agree to the&nbsp;
                    </label>
                  </div>
                  <Link href={routes.termOfUse} title="Terms of Service">
                    Terms of User
                  </Link>
                </div>
              </div>

              {/* General error */}
              {fieldErrors.general && (
                <p className="text-danger mt-2">{fieldErrors.general[0]}</p>
              )}
              {success && <p className="text-success mt-2">{success}</p>}

              <div className="button-submit">
                <button
                  className="tf-btn btn-fill"
                  type="submit"
                  disabled={loading}
                >
                  <span className="text text-button">
                    {loading ? "Registering..." : "Register"}
                  </span>
                </button>
              </div>
            </form>
          </div>

          <div className="right">
            <h4 className="mb_8">Already have an account?</h4>
            <p className="text-secondary">
              Welcome back. Sign in to access your personalized experience,
              saved preferences, and more. We're thrilled to have you with us
              again!
            </p>
            <Link href={routes.login} className="tf-btn btn-fill">
              <span className="text text-button">Login</span>
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
