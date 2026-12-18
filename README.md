# Teaching Platform — Laravel 12 backend

The server-side build of the teaching platform: courses, lessons, materials,
student accounts, monthly and lifetime subscriptions, payments and coupons,
plus an admin panel to run all of it.

The front-end is the approved static build (`teaching-platform-frontend-v2`),
converted into Blade layouts and views. The CSS and the two JavaScript files are
the originals, untouched, so the design carries over exactly.

Arabic copy, RTL, no build step on the front-end (no npm, no Vite, no Tailwind
build). The pages ship their own CSS from `public/assets/css/styles.css`.

---

## A note on the Laravel version

The build was specified as Laravel 11. Laravel 11 left security support in
March 2026 and Composer now refuses to install it because of open security
advisories, which is the wrong base for a site that takes payments. This
project therefore runs on **Laravel 12**: the application skeleton is the same
(`bootstrap/app.php`, `config/`, `routes/`, Blade, MySQL), nothing in the code
is 12-specific, and it would still run on 11 if you pinned it deliberately.
`composer.lock` is committed, so the exact versions are fixed.

## Stack

| Piece | Choice |
| --- | --- |
| Framework | Laravel 12 (PHP 8.2+), same skeleton as Laravel 11 |
| Views | Blade + the existing CSS |
| Database | MySQL / MariaDB (SQLite works for local tests) |
| Auth | Laravel session auth (email + password) |
| Payments | Paymob (implemented), Fawry (documented stub), manual transfer (admin) |

---

## What is inside

```
app/
  Http/Controllers/          public pages, checkout, dashboard, auth
  Http/Controllers/Admin/    CRUD for courses, lessons, materials, plans, coupons,
                             payments (manual activation), leads
  Http/Middleware/           EnsureUserIsAdmin
  Models/                    User, Course, Lesson, Material, Plan, Subscription,
                             Payment, Coupon, Lead
  Services/Payments/         PaymentGateway interface, PaymobGateway, FawryGateway
  Services/Subscriptions/    SubscriptionActivator (the only place access is granted)
config/brand.php             name, logo glyph, WhatsApp, email, socials
database/migrations/         users, sessions, cache, jobs, courses, lessons,
                             materials, plans, coupons, subscriptions, payments, leads
database/seeders/            admin user, the real catalogue, a welcome coupon
resources/views/             Blade layouts, public pages, dashboard, admin panel
public/assets/               the approved CSS, main.js, hero.js, favicon
routes/web.php               every route in the app
tests/                       feature tests for the catalogue, gating and admin access
```

### Routes

| Page | Route |
| --- | --- |
| Home | `/` |
| Courses (filter `?track=`) | `/courses` |
| Course detail | `/courses/{slug}` |
| Lesson | `/courses/{slug}/lessons/{lessonSlug}` |
| Materials (filter `?track=` `?type=`) | `/materials` |
| Free class (GET form, POST store) | `/free-class` |
| About / Contact | `/about`, `/contact` |
| Login / Register / Logout | `/login`, `/register`, `POST /logout` |
| Student dashboard | `/dashboard` |
| Checkout (GET summary, POST start payment) | `/checkout/{plan}` |
| Gateway callback / browser return | `POST /payments/callback`, `GET /payments/return` |
| Admin panel | `/admin` |

---

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000.

Seeded admin login (change it immediately):

```
email:    admin@example.com     (or SEED_ADMIN_EMAIL)
password: password              (or SEED_ADMIN_PASSWORD)
```

Set `SEED_ADMIN_EMAIL` and `SEED_ADMIN_PASSWORD` in `.env` **before** the first
`migrate --seed` to avoid the default password entirely.

### Tests

```bash
php artisan test
```

The feature tests use SQLite in memory (see `phpunit.xml`), so they do not touch
your MySQL database.

---

## Deploy on a normal shared host

Shared hosts usually give you a public folder you can point at. The app itself
lives one level above it.

1. Upload the project **outside** `public_html` (for example
   `/home/USER/teaching-platform`).
2. Upload or copy the contents of `public/` into `public_html/`.
3. Edit `public_html/index.php` so the two `require` lines point at the folder
   above it:

   ```php
   require __DIR__.'/../teaching-platform/vendor/autoload.php';
   $app = require_once __DIR__.'/../teaching-platform/bootstrap/app.php';
   ```

4. Create the database in the control panel, then set `.env`:

   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```

5. Run, from the project folder over SSH (or a terminal in the panel):

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. Make sure `storage/` and `bootstrap/cache/` are writable (`755` folders,
   files `644`). PHP needs `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`,
   `tokenizer`, `xml`, `ctype`, `json`, `bcmath`.

If the host has no SSH, upload a `.env` you prepared locally, import the SQL
exported from your machine (`php artisan migrate --seed` locally, then export),
and skip the artisan commands that need a shell.

### Video

`lessons.video_url` takes an embed URL (YouTube, Vimeo, Bunny Stream). For paid
video use short-lived signed URLs from the video host, not a public MP4 path.
The lesson page renders whatever is in that column inside a 16:9 iframe, and
shows a "video not uploaded yet" card while it is empty.

---

## Payments

No gateway credentials are in this repository. `config/services.php` reads them
from `.env`, and checkout refuses to pretend: if the gateway is not configured,
the student gets a clear message instead of a fake success page.

- **Paymob** (`app/Services/Payments/PaymobGateway.php`): the full flow is
  implemented — auth token, order, payment key, iframe redirect, and HMAC-SHA512
  callback verification. Fill `PAYMOB_API_KEY`, `PAYMOB_INTEGRATION_ID`,
  `PAYMOB_IFRAME_ID`, `PAYMOB_HMAC_SECRET`, set `PAYMENT_GATEWAY=paymob`, then
  point the Paymob dashboard's callback URL at `https://your-domain.com/payments/callback`
  and the redirection URL at `https://your-domain.com/payments/return`.
