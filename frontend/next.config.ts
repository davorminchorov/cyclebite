import type { NextConfig } from 'next'

const nextConfig: NextConfig = {
  // API proxy to Laravel backend (same domain, no CORS)
  async rewrites() {
    return [
      {
        source: '/api/:path*',
        destination: `${process.env.LARAVEL_API_URL}/api/:path*`,
      },
      // Broadcasting auth for Laravel Echo
      {
        source: '/broadcasting/auth',
        destination: `${process.env.LARAVEL_API_URL}/broadcasting/auth`,
      },
    ]
  },

  // Image optimization for S3
  images: {
    remotePatterns: [
      {
        protocol: 'https',
        hostname: process.env.S3_BUCKET_HOST || '**.s3.amazonaws.com',
      },
    ],
  },

  // Strict mode for development
  reactStrictMode: true,

  // TypeScript strict checks
  typescript: {
    ignoreBuildErrors: false,
  },
}

export default nextConfig
