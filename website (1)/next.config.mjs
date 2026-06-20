/** @type {import('next').NextConfig} */
const nextConfig = {
  images: {
    // Enable image optimization with remote patterns
    remotePatterns: [
      {
        protocol: 'https',
        hostname: 'artee.b-cdn.net',
        port: '',
        pathname: '/**',
      },
      {
        protocol: 'https',
        hostname: 'res.cloudinary.com',
        port: '',
        pathname: '/**',
      },
      {
        protocol: 'https',
        hostname: '**.cloudinary.com',
        port: '',
        pathname: '/**',
      },
      {
        protocol: 'http',
        hostname: 'localhost',
        port: '8000',
        pathname: '/**',
      },
      {
        protocol: 'http',
        hostname: '127.0.0.1',
        port: '8000',
        pathname: '/**',
      },
    ],
    // Optimize images
    deviceSizes: [640, 750, 828, 1080, 1200, 1920, 2048, 3840],
    imageSizes: [16, 32, 48, 64, 96, 128, 256, 384],
  },
  sassOptions: {
    quietDeps: true,
    silenceDeprecations: ["legacy-js-api"],
  },
  // Enable React strict mode for better debugging
  reactStrictMode: false,
  // Compression
  compress: true,
  // Power the performance
  poweredByHeader: false,
};

export default nextConfig;