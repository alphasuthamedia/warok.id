// @ts-check
import { defineConfig } from "astro/config";

import tailwindcss from "@tailwindcss/vite";

// https://astro.build/config
export default defineConfig({
  compressHTML: false,
  site: "https://warok.id",

  vite: {
    plugins: [tailwindcss()],
  },
});
