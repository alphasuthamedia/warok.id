import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

// https://vite.dev/config/
export default defineConfig({
  plugins: [tailwindcss()],

  devtools: {
    // Remove this `apply` property to enable devtools for build as well
    apply: "serve",
  },
});
