"use client";
import React, { useState } from "react";
import { useSearchParams, useRouter } from "next/navigation";
import Link from "next/link";

export default function ResetPassword() {
  const searchParams = useSearchParams();
  const router = useRouter();

  const token = searchParams.get("token");
  const email = searchParams.get("email");

  const [password, setPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState(null);
  const [error, setError] = useState(null);

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (password !== confirmPassword) {
      setError("Passwords do not match!");
      return;
    }

    setLoading(true);
    setMessage(null);
    setError(null);

    try {
      const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/reset-password`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          email,
          token,
          password,
          password_confirmation: confirmPassword,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        setError(data.message || "Something went wrong.");
      } else {
        setMessage(data.message || "Password has been reset successfully.");
        setPassword("");
        setConfirmPassword("");
        // Redirect to login after 2 seconds
        setTimeout(() => router.push("/login"), 2000);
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
        <div className="">
          <div className="left">
            <div className="heading">
              <h4 className="mb_8">Reset your password</h4>
              <p>Enter your new password below</p>
            </div>

            <form onSubmit={handleSubmit} className="form-login">
              <fieldset>
                <input
                  type="password"
                  placeholder="New Password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                  disabled={loading}
                  className="mb_20"
                />
              </fieldset>
              <fieldset>
                <input
                  type="password"
                  placeholder="Confirm New Password"
                  value={confirmPassword}
                  onChange={(e) => setConfirmPassword(e.target.value)}
                  required
                  disabled={loading}
                  className="mb_20"
                />
              </fieldset>

              <div className="button-submit">
                <button className="tf-btn btn-fill" type="submit" disabled={loading}>
                  <span className="text text-button">
                    {loading ? "Submitting..." : "Reset Password"}
                  </span>
                </button>
              </div>

              {message && <p style={{ color: "green", marginTop: 10 }}>{message}</p>}
              {error && <p style={{ color: "red", marginTop: 10 }}>{error}</p>}
            </form>
          </div>

        </div>
      </div>
    </section>
  );
}
