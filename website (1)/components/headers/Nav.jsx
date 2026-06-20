"use client";
import { useState, useRef, useEffect } from "react";
import Link from "next/link";

export default function Nav({ navigationItems: initialItems = [] }) {
  const [navigationItems, setNavigationItems] = useState(initialItems);
  const [hoveredParent, setHoveredParent] = useState(null);
  const parentHoverTimeoutRef = useRef(null);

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
          console.log("Navigation data updated!");
          setNavigationItems(navData);
          localStorage.setItem("navigationItems", newCache);
        }
      } catch (err) {
        console.error("Error fetching navigation:", err);
      }
    }

    fetchNavigation();
    const interval = setInterval(fetchNavigation, 5 * 60 * 1000);
    
    return () => clearInterval(interval);
  }, []);

  const getLinkUrl = (item) => {
    // Custom links - use exact URL as provided
    if (item.type === "custom") {
      const url = item.url || "#";
      // Add https:// if URL doesn't have protocol
      if (url !== "#" && !url.startsWith('http://') && !url.startsWith('https://') && !url.startsWith('/')) {
        return `https://${url}`;
      }
      return url;
    }
    
    // Category links: /shop?category=slug
    if (item.type === "category" && item.url) {
      // Extract slug from URL like "/category/baskets"
      const slug = item.url.split('/').pop();
      return `/shop?category=${slug}`;
    }
    
    // Product links: /info/slug
    if (item.type === "product" && item.url) {
      // Extract slug from URL like "/products/product-name"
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

  const handleParentMouseEnter = (itemId) => {
    if (parentHoverTimeoutRef.current) {
      clearTimeout(parentHoverTimeoutRef.current);
    }
    
    parentHoverTimeoutRef.current = setTimeout(() => {
      setHoveredParent(itemId);
    }, 150);
  };

  const handleParentMouseLeave = () => {
    if (parentHoverTimeoutRef.current) {
      clearTimeout(parentHoverTimeoutRef.current);
    }
    
    parentHoverTimeoutRef.current = setTimeout(() => {
      setHoveredParent(null);
    }, 200);
  };

  const handleDropdownEnter = () => {
    if (parentHoverTimeoutRef.current) {
      clearTimeout(parentHoverTimeoutRef.current);
    }
  };

  const renderNavItem = (item) => {
    const linkUrl = getLinkUrl(item);
    const children = item.children || [];
    const isExternal = isCustomLink(item);
    const isParentHovered = hoveredParent === item.id;

    return (
      <li
        key={item.id}
        className={`menu-item ${hasChildren(item) ? 'menu-item-has-children' : ''}`}
        onMouseEnter={() => handleParentMouseEnter(item.id)}
        onMouseLeave={handleParentMouseLeave}
      >
        {isExternal ? (
          <a href={linkUrl} target="_blank" rel="noopener noreferrer" className="item-link">
            {item.title}
            {hasChildren(item) && <i className="icon icon-arrow-down"></i>}
          </a>
        ) : (
          <Link href={linkUrl} className="item-link">
            {item.title}
            {hasChildren(item) && <i className="icon icon-arrow-down"></i>}
          </Link>
        )}

        {hasChildren(item) && isParentHovered && (
          <div 
            className="sub-menu mega-menu"
            onMouseEnter={handleDropdownEnter}
            onMouseLeave={handleParentMouseLeave}
          >
            <div className="container">
              <div className="row">
                {/* Children Columns - LEFT SIDE */}
                {children.map((child) => {
                  const childLinkUrl = getLinkUrl(child);
                  const isChildExternal = isCustomLink(child);
                  const subChildren = child.children || [];
                  const hasSubChildren = subChildren.length > 0;

                  return (
                    <div key={child.id} className="col-lg-2">
                      <div className="mega-menu-item">
                        <div className="menu-heading">
                          {isChildExternal ? (
                            <a href={childLinkUrl} target="_blank" rel="noopener noreferrer">
                              {child.title}
                            </a>
                          ) : (
                            <Link href={childLinkUrl}>
                              {child.title}
                            </Link>
                          )}
                        </div>

                        {hasSubChildren && (
                          <ul className="menu-list">
                            {subChildren.map((subChild) => {
                              const subChildLinkUrl = getLinkUrl(subChild);
                              const isSubChildExternal = isCustomLink(subChild);

                              return (
                                <li key={subChild.id} className="menu-item-li">
                                  {isSubChildExternal ? (
                                    <a 
                                      href={subChildLinkUrl} 
                                      className="menu-link-text"
                                      target="_blank" 
                                      rel="noopener noreferrer"
                                    >
                                      {subChild.title}
                                    </a>
                                  ) : (
                                    <Link href={subChildLinkUrl} className="menu-link-text">
                                      {subChild.title}
                                    </Link>
                                  )}
                                </li>
                              );
                            })}
                          </ul>
                        )}
                      </div>
                    </div>
                  );
                })}

                {/* Parent Image Column - RIGHT SIDE */}
                {item.image_url && (
                  <div className="col-lg-4 ms-auto">
                    <div className="menu-image-preview">
                      <img
                        src={item.image_url}
                        alt={item.title}
                        className="img-fluid rounded"
                      />
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        )}
      </li>
    );
  };

  const sortedItems = [...navigationItems].sort((a, b) => {
    return (a.order || 0) - (b.order || 0);
  });

  return (
    <>
      {sortedItems.map((item) => renderNavItem(item))}
      
      <style jsx>{`
        /* Parent Menu Item */
        .menu-item {
          position: relative;
          list-style: none;
          display: inline-block;
        }

        .item-link {
          display: block;
          padding: 12px 18px;
          color: #000;
          text-decoration: none;
          font-size: 14px;
          font-weight: 500;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          transition: color 0.3s ease;
        }

        .item-link:hover {
          color: #d63031;
        }

        .item-link .icon-arrow-down {
          margin-left: 4px;
          font-size: 10px;
        }

        /* Mega Menu */
        .mega-menu {
          position: absolute;
          top: 100%;
          left: 0;
          right: 0;
          background: #fff;
          box-shadow: 0 10px 40px rgba(0,0,0,0.1);
          padding: 40px 0;
          z-index: 9999;
          opacity: 0;
          visibility: hidden;
          transform: translateY(10px);
          transition: all 0.3s ease;
        }

        .menu-item:hover .mega-menu {
          opacity: 1;
          visibility: visible;
          transform: translateY(0);
        }

        /* Mega Menu Item (Child Column) */
        .mega-menu-item {
          padding: 0 15px;
        }

        .menu-heading {
          margin-bottom: 20px;
          padding-bottom: 12px;
          border-bottom: 1px solid #e8e8e8;
        }

        .menu-heading a {
          color: #000;
          font-size: 14px;
          font-weight: 700;
          text-transform: uppercase;
          text-decoration: none;
          letter-spacing: 0.5px;
          transition: color 0.3s ease;
        }

        .menu-heading a:hover {
          color: #d63031;
        }

        /* Menu List (Sub-children) */
        .menu-list {
          list-style: none;
          padding: 0;
          margin: 0;
        }

        .menu-item-li {
          margin-bottom: 10px;
        }

        .menu-link-text {
          color: #666;
          font-size: 13px;
          text-decoration: none;
          transition: all 0.3s ease;
          display: inline-block;
          position: relative;
          padding-left: 0;
        }

        .menu-link-text:hover {
          color: #d63031;
          padding-left: 10px;
        }

        .menu-link-text::before {
          content: '';
          position: absolute;
          left: 0;
          top: 50%;
          transform: translateY(-50%);
          width: 0;
          height: 1px;
          background: #d63031;
          transition: width 0.3s ease;
        }

        .menu-link-text:hover::before {
          width: 6px;
        }

        /* Image Preview */
        .menu-image-preview {
          padding: 0 15px;
        }

        .menu-image-preview img {
          width: 100%;
          height: auto;
          max-height: 350px;
          object-fit: cover;
          border-radius: 8px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        /* Responsive */
        @media (max-width: 992px) {
          .mega-menu {
            position: fixed;
            left: 0;
            right: 0;
            max-height: 80vh;
            overflow-y: auto;
          }

          .col-lg-2 {
            width: 50%;
            margin-bottom: 20px;
          }

          .col-lg-4 {
            width: 100%;
          }

          .menu-image-preview {
            margin-top: 20px;
          }
        }

        @media (max-width: 768px) {
          .item-link {
            font-size: 13px;
            padding: 10px 15px;
          }

          .col-lg-2 {
            width: 100%;
          }

          .mega-menu {
            padding: 20px 0;
          }

          .menu-heading {
            margin-bottom: 15px;
            padding-bottom: 8px;
          }

          .menu-heading a {
            font-size: 13px;
          }

          .menu-item-li {
            margin-bottom: 8px;
          }

          .menu-link-text {
            font-size: 12px;
          }

          .menu-image-preview img {
            max-height: 250px;
          }
        }
      `}</style>
    </>
  );
}