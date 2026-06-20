"use client";

import React, { useEffect, useState } from "react";
import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import Products11 from "@/components/products/Products11";
import Link from "next/link";
import Loader from "@/components/common/Loader";
import { useSearchParams } from "next/navigation";

export default function ShopLeftSidebarPage() {
  const [loading, setLoading] = useState(true);
  const [categories, setCategories] = useState([]);
  const [allSubCategories, setAllSubCategories] = useState([]);
  const [categoriesLoading, setCategoriesLoading] = useState(true);
  const [settings, setSettings] = useState(null);
  const API_URL = process.env.NEXT_PUBLIC_API_URL;

  const searchParams = useSearchParams();
  const categoryParam = searchParams.get("category");

  // Fetch settings
  useEffect(() => {
    async function fetchSettings() {
      try {
        const res = await fetch(`${API_URL}/settings`, {
          cache: 'no-store'
        });
        const data = await res.json();
        setSettings(data);
      } catch (error) {
        console.error("Failed to fetch settings:", error);
      }
    }

    fetchSettings();
  }, [API_URL]);

  useEffect(() => {
    const timer = setTimeout(() => {
      setLoading(false);
    }, 500);

    return () => clearTimeout(timer);
  }, []);

  // Fetch all parent categories ONCE with caching
  useEffect(() => {
    async function fetchAllCategories() {
      setCategoriesLoading(true);
      
      try {
        // Check localStorage first
        const cachedCategories = localStorage.getItem('all_categories');
        const cacheTimestamp = localStorage.getItem('all_categories_timestamp');
        const now = Date.now();
        const cacheAge = now - parseInt(cacheTimestamp || '0');
        
        // Use cache if less than 1 hour old (3600000 ms)
        if (cachedCategories && cacheAge < 3600000) {
          console.log('✅ Using cached categories');
          const cached = JSON.parse(cachedCategories);
          setCategories(cached);
          setCategoriesLoading(false);
          return;
        }

        console.log('🔄 Fetching fresh categories');
        
        // Fetch parent categories
        const parentRes = await fetch(`${API_URL}/categories`, {
          cache: "no-store",
        });
        
        if (!parentRes.ok) throw new Error("Failed to fetch categories");
        const parentData = await parentRes.json();
        const parents = parentData.data || [];
        
        setCategories(parents);
        
        // Cache in localStorage
        localStorage.setItem('all_categories', JSON.stringify(parents));
        localStorage.setItem('all_categories_timestamp', now.toString());
        
        console.log('✅ Categories cached');

      } catch (error) {
        console.error("Error fetching categories:", error);
      } finally {
        setCategoriesLoading(false);
      }
    }

    fetchAllCategories();
  }, [API_URL]);

  // Fetch subcategories only when needed
  useEffect(() => {
    async function fetchSubCategories() {
      if (!categoryParam || !categories.length) return;

      const currentParent = categories.find((cat) => cat.slug === categoryParam);
      if (!currentParent) return;

      try {
        // Check cache first
        const cacheKey = `subcategories_${currentParent.slug}`;
        const cached = localStorage.getItem(cacheKey);
        const cacheTimestamp = localStorage.getItem(`${cacheKey}_timestamp`);
        const now = Date.now();
        const cacheAge = now - parseInt(cacheTimestamp || '0');
        
        if (cached && cacheAge < 3600000) {
          console.log(`✅ Using cached subcategories for ${currentParent.slug}`);
          setAllSubCategories(JSON.parse(cached));
          return;
        }

        console.log(`🔄 Fetching subcategories for ${currentParent.slug}`);
        
        const subRes = await fetch(`${API_URL}/sub-categories/${currentParent.slug}`, {
          cache: "no-store",
        });
        
        if (subRes.ok) {
          const subData = await subRes.json();
          if (subData.success && subData.data) {
            const subsWithParent = subData.data.map(sub => ({
              ...sub,
              parent: currentParent
            }));
            
            setAllSubCategories(subsWithParent);
            
            // Cache subcategories
            localStorage.setItem(cacheKey, JSON.stringify(subsWithParent));
            localStorage.setItem(`${cacheKey}_timestamp`, now.toString());
            
            console.log(`✅ Subcategories cached for ${currentParent.slug}`);
          }
        }
      } catch (error) {
        console.error(`Error fetching sub-categories:`, error);
      }
    }

    fetchSubCategories();
  }, [categoryParam, categories, API_URL]);

  if (loading || categoriesLoading) return <Loader />;

  const currentParentCategory = categories.find((cat) => cat.slug === categoryParam);
  const currentSubCategory = allSubCategories.find((subCat) => subCat.slug === categoryParam);
  const displayCategory = currentSubCategory || currentParentCategory;
  const parentOfSubCategory = currentSubCategory?.parent;
  const relevantSubCategories = currentSubCategory 
    ? allSubCategories.filter(sub => sub.parent?.id === parentOfSubCategory?.id)
    : allSubCategories.filter(sub => sub.parent?.id === currentParentCategory?.id);

  return (
    <>
      <Topbar3 settings={settings} />
      <Header1 />

      <div
        className="page-title"
        style={{
          backgroundImage: `url(${
            displayCategory?.cdn_url || 
            displayCategory?.image_url || 
            '/images/section/page-title.jpg'
          })`,
          backgroundSize: 'cover',
          backgroundPosition: 'center',
          backgroundRepeat: 'no-repeat',
        }}
      >
        <div className="container-full">
          <div className="row">
            <div className="col-12">
              <h3 
                className="heading text-center" 
                style={{ 
                  color: displayCategory ? "white" : "inherit",
                  textShadow: displayCategory ? "2px 2px 4px rgba(0,0,0,0.7)" : "none"
                }}
              >
                {displayCategory ? displayCategory.name : "Shop"}
              </h3>
              <ul className="breadcrumbs d-flex align-items-center justify-content-center">
                <li>
                  <Link 
                    style={{ 
                      color: displayCategory ? "white" : "inherit",
                      textShadow: displayCategory ? "1px 1px 2px rgba(0,0,0,0.7)" : "none"
                    }} 
                    className="link" 
                    href={`/`}
                  >
                    Homepage
                  </Link>
                </li>
                <li>
                  <i className="icon-arrRight" style={{ color: displayCategory ? "white" : "inherit" }} />
                </li>
                
                {currentSubCategory && parentOfSubCategory && (
                  <>
                    <li>
                      <Link 
                        style={{ 
                          color: "white",
                          textShadow: "1px 1px 2px rgba(0,0,0,0.7)"
                        }} 
                        className="link" 
                        href={`/shop?category=${parentOfSubCategory.slug}`}
                      >
                        {parentOfSubCategory.name}
                      </Link>
                    </li>
                    <li>
                      <i className="icon-arrRight" style={{ color: "white" }} />
                    </li>
                  </>
                )}
                
                <li 
                  style={{ 
                    color: displayCategory ? "white" : "inherit",
                    textShadow: displayCategory ? "1px 1px 2px rgba(0,0,0,0.7)" : "none"
                  }}
                >
                  {displayCategory ? displayCategory.name : "Shop"}
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <Products11 
        category={displayCategory ? displayCategory.slug : ""} 
        categoryData={displayCategory}
        parentCategory={parentOfSubCategory}
        isSubCategory={!!currentSubCategory}
        subCategories={relevantSubCategories}
        allCategories={categories}
      />
      <Footer1 border={false} settings={settings} />
    </>
  );
}