"use client";
import React, { useEffect, useState } from "react";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";

export default function MobileMenu() {
  const [user, setUser] = useState(null);
  const [navigationItems, setNavigationItems] = useState([]);
  const pathname = usePathname();
  const router = useRouter();

  // Load user data
  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    if (storedUser) {
      setUser(JSON.parse(storedUser));
    }
  }, []);

  // Load navigation items from localStorage with background refresh
  useEffect(() => {
    const cached = localStorage.getItem("navigationItems");
    if (cached) {
      try {
        const parsed = JSON.parse(cached);
        setNavigationItems(parsed);
      } catch (err) {
        console.error("Error parsing cached navigation:", err);
      }
    }

    async function fetchNavigation() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/navigation`);
        
        if (!res.ok) {
          throw new Error(`API Error: ${res.status}`);
        }

        const json = await res.json();
        const navData = json?.data || [];

        const oldCache = localStorage.getItem("navigationItems");
        const newCache = JSON.stringify(navData);
        
        if (oldCache !== newCache) {
          setNavigationItems(navData);
          localStorage.setItem("navigationItems", newCache);
        }
      } catch (err) {
        console.error("Error fetching navigation:", err);
      }
    }

    fetchNavigation();
  }, []);

  const getLinkUrl = (item) => {
    if (item.type === "custom") {
      const url = item.url || "#";
      if (url !== "#" && !url.startsWith('http://') && !url.startsWith('https://') && !url.startsWith('/')) {
        return `https://${url}`;
      }
      return url;
    }
    
    if (item.type === "category" && item.url) {
      const slug = item.url.split('/').pop();
      return `/shop?category=${slug}`;
    }
    
    if (item.type === "product" && item.url) {
      const slug = item.url.split('/').pop();
      return `/info/${slug}`;
    }
    
    return "#";
  };

  const isCustomLink = (item) => {
    return item.type === "custom";
  };

  const hasChildren = (item) => {
    return item.has_children && item.children && item.children.length > 0;
  };

  const sortedItems = [...navigationItems].sort((a, b) => (a.order || 0) - (b.order || 0));

  const handleLogout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    setUser(null);
    router.push("/login");
    
    const offcanvas = document.getElementById("mobileMenu");
    const bsOffcanvas = window.bootstrap?.Offcanvas?.getInstance(offcanvas);
    bsOffcanvas?.hide();
  };

  // Render sub-children (Level 2)
  const renderSubChildren = (subChildren) => {
    if (!subChildren || subChildren.length === 0) return null;

    return (
      <ul className="sub-nav-menu sub-menu-level-2">
        {subChildren.map((subChild) => {
          const subChildLinkUrl = getLinkUrl(subChild);
          const isSubChildExternal = isCustomLink(subChild);

          return (
            <li key={subChild.id}>
              {isSubChildExternal ? (
                <a
                  href={subChildLinkUrl}
                  className="sub-nav-link"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  {subChild.title}
                </a>
              ) : (
                <Link
                  href={subChildLinkUrl}
                  className={`sub-nav-link ${
                    pathname === subChildLinkUrl ? "active" : ""
                  }`}
                  data-bs-dismiss="offcanvas"
                >
                  {subChild.title}
                </Link>
              )}
            </li>
          );
        })}
      </ul>
    );
  };

  return (
    <div className="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
      <span
        className="icon-close icon-close-popup"
        data-bs-dismiss="offcanvas"
        aria-label="Close"
      />
      <div className="mb-canvas-content">
        <div className="mb-body">
          <div className="mb-content-top">
            <ul className="nav-ul-mb" id="wrapper-menu-navigation">
              {/* Dynamic Navigation Items */}
              {sortedItems.map((item) => {
                const linkUrl = getLinkUrl(item);
                const isExternal = isCustomLink(item);
                const children = item.children || [];

                return (
                  <li key={item.id} className="nav-mb-item">
                    {hasChildren(item) ? (
                      // Item with children - collapsible
                      <>
                        <a
                          href={`#dropdown-menu-${item.id}`}
                          className="mb-menu-link collapsed"
                          data-bs-toggle="collapse"
                          aria-expanded="false"
                          aria-controls={`dropdown-menu-${item.id}`}
                        >
                          <span>{item.title}</span>
                          <span className="btn-open-sub"></span>
                        </a>
                        <div id={`dropdown-menu-${item.id}`} className="collapse">
                          <ul className="sub-nav-menu">
                            {children.map((child) => {
                              const childLinkUrl = getLinkUrl(child);
                              const isChildExternal = isCustomLink(child);
                              const subChildren = child.children || [];
                              const hasSubChildren = subChildren.length > 0;

                              return (
                                <li key={child.id}>
                                  {hasSubChildren ? (
                                    // Child with sub-children - nested collapsible
                                    <>
                                      <a
                                        href={`#sub-dropdown-${child.id}`}
                                        className="sub-nav-link collapsed"
                                        data-bs-toggle="collapse"
                                        aria-expanded="false"
                                        aria-controls={`sub-dropdown-${child.id}`}
                                      >
                                        <span>{child.title}</span>
                                        <span className="btn-open-sub"></span>
                                      </a>
                                      <div id={`sub-dropdown-${child.id}`} className="collapse">
                                        {renderSubChildren(subChildren)}
                                      </div>
                                    </>
                                  ) : (
                                    // Child without sub-children - simple link
                                    <>
                                      {isChildExternal ? (
                                        <a
                                          href={childLinkUrl}
                                          className="sub-nav-link"
                                          target="_blank"
                                          rel="noopener noreferrer"
                                        >
                                          {child.title}
                                        </a>
                                      ) : (
                                        <Link
                                          href={childLinkUrl}
                                          className={`sub-nav-link ${
                                            pathname === childLinkUrl ? "active" : ""
                                          }`}
                                          data-bs-dismiss="offcanvas"
                                        >
                                          {child.title}
                                        </Link>
                                      )}
                                    </>
                                  )}
                                </li>
                              );
                            })}
                          </ul>
                        </div>
                      </>
                    ) : (
                      // Single item without children
                      <>
                        {isExternal ? (
                          <a
                            href={linkUrl}
                            className="mb-menu-link"
                            target="_blank"
                            rel="noopener noreferrer"
                          >
                            <span>{item.title}</span>
                          </a>
                        ) : (
                          <Link
                            href={linkUrl}
                            className={`mb-menu-link ${
                              pathname === linkUrl ? "active" : ""
                            }`}
                            data-bs-dismiss="offcanvas"
                          >
                            <span>{item.title}</span>
                          </Link>
                        )}
                      </>
                    )}
                  </li>
                );
              })}
            </ul>
          </div>

          {/* Bottom Icons */}
          <div className="mb-other-content">
            <div className="group-icon">
              <Link 
                href="/wish-list" 
                className="site-nav-icon"
                data-bs-dismiss="offcanvas"
              >
                <svg
                  className="icon"
                  width={18}
                  height={18}
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M20.8401 4.60987C20.3294 4.09888 19.7229 3.69352 19.0555 3.41696C18.388 3.14039 17.6726 2.99805 16.9501 2.99805C16.2276 2.99805 15.5122 3.14039 14.8448 3.41696C14.1773 3.69352 13.5709 4.09888 13.0601 4.60987L12.0001 5.66987L10.9401 4.60987C9.90843 3.57818 8.50915 2.99858 7.05012 2.99858C5.59109 2.99858 4.19181 3.57818 3.16012 4.60987C2.12843 5.64156 1.54883 7.04084 1.54883 8.49987C1.54883 9.95891 2.12843 11.3582 3.16012 12.3899L4.22012 13.4499L12.0001 21.2299L19.7801 13.4499L20.8401 12.3899C21.3511 11.8791 21.7565 11.2727 22.033 10.6052C22.3096 9.93777 22.4519 9.22236 22.4519 8.49987C22.4519 7.77738 22.3096 7.06198 22.033 6.39452C21.7565 5.72706 21.3511 5.12063 20.8401 4.60987V4.60987Z"
                    stroke="#181818"
                    strokeWidth={2}
                    strokeLinecap="round"
                    strokeLinejoin="round"
                  />
                </svg>
                Wishlist
              </Link>

              {user ? (
                <>
                  <Link 
                    href="/my-account" 
                    className="site-nav-icon"
                    data-bs-dismiss="offcanvas"
                  >
                    <svg
                      className="icon"
                      width={18}
                      height={18}
                      viewBox="0 0 24 24"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                        stroke="#181818"
                        strokeWidth={2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                      <path
                        d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                        stroke="#181818"
                        strokeWidth={2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                    </svg>
                    My Account
                  </Link>
                  <button 
                    onClick={handleLogout}
                    className="site-nav-icon"
                    style={{
                      background: 'none',
                      border: 'none',
                      cursor: 'pointer',
                      display: 'flex',
                      alignItems: 'center',
                      gap: '8px',
                      padding: '8px',
                      color: '#181818'
                    }}
                  >
                    <svg
                      className="icon"
                      width={18}
                      height={18}
                      viewBox="0 0 24 24"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M9 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9"
                        stroke="#181818"
                        strokeWidth={2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                      <path
                        d="M16 17L21 12L16 7"
                        stroke="#181818"
                        strokeWidth={2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                      <path
                        d="M21 12H9"
                        stroke="#181818"
                        strokeWidth={2}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      />
                    </svg>
                    Logout
                  </button>
                </>
              ) : (
                <Link 
                  href="/login" 
                  className="site-nav-icon"
                  data-bs-dismiss="offcanvas"
                >
                  <svg
                    className="icon"
                    width={18}
                    height={18}
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                      stroke="#181818"
                      strokeWidth={2}
                      strokeLinecap="round"
                      strokeLinejoin="round"
                    />
                    <path
                      d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                      stroke="#181818"
                      strokeWidth={2}
                      strokeLinecap="round"
                      strokeLinejoin="round"
                    />
                  </svg>
                  Login
                </Link>
              )}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}