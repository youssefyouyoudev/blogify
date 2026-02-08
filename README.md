## Blogify 🚀

Modern Laravel 12 blogging platform with polished publishing, engagement, and admin workflows. Ships with strong defaults: CSP + security headers, input normalization, throttling, sitemap + canonical SEO, and stateless social login.

### What you get
- 📖 Reader experience: category filters, slugged posts, published_at gating, canonical/meta/OG image, sitemap.xml
- 💬 Engagement: authenticated comments and like toggles, per-post rate limiting, denormalized counts on create/delete
- 🛠️ Admin: password-gated dashboard, CRUD for posts and categories, per-page caps, engagement stats (views/likes/comments)
- 🔐 Auth: email/password with remember-me, logout, Google/Facebook via Socialite (stateless)
- 🛡️ Security: CSP + hardening headers, request normalization, admin token/password gate, active_url checks, SVG image block, auth/comment/like/admin throttles

### Users, roles, and permissions
- 👀 Visitors: browse posts, filter by category, view sitemap; cannot engage without signing in.
- ✍️ Registered users: create an account or use Google/Facebook, edit profile (name/website/bio), post comments, toggle likes; all engagement is throttled.
- 🧭 Admins: everything above, plus manage posts and categories, see dashboard stats, and access admin routes after passing the admin gate (password or token). Seeder user: admin@example.com / password with role=admin.

### Stack
- Laravel 12 (PHP 8.2), Eloquent, Pest
- Vite, Bootstrap 5 via CDN (see resources/css/app.css)
- Socialite (Google, Facebook)

### Getting started
1) Install PHP deps: `composer install`
2) Install JS deps: `npm install`
3) Copy env: `copy .env.example .env` (PowerShell) or `cp .env.example .env`
4) Generate key: `php artisan key:generate`
5) Configure database in .env, then migrate: `php artisan migrate`
6) Seed sample admin + categories + posts (optional): `php artisan db:seed`
7) Run app: `php artisan serve`
8) Assets: `npm run dev` for HMR, `npm run build` for production

### Environment keys
- Base: APP_NAME, APP_URL, APP_ENV, APP_DEBUG
- Admin: ADMIN_PASSWORD (form login), ADMIN_TOKEN (header/query token for middleware)
- SEO: APP_DESCRIPTION, APP_META_IMAGE
- Social login: GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, FACEBOOK_CLIENT_ID, FACEBOOK_CLIENT_SECRET, optional GOOGLE_REDIRECT_URI / FACEBOOK_REDIRECT_URI (defaults to {APP_URL}/auth/{provider}/callback)

### Admin access
- Form: visit /admin/login and enter ADMIN_PASSWORD (default changeme). Session flag admin_token_valid unlocks admin routes.
- Token: send X-Admin-Token: {ADMIN_TOKEN} (or ?token=) once; middleware sets the session flag.
- Seeder: admin@example.com / password with role=admin also seeds the admin session flag when logged in.

### Data model and content
- Posts belong to categories and authors; comments and likes belong to posts and users; counts denormalize on create/delete.
- Seeds: one admin author plus 30+ curated posts across categories with staggered published_at dates (see [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php)).

### Security & reliability
- Headers: CSP, frame/sniff/referrer/permissions, conditional HSTS (see [app/Http/Middleware/SecurityHeaders.php](app/Http/Middleware/SecurityHeaders.php)); update sources if you add CDNs.
- Input hygiene: trims non-sensitive input except passwords/uploads (see [app/Http/Middleware/NormalizeInput.php](app/Http/Middleware/NormalizeInput.php)).
- Admin gate: header/query token or password session check (see [app/Http/Middleware/EnsureAdminToken.php](app/Http/Middleware/EnsureAdminToken.php)).
- Rate limits: auth login/register/admin login (5/min); comments and likes (10/min per user/IP per post) in [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php).
- Validation: Form Requests block SVG post images, require active_url for external links, enforce 12+ char strong passwords on registration.

### Routes you will use
- Public: `/` (feed, ?category=slug), `/posts/{slug}`, `/sitemap.xml`
- Auth: `/login`, `/register`, `/auth/{provider}/redirect`, `/auth/{provider}/callback`, `/logout`
- Profile: `/profile`
- Engagement: `/posts/{slug}/comments`, `/posts/{slug}/like`
- Admin: `/admin/login`, `/admin`, `/admin/posts`, `/admin/categories`

### Testing
- Run suite: `php artisan test --compact`
- Add tests (Pest): `php artisan make:test --pest Feature/MyFeatureTest`

### Quality and deploy
- Format PHP: `vendor/bin/pint --dirty --format agent`
- Build assets: `npm run build`
- After env is final: `php artisan config:cache` and `php artisan route:cache`
- Ensure APP_URL matches the deployed host for Socialite callbacks and canonical URLs; serve over HTTPS for HSTS
