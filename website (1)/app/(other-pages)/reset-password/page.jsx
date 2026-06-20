import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import Topbar6 from "@/components/headers/Topbar6";
import ResetPass from "@/components/otherPages/ResetPass";
import Link from "next/link";
import React from "react";

export const metadata = {
  title:
    "Reset Password || Modave - Multipurpose React Nextjs eCommerce Template",
  description: "Modave - Multipurpose React Nextjs eCommerce Template",
};

export default function ForgotPasswordPage() {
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
              <h3 className="heading text-center">Reset your password</h3>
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
                <li>Reset your password</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <ResetPass />
      <Footer1 />
    </>
  );
}
