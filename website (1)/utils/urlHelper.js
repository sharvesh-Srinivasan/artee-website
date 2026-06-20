// Cache object - performance ke liye
const urlCache = new Map();

// API se sabhi URLs fetch karo aur cache karo
export async function fetchAndCacheUrls() {
  if (urlCache.size > 0) {
    return urlCache; // Already cached
  }

  try {
    const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/urls`);
    const data = await response.json();
    
    // Har URL ko type ke basis par cache karo
    if (data.urls && Array.isArray(data.urls)) {
      data.urls.forEach(item => {
        urlCache.set(item.type, item.url);
      });
    }
    
    return urlCache;
  } catch (error) {
    console.error('Error fetching URLs:', error);
    return urlCache;
  }
}

// Type ke basis par URL get karo
export function getUrl(type, fallbackUrl = '#') {
  const url = urlCache.get(type);
  return url || fallbackUrl;
}

// Check karo ke URL available hai ya nahi
export function hasUrl(type) {
  return urlCache.has(type);
}

// Sabhi cached URLs get karo
export function getAllCachedUrls() {
  return Object.fromEntries(urlCache);
}