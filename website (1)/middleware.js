// middleware.js

import { NextResponse } from 'next/server';

let routesCache = null;
let lastFetch = 0;
const CACHE_TTL = 30 * 1000;

async function getRoutes() {
  const now = Date.now();
  
  if (routesCache && (now - lastFetch) < CACHE_TTL) {
    return routesCache;
  }
  
  try {
    const response = await fetch(
      `${process.env.NEXT_PUBLIC_API_URL}/routes?t=${Date.now()}`,
      {
        headers: { 
          'Accept': 'application/json',
          'Cache-Control': 'no-cache'
        },
      }
    );
    
    const data = await response.json();
    
    if (data.success) {
      routesCache = new Map();
      data.data.forEach(route => {
        if (route.public_url !== '/') {
          routesCache.set(route.public_url, route.component_path);
        }
      });
      lastFetch = now;
      
      console.log('Routes loaded:', Object.fromEntries(routesCache));
    }
    
    return routesCache;
  } catch (error) {
    console.error('Failed to fetch routes:', error);
    return routesCache || new Map();
  }
}

export async function middleware(request) {
  const { pathname } = request.nextUrl;
  
  // Skip home page
  if (pathname === '/') {
    return NextResponse.next();
  }
  
  const routes = await getRoutes();
  
  // Check if route exists in our map
  if (routes.has(pathname)) {
    const componentPath = routes.get(pathname);
    console.log(`✅ Rewriting: ${pathname} → /${componentPath}`);
    
    const url = request.nextUrl.clone();
    
    // Try different possible paths
    const possiblePaths = [
      `/${componentPath}`,
      `/(products)/${componentPath}`,
      `/(shops)/${componentPath}`,
    ];
    
    // Use first path (simple approach)
    url.pathname = `/${componentPath}`;
    
    return NextResponse.rewrite(url);
  }
  
  // Dynamic routes
  for (const [publicUrl, componentPath] of routes.entries()) {
    if (pathname.startsWith(publicUrl + '/')) {
      const url = request.nextUrl.clone();
      const slug = pathname.replace(publicUrl, '');
      url.pathname = `/${componentPath}${slug}`;
      console.log(`✅ Dynamic rewrite: ${pathname} → ${url.pathname}`);
      return NextResponse.rewrite(url);
    }
  }
  
  console.log(`⚠️ No route found for: ${pathname}`);
  return NextResponse.next();
}

export const config = {
  matcher: [
    '/((?!_next/static|_next/image|favicon.ico|.*\\.(?:svg|png|jpg|jpeg|gif|webp)$|api).*)',
  ],
};