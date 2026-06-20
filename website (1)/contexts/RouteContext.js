"use client";

import { createContext, useContext, useEffect, useState } from 'react';

const RouteContext = createContext({
  routes: {},
  loading: true,
});

export function RouteProvider({ children }) {
  const [routes, setRoutes] = useState({
    home: '/',
    shop: '/shop',
    blog: '/blogs',
    products: '/products',
    categories: '/categories',
    about: '/about-us',
    contact: '/contact',
  });
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    async function fetchRoutes() {
      try {
        const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/routes`);
        const data = await response.json();
        
        if (data.success) {
          const routesMap = {};
          data.data.forEach(route => {
            routesMap[route.name] = route.public_url;
          });
          
          setRoutes(routesMap);
        }
      } catch (error) {
        console.error('Failed to fetch routes:', error);
      } finally {
        setLoading(false);
      }
    }

    fetchRoutes();
  }, []);

  return (
    <RouteContext.Provider value={{ routes, loading }}>
      {children}
    </RouteContext.Provider>
  );
}

// Custom hook to use routes
export function useRoutes() {
  const context = useContext(RouteContext);
  if (!context) {
    throw new Error('useRoutes must be used within RouteProvider');
  }
  return context;
}