import Footer1 from '@/components/footers/Footer1';
import Header1 from '@/components/headers/Header1';
import Topbar3 from '@/components/headers/Topbar3';
import { notFound } from 'next/navigation';

async function getPageData(slug) {
  // ✅ Simple string variable - no axios needed
  const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';
  
  try {
    const fullUrl = `${API_URL}/page/${slug}`;
    console.log(`Fetching: ${fullUrl}`); // Debug log
    
    const res = await fetch(fullUrl, {
      cache: 'no-store',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    });

    console.log('Response status:', res.status); // Debug log

    if (!res.ok) {
      console.error('API Error:', res.status, res.statusText);
      return null;
    }
    
    const data = await res.json();
    console.log('API Response:', data); // Debug log
    
    if (data.success && data.data) {
      return data.data;
    }
    
    return null;
  } catch (error) {
    console.error('Fetch Error:', error);
    return null;
  }
}

export async function generateMetadata({ params }) {
  const { slug } = await params;
  const page = await getPageData(slug);
  
  return {
    title: page?.title || 'Page Not Found',
    description: page?.title || '',
  };
}

export default async function DynamicPage({ params }) {
  const { slug } = await params;
  console.log('Slug:', slug); // Debug log
  
  const page = await getPageData(slug);

  if (!page) {
    console.log('Page not found, showing 404'); // Debug log
    notFound();
  }

  const pageContent = page.content;

  return (
    <>
      {/* Topbar */}
      <Topbar3 />
      
      {/* Header */}
      <Header1 fullWidth />

      {/* Font Awesome */}
      <link 
        rel="stylesheet" 
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      />

      {/* Page CSS */}
      <style dangerouslySetInnerHTML={{ __html: pageContent?.css || '' }} />

      {/* Page HTML Content */}
      <div dangerouslySetInnerHTML={{ __html: pageContent?.html || '<p>No content</p>' }} />

      {/* Footer */}
      <Footer1 border={false} />
    </>
  );
}