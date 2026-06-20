"use client";
import React, { useState } from "react";
import Link from "next/link";
import { useRoutes } from "@/hooks/useRoutes";


export default function ForgotPass() {
  const [email, setEmail] = useState("");
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState(null);
  const [error, setError] = useState(null);
  const { routes } = useRoutes();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setMessage(null);
    setError(null);

    try {
      const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/forgot-password`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email }),
      });

      const data = await res.json();

      if (!res.ok) {
        setError(data.message || "Something went wrong.");
      } else {
        setMessage(data.message || "Password reset link sent to your email.");
        setEmail("");
      }
    } catch (err) {
      setError("Network error. Please try again.");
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
              <h4 className="mb_8">Reset your password</h4>
              <p>We will send you an email to reset your password</p>
            </div>

            <form onSubmit={handleSubmit} className="form-login">
              <fieldset>
                <input
                  type="email"
                  placeholder="Username or email address*"
                  value={email}
                  className="mb_20"
                  onChange={(e) => setEmail(e.target.value)}
                  required
                  disabled={loading}
                />
              </fieldset>

              <div className="button-submit">
                <button className="tf-btn btn-fill" type="submit" disabled={loading}>
                  <span className="text text-button">
                    {loading ? "Submitting..." : "Submit"}
                  </span>
                </button>
              </div>

              {message && <p style={{ color: "green", marginTop: 10 }}>{message}</p>}
              {error && <p style={{ color: "red", marginTop: 10 }}>{error}</p>}
            </form>
          </div>

          <div className="right">
            <h4 className="mb_8">New Customer</h4>
            <p className="text-secondary">
              Be part of our growing family of new customers! Join us today and unlock
              a world of exclusive benefits, offers, and personalized experiences.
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
