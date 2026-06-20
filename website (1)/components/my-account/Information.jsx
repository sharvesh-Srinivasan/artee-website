"use client";
import React, { useState, useEffect } from "react";

export default function Information() {
  const [user, setUser] = useState(null);
  const [formData, setFormData] = useState({
    username: "",
    lastName: "",
    phone: "",
    email: "",
    current_password: "",
    new_password: "",
    new_password_confirmation: "",
  });
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState("");

  // Fetch user profile on component mount
  useEffect(() => {
    const fetchUserProfile = async () => {
      const token = localStorage.getItem("token");
      if (!token) return;

      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/user-profile`, {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        });
        const data = await res.json();
        setUser(data);
        setFormData({
          ...formData,
          username: data.username || "",
          lastName: data.lastName || "",
          phone: data.phone || "",
          email: data.email || "",
        });
      } catch (error) {
        console.error("Failed to fetch user profile:", error);
      }
    };

    fetchUserProfile();
  }, []);

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setMessage("");

    try {
      const token = localStorage.getItem("token");
      const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/update-profile`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify(formData),
      });

      const data = await response.json();

      if (!response.ok) {
        setMessage(data.message || "Something went wrong");
      } else {
        // Update localStorage with new user data
        localStorage.setItem("user", JSON.stringify(data.user));
        setUser(data.user);
        setMessage(data.message);
      }
    } catch (error) {
      console.error(error);
      setMessage("An error occurred while updating your profile.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="my-account-content">
      <div className="account-details">
        <form className="form-account-details form-has-password" onSubmit={handleSubmit}>
          <div className="account-info">
            <h5 className="title">Information</h5>
            <div className="cols mb_20">
              <fieldset>
                <input
                  type="text"
                  placeholder="Username*"
                  name="username"
                  value={formData.username}
                  onChange={handleChange}
                  required
                />
              </fieldset>
              <fieldset>
                <input
                  type="text"
                  placeholder="Last Name*"
                  name="lastName"
                  value={formData.lastName}
                  onChange={handleChange}
                />
              </fieldset>
              <fieldset>
                <input
                  type="email"
                  placeholder="Email*"
                  name="email"
                  value={formData.email}
                  onChange={handleChange}
                  required
                />
              </fieldset>
            </div>
            <div className="cols mb_20">
              <fieldset>
                <input
                  type="text"
                  placeholder="Phone*"
                  name="phone"
                  value={formData.phone}
                  onChange={handleChange}
                  required
                />
              </fieldset>
            </div>
          </div>

          <div className="account-password">
            <h5 className="title">Change Password</h5>
            <fieldset>
              <input
                type="password"
                placeholder="Current Password"
                className="mb_20"
                name="current_password"
                value={formData.current_password}
                onChange={handleChange}
              />
            </fieldset>
            <fieldset>
              <input
                type="password"
                placeholder="New Password"
                className="mb_20"
                name="new_password"
                value={formData.new_password}
                onChange={handleChange}
              />
            </fieldset>
            <fieldset>
              <input
                type="password"
                placeholder="Confirm New Password"
                className="mb_20"
                name="new_password_confirmation"
                value={formData.new_password_confirmation}
                onChange={handleChange}
              />
            </fieldset>
          </div>

          {message && <p className="text-success">{message}</p>}

          <div className="button-submit">
            <button className="tf-btn btn-fill" type="submit" disabled={loading}>
              <span className="text text-button">
                  {loading ? "Updating..." : "Update Account"}
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
