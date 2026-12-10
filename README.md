# DCC Express Logistics — Website

Bilingual (Arabic / English) one-page website for **DCC Express Logistics** — customs clearance, transportation and logistics across Saudi Arabia and the Gulf.

موقع شركة **دي سي سي للخدمات اللوجستية** — عربي / إنجليزي.

## Stack
Static HTML5 + CSS3 + vanilla JavaScript + inline SVG. No build step, no dependencies.

## Structure
```
index.html          main page (all content + contact details)
assets/css/style.css
assets/js/main.js
assets/img/         logo, favicon, social share image, email logo
sitemap.xml · robots.txt · .nojekyll
```

## Publish on GitHub Pages — النشر على GitHub Pages
1. Create a new repository (e.g. `dcc-website`) and upload **all files in this folder** (including `.nojekyll`).
2. Repository **Settings → Pages → Source: Deploy from a branch → `main` / `(root)` → Save**.
3. The site goes live at `https://<username>.github.io/dcc-website/` within a minute or two.

### Custom domain — ربط الدومين www.dcc-logistic.com
1. Settings → Pages → **Custom domain** → `www.dcc-logistic.com` → Save, then tick **Enforce HTTPS**.
2. At the domain registrar (DNS):
   - `CNAME` record: `www` → `<username>.github.io`
   - `A` records for the root `dcc-logistic.com`: `185.199.108.153`, `185.199.109.153`, `185.199.110.153`, `185.199.111.153`

## Editing contact details — تعديل البيانات
Open `index.html` and search for the old value (phone, email, address, map link) and replace every occurrence.
The block `window.DCC = {...}` near the end of the file holds the values the scripts use (WhatsApp number, map link, address).
