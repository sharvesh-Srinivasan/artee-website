"use client";
import React, { useState, useEffect } from "react";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import { useRoutes } from "@/hooks/useRoutes";

export default function AccountSidebar() {
  const pathname = usePathname();
  const router = useRouter(); // ✅ useRouter for client-side navigation
  const [user, setUser] = useState(null);
  const { routes, loading } = useRoutes();

  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    if (storedUser) setUser(JSON.parse(storedUser));
  }, []);

  const handleLogout = () => {
    localStorage.removeItem("user");
    localStorage.removeItem("token");
    router.push(routes.login); // ✅ navigate without refreshing
  };

  return (
    <div className="wrap-sidebar-account">
      <div className="sidebar-account">
        <div className="account-avatar">
          <div className="image">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"></g><g id="SVGRepo_tracerCarrier" ></g><g id="SVGRepo_iconCarrier"> <path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#000000" ></path> </g></svg>

          </div>
          <h6 className="mb_4">{user?.username || "Guest User"}</h6>
          <div className="body-text-1">{user?.email || "guest@example.com"}</div>
        </div>
        <ul className="my-account-nav">
          <li>
            <Link
              href={routes.myAccount}
              className={`my-account-nav-item ${
                pathname === routes.myAccount ? "active" : ""
              } `}
            >
              Account Details
            </Link>
          </li>
          <li>
            <Link
              href={routes.myAccountOrders}
              className={`my-account-nav-item ${
                pathname === routes.myAccountOrders ? "active" : ""
              } `}
            >
              Your Orders
            </Link>
          </li>
          {/* <li>
            <Link
              href={`/my-account-address`}
              className={`my-account-nav-item ${
                pathname === "/my-account-address" ? "active" : ""
              } `}
            >
              My Address
            </Link>
          </li> */}
          <li>
            
            <a onClick={handleLogout} className="my-account-nav-item">
              Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  );
}
