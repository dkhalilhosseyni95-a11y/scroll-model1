import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// WordPress is the backend. In the sandbox it runs in its own container; the dev
// server proxies the WordPress routes so the storefront is same-origin (cookies,
// nonces and the Store API cart token all work without CORS exceptions).
const wp = process.env.VITE_WP_PROXY_TARGET || 'http://wordpress'

export default defineConfig({
  plugins: [react()],
  server: {
    host: '0.0.0.0',
    port: 3000,
    strictPort: true,
    proxy: {
      '/wp-json': { target: wp, changeOrigin: false },
      '/wp-content': { target: wp, changeOrigin: false },
      '/wp-includes': { target: wp, changeOrigin: false },
      '/wp-admin': { target: wp, changeOrigin: false },
      '/wp-login.php': { target: wp, changeOrigin: false },
    },
  },
  build: {
    outDir: 'dist',
    sourcemap: false,
  },
})
