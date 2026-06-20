// app/page.jsx

import Features from "@/components/common/Features";
import MarqueeSection2 from "@/components/common/MarqueeSection2";
import Products6 from "@/components/common/Products6";
import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import Collections from "@/components/homes/furniture/Collections";
import Collections2 from "@/components/homes/furniture/Collections2";
import Hero from "@/components/homes/furniture/Hero";
import Lookbook from "@/components/homes/furniture/Lookbook";
import Products from "@/components/homes/furniture/Products";
import ShopGram from "@/components/homes/furniture/ShopGram";
import Testimonials from "@/components/homes/furniture/Testimonials";

export const metadata = {
  title: "artéé fabrics & home Home Fabrics",
  description: "Premium collection of fabrics for home use.",
  robots: "index, follow",
  icons: {
    icon: "/images/favicon.jpg",
  },
  openGraph: {
    title: "artéé fabrics & home",
    description: "Explore the best fabric collection for your home!",
    url: "https://yourdomain.com", 
    siteName: "artéé fabrics & home",
    images: [
      {
        url: "/images/og-image.jpg",
        width: 1200,
        height: 630,
        alt: "artéé fabrics & home",
      },
    ],
    type: "website",
  },
};

export default async function HomeFurniturePage() {
  // Parallel API calls for better performance
  const [settingsRes, slidesRes, categoriesRes, reviewsRes, footerRes] = await Promise.allSettled([
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/settings`, {
      next: { revalidate: 300 } // Cache for 5 minutes
    }),
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/hero-slides`, {
      next: { revalidate: 300 }
    }),
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/categories`, {
      next: { revalidate: 300 }
    }),
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/reviews`, {
      next: { revalidate: 300 }
    }),
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/footer`, {
      next: { revalidate: 300 }
    }),
  ]);

  // Parse responses
  let settings = null;
  let heroSlides = null;
  let categories = [];
  let reviews = [];
  let footerData = null;

  try {
    if (settingsRes.status === 'fulfilled' && settingsRes.value.ok) {
      settings = await settingsRes.value.json();
    }
  } catch (error) {
    console.error("Failed to parse settings:", error);
  }

  try {
    if (slidesRes.status === 'fulfilled' && slidesRes.value.ok) {
      heroSlides = await slidesRes.value.json();
    }
  } catch (error) {
    console.error("Failed to parse hero slides:", error);
  }

  try {
    if (categoriesRes.status === 'fulfilled' && categoriesRes.value.ok) {
      const json = await categoriesRes.value.json();
      categories = Array.isArray(json.data) ? json.data : [];
    }
  } catch (error) {
    console.error("Failed to parse categories:", error);
  }

  try {
    if (reviewsRes.status === 'fulfilled' && reviewsRes.value.ok) {
      const json = await reviewsRes.value.json();
      reviews = Array.isArray(json.data) ? json.data : [];
    }
  } catch (error) {
    console.error("Failed to parse reviews:", error);
  }

  try {
    if (footerRes.status === 'fulfilled' && footerRes.value.ok) {
      footerData = await footerRes.value.json();
    }
  } catch (error) {
    console.error("Failed to parse footer:", error);
  }

  return (
    <>
      <Topbar3 settings={settings} />
      <Header1 fullWidth />
      <Hero slides={heroSlides} />
      <Collections categories={categories} />
      <Products />
      <Products6 />
      <Testimonials reviews={reviews} />
      <Features parentClass="flat-spacing line-top-container" />
      <ShopGram />
      <Footer1 border={false} settings={settings} footerData={footerData} />
    </>
  );
}