- **Fawry** (`app/Services/Payments/FawryGateway.php`): an integration point, not
  a finished integration. The signed charge request depends on the product on
  your merchant account, so it throws a clear message until it is written.
- **Manual** (works today): a student pays by InstaPay or mobile wallet, and you
  confirm the pending payment from **Admin → Payments → تأكيد الدفع**. That is
  the same code path the gateway callback uses.

Access is only ever granted by `SubscriptionActivator`: a paid `payments` row
turns into an active `subscriptions` row. A browser landing on
`/payments/return` never grants anything by itself.

### Coupons

Percent or fixed-amount, with a usage cap and an expiry date. A code can be
entered on the checkout page (`?coupon=CODE` also works). `WELCOME10` is seeded
as an example: 10% off, 100 uses.

### Subscriptions

Each course has plans (`plans` table). The catalogue seeds both shapes for every
priced course:

- **شهري** — 30 days from activation, then it expires and the student renews.
- **دفعة واحدة** — lifetime access, `ends_at` stays empty.

Prices are stored in piastres (`price_cents`) to avoid floating point money.

---

## What is still a stub

Honest list, so nothing here is mistaken for finished:

1. **No payment credentials.** Paymob is coded but untested against a live
   merchant account; Fawry is a stub. Nothing has been charged.
2. **Prices are placeholders** taken from the approved front-end (500 / 350 /
   400 EGP per month). The lifetime prices were invented for the seed data.
   Change both from **Admin → Courses → الباقات**.
3. **The curriculum is partly placeholder.** Lessons 1-1 and 1-2 are the real
   book titles; lessons 1-3 to 1-14 are bracketed placeholders until the book is
   written into the admin panel.
4. **Video hosting is not set up.** No files, no signed URLs, no bandwidth plan.
5. **Email is `log` driver.** No password reset mailer, no booking confirmation
   email. WhatsApp templates are not wired either.
6. **Auth is email + password.** The front-end spec suggested phone/WhatsApp OTP,
   which fits this audience better; that is a later change.
7. **No file uploads yet.** Materials take a path or an external URL; the admin
   form does not upload a PDF/PPTX to the server.
8. **Not executed here.** The build environment had no PHP, so `composer
   install`, `php artisan migrate` and `php artisan test` were never run. The
   code is written to Laravel 12 conventions, but treat the first local run as
   the real check.

---

## Next steps, in order

1. `composer install && php artisan migrate --seed`, open `/admin`, change the
   admin password.
2. Fix anything the first run complains about, then `php artisan test`.
3. Put the real prices and the real lesson titles in from the admin panel.
4. Start the Paymob merchant paperwork (it takes time), then fill the four
   `PAYMOB_*` values and test one real payment end to end.
5. Decide video hosting (Bunny Stream is the cheap fit for Egypt) and paste the
   embed URLs into the lessons.

---

## بالعربي — تشغيل المشروع

المشروع ده باك إند Laravel 12 للموقع: كورسات، حصص، مواد، حسابات طلبة، اشتراك
شهري ودفعة واحدة، دفع، كوبونات، ولوحة تحكم تدير منها كل حاجة. الفرونت هو نفس
التصميم اللي اتوافق عليه، اتحوّل Blade من غير ما يتغير.

**التشغيل على جهازك:**

```bash
composer install
cp .env.example .env
php artisan key:generate
```

بعد كده افتح `.env` واكتب بيانات الداتابيز (`DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`)، وبعدين:

```bash
php artisan migrate --seed
php artisan serve
```

افتح `http://127.0.0.1:8000`.

**دخول لوحة التحكم:** `/admin` — الإيميل `admin@example.com` والباسورد
`password`. **غيّر الباسورد أول حاجة**، أو حط `SEED_ADMIN_EMAIL` و
`SEED_ADMIN_PASSWORD` في `.env` قبل أول `migrate --seed`.

**الرفع على استضافة مشتركة:** الملفات بتتحط بره `public_html`، ومحتوى فولدر
`public` هو اللي بيتحط جوه `public_html`، وتعدّل مسارين في `index.php` (مكتوبين
فوق في قسم Deploy). بعدها تشغّل `php artisan migrate --seed` من الترمنال.

**الدفع:** مفيش أي مفاتيح دفع في المشروع. Paymob جاهز كود بس محتاج بيانات
التاجر في `.env`، وفوري لسه مكان تكامل مش مكتوب. لحد ما ده يخلص، الطالب يحوّل
إنستاباي أو محفظة وإنت تأكد الدفعة من **لوحة التحكم ← المدفوعات ← تأكيد الدفع**،
والاشتراك بيفتح على طول.

**الأسعار وأسماء الحصص** اللي في البيانات التجريبية placeholders — عدّلها من
لوحة التحكم.

**اللي لسه ناقص:** رفع الفيديوهات (استضافة وباندويث)، رفع ملفات PDF من لوحة
التحكم، وإيميل استرجاع الباسورد. كل ده مكتوب بالتفصيل في قسم "What is still a
stub" فوق.
