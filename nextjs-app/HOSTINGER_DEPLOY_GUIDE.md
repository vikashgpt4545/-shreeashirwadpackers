# Hostinger Deployment Guide — Next.js App (Shree Ashirwad Packers and Movers)

## 1. Architecture Summary
- **Framework:** Next.js 16 (App Router, TypeScript, Tailwind CSS)
- **Trailing Slashes:** Permanently removed (`trailingSlash: false`). Old trailing-slash URLs like `/residential-shifting/` automatically **301 redirect** to `/residential-shifting`.
- **Content Storage:** **Zero database required** for all 2,256 pages (`src/content/pages/*.json`, Hybrid SSG + 24h ISR).
- **Lead Storage (`/api/leads`):**
  - Works out of the box with **zero database** (saves to `data/leads_backup.json`).
  - If you add your Hostinger MySQL credentials as environment variables, `/api/leads` **automatically creates the `leads` table and inserts every lead into MySQL** as well.

## 2. Deploy on Hostinger (Node.js Web App / VPS)
1. Upload/push the `nextjs-app` folder to your Hostinger Node.js repository or server.
2. Set Node.js version to **20.x or 22.x / 24.x**.
3. Set Build Command: `npm run build`
4. Set Start Command: `npm run start`
5. *(Optional — for MySQL lead storage)* Add these environment variables in Hostinger hPanel:
   - `MYSQL_HOST=localhost`
   - `MYSQL_PORT=3306`
   - `MYSQL_USER=<your_hostinger_mysql_user>`
   - `MYSQL_PASSWORD=<your_hostinger_mysql_password>`
   - `MYSQL_DATABASE=<your_hostinger_mysql_db>`
6. Point `www.shreeashirwadpackers.com`, `shreeashirwadpackers.com`, `shreeashirwadpackersandmovers.com`, and `shreeashirwadpackers.in` to the app — `src/proxy.ts` automatically handles all canonical 301 redirects!

## 3. Post-Launch Quick Checks
- Visit `https://www.shreeashirwadpackers.com/sitemap.xml` (1,300 clean indexable URLs, 0 noindex URLs, 0 trailing slashes)
- Visit `https://www.shreeashirwadpackers.com/robots.txt` and `/llms.txt`
- Verify `https://www.shreeashirwadpackers.com/residential-shifting/` returns **301** -> `/residential-shifting`
- Resubmit `/sitemap.xml` in Google Search Console & Bing Webmaster Tools.
