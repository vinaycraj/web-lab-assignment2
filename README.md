# Assignment 2 — Online Application / Registration Form

Separate deploy-ready site for Web Lab Assignment 2 only.

- `index.html` — Registration form (site entry page; `form.html` is the same form)
- `process.php` — PHP handler: server-side validation, `htmlspecialchars` escaping, formatted display
- `css/style.css`, `js/script.js`, `js/jquery-3.7.1.min.js`

## Static hosting (Netlify / GitHub Pages / Vercel)
PHP does not run on a static host, so the form keeps `data-static="true"` and
JavaScript/jQuery validates and displays the submitted details in a formatted table.

## PHP hosting (XAMPP / InfinityFree / 000webhost / AwardSpace)
Upload this folder/zip as its own site, then remove `data-static="true"` from the
`<form>` tag in `index.html` (and `form.html`) so the form posts to `process.php`.
