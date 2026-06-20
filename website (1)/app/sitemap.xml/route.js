// app/sitemap.xml/route.js

export async function GET() {
  try {
    // Fetch routes from Laravel API
    const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/routes/sitemap`, {
      next: { revalidate: 3600 }, // Revalidate every hour
    });
    
    const data = await response.json();
    
    if (!data.success) {
      throw new Error('Failed to fetch sitemap data');
    }

    const baseUrl = process.env.NEXT_PUBLIC_SITE_URL || 'https://arteefabrics.xyz';
    
    // Generate XML
    const xml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${data.data.map(route => `  <url>
    <loc>${baseUrl}${route.url}</loc>
    <lastmod>${route.lastmod}</lastmod>
    <changefreq>${route.changefreq}</changefreq>
    <priority>${route.priority}</priority>
  </url>`).join('\n')}
</urlset>`;

    return new Response(xml, {
      headers: {
        'Content-Type': 'application/xml',
        'Cache-Control': 'public, max-age=3600, s-maxage=3600',
      },
    });
  } catch (error) {
    console.error('Sitemap generation error:', error);
    
    // Return empty sitemap on error
    return new Response(`<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
</urlset>`, {
      headers: {
        'Content-Type': 'application/xml',
      },
    });
  }
}