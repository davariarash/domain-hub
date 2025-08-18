# Domain Hub for Parked Domains (PHP)

A lightweight, cPanel‑friendly PHP project to **sell/showcase many domains** from one hosting account.  
It lets you keep your main site on `maindomain.com` **untouched**, while all **parked domains** (e.g., `parkeddomain1.com`) run the **same hub app** located at `/domains`.  
The hub shows a **grid of all domains**; each parked domain shows its **own landing page** (price + contact).

---

## ✨ What this solves

- Shared hosting often **forces parked domains to share the main root** (e.g., `public_html`), not a subdomain’s root.
- You want your **main site** to stay as‑is on `maindomain.com` **without .htaccess edits**, and have all parked domains use the **hub**.
- Visitors to a parked domain (e.g., `parkeddomain1.com`) should:
  - land on that domain’s **own page** (description, price, contact), and
  - when they click **“Back to all domains”**, see the **hub grid on the same domain** at `/domains/` (URL stays `parkeddomain1.com`).

---

## 🧠 How it works (routing logic)

- A tiny **root router** in `public_html/index.php` checks `$_SERVER['HTTP_HOST']`:
  - If the host matches a **parked domain**, it **includes** `public_html/domains/index.php` and **exits**.
  - Otherwise, it loads your **main site**.
- Inside `public_html/domains/index.php`:
  - If the request path is **`/`** and the host **matches** a domain in `config.json` → show that **domain’s page**.
  - If the request path is **`/domains/`** (on _any_ host) **or** the host doesn’t match a listed domain → show the **hub grid**.
- Result:
  - `https://parkeddomain1.com/` → individual page for `parkeddomain1.com`
  - `https://parkeddomain1.com/domains/` → hub grid (URL stays on the parked domain)
  - `https://maindomain.com/domains/` → hub grid on main domain

---

## 📂 Project structure

```
public_html/
├─ index.php                # Root router (Related to the main_site)
└─ domains/
   ├─ index.php             # Hub controller (grid + domain page logic)
   └─ config.json           # Your domains data
```

> You do **not** need to edit `.htaccess` for this setup.

---

## ⚙️ Configuration – `domains/config.json`

Example structure (extend as needed):

```json
{
  "domains": [
    {
      "name": "parkeddomain1.com",
      "description": "A premium lifestyle domain for women-focused products.",
      "price": "$499",
      "contact": "info@yourdomain.com"
    },
    {
      "name": "parkeddomain2.com",
      "description": "Professional personal brand domain.",
      "price": "$399",
      "contact": "info@yourdomain.com"
    },
    {
      "name": "maindomain.com",
      "description": "Main website domain (hub accessible at /domains).",
      "price": "",
      "contact": "info@maindomain.com",
      "hub": true
    }
  ]
}
```

- Add/modify entries in the `"domains"` array.
- Fields supported by the starter UI: `name`, `description`, `price`, `contact` (all optional except `name`).
- The `"hub": true` flag is optional—useful for documentation; routing doesn’t rely on it.

---

## 🔌 Root router (required)

Place this at the **very top** of `public_html/index.php` so parked domains never boot main site (e.g. WordPress) first.

```php
<?php
// public_html/index.php  (generic router)

$host = $_SERVER['HTTP_HOST'];

$parkedDomains = [
    'parkeddomain1.com',
    'parkeddomain2.com'
];

if (in_array($host, $parkedDomains, true)) {
    include __DIR__ . '/domains/index.php';
    exit;
}

// Load your main site/app here instead of WP:
include __DIR__ . '/main_site/index.php';
```

> Add/remove parked domains in `$parkedDomains` as you acquire or sell them.

---

## 🧩 Hub controller – `public_html/domains/index.php`

This file renders either the **domain page** or the **hub grid**, and makes “Back to all domains” work on the **same host** (`/domains/`).  

---

## 🚀 Deployment (cPanel / shared hosting)

1. Point the **nameservers** of each parked domain to your hosting provider.
2. In cPanel, add each as a **Parked / Alias** domain so they resolve to `public_html`.
3. Upload/Edit the **root router** which is in `public_html/index.php`.
4. Create `public_html/domains/`, upload **`index.php`** and **`config.json`** there.
5. Visit:
   - `https://maindomain.com/domains/` → hub grid
   - `https://parkeddomain1.com/` → individual domain page
   - `https://parkeddomain1.com/domains/` → hub grid (same host)

_No `.htaccess` changes are required._

---

## 🧪 Troubleshooting

- **I click “Back to all domains” and it doesn’t change.**  
  Ensure the link is `href="/domains/"`. The router detects `/domains` to force the hub view on the same host.

- **It shows the Main site on parked domains.**  
  Confirm the **root router** snippet is at the **very top** of `public_html/index.php` and that the parked domain is listed in `$parkedDomains`.

- **Blank page or 500 error.**  
  Check PHP error log and validate `config.json` (use a JSON validator).

- **SSL issues on parked domains.**  
  Install/renew certificates for all parked domains (AutoSSL / Let’s Encrypt).

- **Changes not visible.**  
  Clear any server or CMS (e.g. WordPress) caches; force refresh (Ctrl/Cmd+Shift+R).

---

## 🛠 Customization ideas

- Add search/filter on the hub grid.
- Add currency formatter or localization.
- Add CTA buttons (Telegram/WhatsApp) next to “Contact Seller”.
- Track views/inquiries with a simple log or a Google Analytics event.

---

## 📄 License

MIT License — free to use and modify.

---

## 🙌 Credits

Built with ❤️ to make multi‑domain management painless on shared hosting.
