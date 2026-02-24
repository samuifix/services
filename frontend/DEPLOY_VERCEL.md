# Deploy Next.js Frontend to Vercel

Follow these steps to deploy the **frontend** (this folder) to Vercel.

---

## 1. Push the repo to GitHub

- Create a new repository on [GitHub](https://github.com/new).
- Push your project (root folder that contains `frontend/` and `@core/`):

```bash
cd c:\laragon\www\services
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git branch -M main
git push -u origin main
```

Make sure `.gitignore` excludes `node_modules`, `frontend/.next`, `@core/vendor`, `@core/.env`, etc.

---

## 2. Import project on Vercel

1. Go to [vercel.com](https://vercel.com) and sign in (use **Continue with GitHub**).
2. Click **Add New…** → **Project**.
3. **Import** the GitHub repository you just pushed.
4. **Important:** set **Root Directory**:
   - Click **Edit** next to “Root Directory”.
   - Choose the folder **`frontend`** (only the Next.js app).
   - Confirm so that Vercel builds from `frontend/`.

---

## 3. Environment variable (Laravel API URL)

1. In the same import screen (or later: **Project → Settings → Environment Variables**).
2. Add:

| Name | Value | Environments |
|------|--------|--------------|
| `NEXT_PUBLIC_API_URL` | `https://YOUR-LARAVEL-API-URL/api/v1` | Production, Preview (optional) |

- Replace `YOUR-LARAVEL-API-URL` with the real URL where your Laravel backend is deployed (e.g. `https://api.yourdomain.com` or a Railway/Render URL).
- Do **not** add a trailing slash; the app will call paths like `category`, `service-list/all-services`, etc. under this base.

Example:

- `https://services-api.railway.app/api/v1`
- `https://your-app.onrender.com/api/v1`

3. Save and trigger a new deployment (or deploy again after the first run).

---

## 4. Deploy

- Click **Deploy**.
- Vercel will run `npm install` and `npm run build` inside the `frontend` folder.
- When the build succeeds, you get a URL like `https://your-project.vercel.app`.

---

## 5. CORS on Laravel

Your Laravel backend must allow requests from the Vercel domain. In `@core/config/cors.php` (or Laravel’s CORS config), add your Vercel URL to `allowed_origins`, for example:

- `https://your-project.vercel.app`
- `https://*.vercel.app` (if your config supports patterns)

Then clear config cache: `php artisan config:clear`.

---

## Summary checklist

- [ ] Repo pushed to GitHub.
- [ ] Vercel project imported with **Root Directory** = **`frontend`**.
- [ ] **Environment Variable** `NEXT_PUBLIC_API_URL` = `https://.../api/v1` (your Laravel API).
- [ ] Laravel CORS allows your Vercel origin.
- [ ] Deploy and open the Vercel URL to test.
