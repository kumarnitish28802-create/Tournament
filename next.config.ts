import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  // The site is database-driven (admin edits must go live instantly),
  // so we use classic dynamic rendering instead of the new
  // cacheComponents prerender model.
  cacheComponents: false,
  turbopack: {
    rules: {
      "*.css": {
        loaders: ["@tailwindcss/turbopack"],
        as: "*.css",
      },
    },
  },
};

export default nextConfig;
