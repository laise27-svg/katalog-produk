# Product Catalog Integration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build and integrate a product catalog application with a centralized API client, React frontend (`src/App.jsx`), and Laravel backend (`GET /products` + CORS).

**Architecture:** Central API client fetches from backend API using `VITE_API_URL`. React frontend renders product grid with loading and error states + retry button. Laravel backend exposes `GET /products` endpoint returning JSON array and enables CORS middleware.

**Tech Stack:** React (Vite), Laravel 13, Tailwind CSS, Native Fetch.

**Spec:** User prompt requirements.

## Global Constraints
- Central API client at `src/lib/api.js` (or `frontend/src/lib/api.js`).
- Frontend component at `src/App.jsx` using only built-in React hooks (`useState`, `useEffect`), no external state/fetching libs.
- All requests to `/products` must call `api('/products')`.
- Backend CORS configuration allowing origin from `process.env.CORS_ORIGIN` (fallback `http://localhost:5173`), methods `GET, POST, PUT, DELETE, OPTIONS`, headers `Content-Type, Authorization`.
- Endpoint `GET /products` returns JSON array of products or `{ message: "..." }` on error.

## Review Focus
1. Network failure / error handling in `api()` and frontend catch block with retry button.
2. Base URL trailing slash handling in `api.js` to avoid double slashes.
3. Authorization header conditional inclusion (only if token truthy).
4. 204 No Content response handling.
5. Rupiah currency formatting for prices.

---

### Task 1: Backend CORS and API Endpoint Configuration

**Files:**
- Modify: `katalog-produk/config/cors.php` (or middleware configuration)
- Modify: `katalog-produk/routes/web.php` or `katalog-produk/routes/api.php`
- Modify: `katalog-produk/app/Http/Controllers/ProductController.php` (or ProdukController.php)

**Interfaces:**
- Produces: `GET /products` returning JSON array of products or error JSON.

- [ ] **Step 1: Update CORS configuration in `katalog-produk/config/cors.php`**

Ensure `paths` includes `api/*` and `products`, `allowed_origins` uses `env('CORS_ORIGIN', 'http://localhost:5173')`, and allowed methods/headers are configured.

- [ ] **Step 2: Add API endpoint `GET /products` in `katalog-produk/routes/web.php` or `api.php`**

Return products as JSON or JSON error response with message property.

- [ ] **Step 3: Commit backend changes**

```bash
git add katalog-produk/config/cors.php katalog-produk/routes/web.php katalog-produk/app/Http/Controllers/
git commit -m "feat: add CORS configuration and JSON /products endpoint"
```

---

### Task 2: Central API Client (`src/lib/api.js`)

**Files:**
- Create: `katalog-produk/src/lib/api.js`

**Interfaces:**
- Consumes: `import.meta.env.VITE_API_URL`
- Produces: `api(path, { method = 'GET', body, token } = {})`

- [ ] **Step 1: Implement `api()` function in `katalog-produk/src/lib/api.js`**

Handle base URL joining, default headers (`Content-Type`, `Accept`), optional `Authorization: Bearer ${token}`, body JSON stringification, 204 No Content status returning `null`, error handling parsing backend `message` or `error` or fallback status text, and JSON response parsing.

- [ ] **Step 2: Commit API client**

```bash
git add katalog-produk/src/lib/api.js
git commit -m "feat: implement centralized API client"
```

---

### Task 3: Frontend Product Catalog (`src/App.jsx`)

**Files:**
- Create: `katalog-produk/src/App.jsx`

**Interfaces:**
- Consumes: `api` from `./lib/api.js`
- Produces: React component rendering products grid with loading, error state, and retry button.

- [ ] **Step 1: Implement `App.jsx` using `useState`, `useEffect`, calling `api('/products')`**

Manage `products`, `loading`, `error` states. Render loading indicator, error message with "Coba Lagi" retry button, and responsive grid card displaying product name, price in Rupiah formatting, category, stock, description, and image/placeholder.

- [ ] **Step 2: Configure Environment Variables (`.env` and `.env.example`)**

Set `VITE_API_URL` and `CORS_ORIGIN`.

- [ ] **Step 3: Commit frontend and env files**

```bash
git add katalog-produk/src/App.jsx katalog-produk/.env katalog-produk/.env.example
git commit -m "feat: implement React product catalog App and environment configuration"
```
