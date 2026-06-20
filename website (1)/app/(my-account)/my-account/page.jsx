"use client";
import React, { useEffect, useState } from "react";
import Topbar3 from "@/components/headers/Topbar3";
import Header1 from "@/components/headers/Header1";
import Footer1 from "@/components/footers/Footer1";
import AccountSidebar from "@/components/my-account/AccountSidebar";
import Information from "@/components/my-account/Information";
import Link from "next/link";
import Loader from "@/components/common/Loader"; // Import your loader component

export default function MyAccountPage() {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true); // Loading state added

  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    if (storedUser) {
      setUser(JSON.parse(storedUser));
    }
    setLoading(false); // Loading finished after reading localStorage
  }, []);

  // Show loader while loading
  if (loading) {
    return <Loader />;
  }

  // Show message if user not logged in
  if (!user) {
    return (
      <>
        <Topbar3 />
        <Header1 />
        <div className="container py-20 text-center">
          <h2>You are not logged in.</h2>
          <p>
            Please{" "}
            <Link href="/login">
              <a className="text-blue-600 underline">log in</a>
            </Link>{" "}
            to access your account.
          </p>
        </div>
        <Footer1 />
      </>
    );
  }

  // Main account page content
  return (
    <>
      <Topbar3 />
      <Header1 />

      <div
        className="page-title"
        style={{ backgroundImage: "url(/images/section/page-title.jpg)" }}
      >
        <div className="container-full">
          <div className="row">
            <div className="col-12">
              <h3 className="heading text-center">My Account</h3>
              <ul className="breadcrumbs d-flex align-items-center justify-content-center">
                <li>
                  <Link className="link" href={`/`}>
                    Homepage
                  </Link>
                </li>
                <li>
                  <i className="icon-arrRight" />
                </li>
                <li>
                  <a className="link" href="#">
                    Pages
                  </a>
                </li>
                <li>
                  <i className="icon-arrRight" />
                </li>
                <li>My Account</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <section className="flat-spacing">
        <div className="container">
          <div className="my-account-wrap">
            <AccountSidebar />
            <Information />
          </div>
        </div>
      </section>

      <Footer1 />
    </>
  );
}
