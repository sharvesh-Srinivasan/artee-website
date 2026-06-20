import Footer1 from "@/components/footers/Footer1";
import Header1 from "@/components/headers/Header1";
import Topbar3 from "@/components/headers/Topbar3";
import Breadcumb from "@/components/productDetails/Breadcumb";
import Descriptions1 from "@/components/productDetails/descriptions/Descriptions1";
import Details1 from "@/components/productDetails/details/Details1";
import RelatedProducts from "@/components/productDetails/RelatedProducts";

export default async function ProductDetailPage({ params }) {
  // Unwrap params
  const { categorySlug, productSlug } = await params;

  // Parallel API calls for better performance
  const [settingsRes, productRes] = await Promise.allSettled([
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/settings`, {
      next: { revalidate: 300 } // Cache for 5 minutes
    }),
    fetch(`${process.env.NEXT_PUBLIC_API_URL}/products/slug/${productSlug}`, {
      next: { revalidate: 60 } // Cache for 1 minute
    }),
  ]);

  // Parse settings
  let settings = null;
  try {
    if (settingsRes.status === 'fulfilled' && settingsRes.value.ok) {
      settings = await settingsRes.value.json();
    }
  } catch (error) {
    console.error("Failed to fetch settings:", error);
  }

  // Parse product
  let product = null;
  let error = null;

  try {
    if (productRes.status === 'fulfilled') {
      if (!productRes.value.ok) {
        throw new Error("Product Not Found");
      }
      const data = await productRes.value.json();
      
      if (data.data?.category?.slug !== categorySlug) {
        console.warn("Category slug mismatch!");
      }
      
      product = data.data;
    } else {
      throw new Error("Product Not Found");
    }
  } catch (err) {
    error = err.message;
  }

  // Error handling
  if (error) {
    return (
      <>
        <Topbar3 settings={settings} />
        <Header1 />
        <div className="container py-5">
          <div className="text-center">
            <h2 className="text-danger">Error</h2>
            <p>{error}</p>
          </div>
        </div>
        <Footer1 border={false} settings={settings} />
      </>
    );
  }

  if (!product) {
    return (
      <>
        <Topbar3 settings={settings} />
        <Header1 />
        <div className="container py-5">
          <div className="text-center">
            <h2>Product Not Found</h2>
            <p>The product you're looking for doesn't exist.</p>
          </div>
        </div>
        <Footer1 border={false} settings={settings} />
      </>
    );
  }

  return (
    <>
      <Topbar3 settings={settings} />
      <Header1 />
      <Breadcumb product={product} />
      <Details1 product={product} />
      <Descriptions1 product={product} />
      <RelatedProducts productId={product.id} categoryId={product.category?.id} />
      <Footer1 border={false} settings={settings} />
    </>
  );
}