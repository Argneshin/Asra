/** @type {import('next').NextConfig} */
const nextConfig = {
  // Static export: the marketing/mini web surface is served from any static host.
  output: 'export',
  trailingSlash: true,
  reactStrictMode: true,
  transpilePackages: ['@asra/core'],
  images: { unoptimized: true },
};

export default nextConfig;
