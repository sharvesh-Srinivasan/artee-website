// hooks/useRoutes.js
import { useEffect, useState } from 'react';

// Default fallback routes
const DEFAULT_ROUTES = {
  shop: '/shop',
  productDetails: '/product-details',
  shoppingCart: '/cart',
  checkout: '/checkout',
  termOfUse: '/term-of-use',
  login: '/login',
  register: '/register',
  forgetPassword: '/forgot-password',
  resetPassword: '/reset-password',
  wishlist: '/wish-list',
  shopCollection: '/shop-collection',
  blog: '/blog-list',
  blogDetail: '/blog-detail',
  contact: '/contact-us',
  myAccount: '/my-account',
  about: '/about-us',
  orderTracking: '/order-tracking',
  customerFeedback: '/customer-feedback',
  myAccountOrders: '/my-account-orders',
  myAccountOrdersDetails: '/my-account-orders-details',
  shopSubCategoryCollection: '/shop-category-collection',
};

let routesCache = null;

export function useRoutes() {
  const [routes, setRoutes] = useState(routesCache || DEFAULT_ROUTES);
  const [loading, setLoading] = useState(!routesCache);

  useEffect(() => {
    if (routesCache) {
      return;
    }

    async function fetchRoutes() {
      try {
        const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/routes`);
        const data = await response.json();
        
        if (data.success) {
          const routesMap = {};
          data.data.forEach(route => {
            routesMap[route.name] = route.public_url;
          });
          
          // Merge with defaults to ensure no undefined values
          routesCache = { ...DEFAULT_ROUTES, ...routesMap };
          setRoutes(routesCache);
        }
      } catch (error) {
        console.error('Failed to fetch routes:', error);
        // Keep default routes on error
        setRoutes(DEFAULT_ROUTES);
      } finally {
        setLoading(false);
      }
    }

    fetchRoutes();
  }, []);

  return { routes, loading };
}

// Named exports for common routes
export const ROUTES = {
  HOME: '/',
  BLOG: '/blogs',
  SHOP: '/shop',
  PRODUCTS: '/products',
  CATEGORIES: '/categories',
  ABOUT: '/about-us',
  CONTACT: '/contact',
};