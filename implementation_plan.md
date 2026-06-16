# GemTopUp — Game Top-Up Platform (Like SenuStore)

A full-stack, production-ready game top-up/recharge platform built with **Laravel 11**, **MySQL**, **PayHere** payment gateway, and multi-language support (English 🇬🇧 / Sinhala 🇱🇰 / Tamil 🇱🇰).

---

## Platform Overview

The platform allows customers to top up game currencies (Free Fire Diamonds, MLBB Diamonds, etc.) instantly. Every transaction generates a two-tier commission — one portion goes to the **developer** (fixed platform fee) and another to the **site owner** (configurable cut). The system supports full Admin management and a reseller/agent system.

---

## User Review Required

> [!IMPORTANT]
> **Commission Split** — Please confirm how you want commissions divided:
> - Example: Every top-up → Total margin = 10% → Developer gets 2%, Site Owner gets 8%
> - Or: Fixed LKR amounts per tier (e.g., Developer = LKR 5 fixed per order, Owner gets remainder)

> [!IMPORTANT]
> **Game APIs** — Do you have existing game top-up API providers (e.g., Digiflazz, OffGamers, Codashop reseller API)? Or should I build a manual fulfillment system first (admin manually delivers)?

> [!WARNING]
> **PayHere Account** — You need a registered PayHere merchant account (payhere.lk). Have you already registered? If not, I'll include sandbox/test mode setup.

---

## Open Questions

> [!NOTE]
> 1. **Domain & hosting**: Will this be deployed on shared hosting (cPanel) or VPS/cloud?
> 2. **Logo & brand name**: What is your brand name for the site?
> 3. **Games to include**: Which games do you want at launch? (Free Fire, MLBB, Pubg, Roblox, etc.)
> 4. **Reseller system**: Do you need a reseller/agent login with their own dashboard and commission rates?
> 5. **Currency**: LKR only, or also USDT/USD wallet?

---

## Proposed Changes

### Phase 1 — Laravel Project Setup & Core Structure

#### [NEW] Laravel 11 Application Scaffold
- `composer create-project laravel/laravel gemtopup`
- Install packages: Breeze (auth), Spatie Permissions, Laravel Lang, PayHere, Intervention Image

#### [NEW] Database & Migrations
```
users                  — id, name, email, phone, role, balance_lkr, balance_usdt, locale, avatar
games                  — id, name, slug, image, is_active, sort_order
game_products          — id, game_id, name, sku, amount_label, price_lkr, cost_lkr, is_active
orders                 — id, user_id, product_id, game_uid, game_server, amount, status, payment_ref, commission_developer, commission_owner, fulfilled_at
payments               — id, order_id, gateway, gateway_ref, amount, currency, status, payload, created_at
commissions            — id, order_id, type (developer|owner), amount, status (pending|paid), paid_at
wallets_ledger         — id, user_id, type (credit|debit), amount, description, reference_id, balance_after
settings               — key, value (site config: dev_commission_pct, owner_commission_pct, site_name, etc.)
announcements          — id, title_en, title_si, title_ta, body_en, body_si, body_ta, is_active
reviews                — id, user_id, rating, comment, is_approved
leaderboard_cache      — refreshed every 24h from orders table
```

---

### Phase 2 — Authentication & User Management

#### [NEW] Auth System (Laravel Breeze + Custom)
- Registration with phone + email
- Login with remember me
- Google OAuth (optional)
- Profile: avatar upload, change language preference
- Wallet top-up (PayHere)

---

### Phase 3 — Frontend (Blade + Alpine.js)

Inspired by senustore.com design with improvements:

#### [NEW] Public Pages
| Page | Description |
|---|---|
| `/` (Home) | Hero slider, game cards, stats counter, testimonials, leaderboard, footer |
| `/games/{slug}` | Game product listing with diamond package picker |
| `/order/{game}/{product}` | Order form: enter Game UID, Server, select package, pay |
| `/order/{id}/status` | Order status page (polling) |
| `/wallet` | Top-up wallet with PayHere |
| `/leaderboard` | Full leaderboard table |
| `/about`, `/contact`, `/faq` | Static pages |

#### [NEW] Language Switcher
- English / සිංහල / தமிழ்
- Laravel `lang/` files for all 3 languages
- Cookie-based preference stored, DB column for registered users

#### [NEW] Design System
- **Color palette**: Indigo `#4f46e5` + Cyan `#06b6d4` gradients (matching senustore palette)
- **Font**: Outfit + Orbitron (gaming feel)
- **Dark/Light mode** toggle
- **Glassmorphism cards**, animated hero, particle effects
- **Mobile-first responsive** design

---

### Phase 4 — Order & Payment Flow

```
Customer selects package
  → Verifies Player ID / enters Game UID + Server
  → Selects the top-up package
  → Chooses payment (LKR or USDT via Wallet Balance / PayHere Direct)
    → Order created with status = PENDING
    → If PayHere: redirect to PayHere checkout
    → PayHere webhook fires → Order status = PAID
    → Queue job dispatched: ProcessTopUp
    → Game API called OR Admin notified (manual)
    → Status = COMPLETED
    → Commission calculated & recorded
    → Customer notified (email/SMS)
```

#### [NEW] Top-Up System and API Integrations
- Match the SenuStore-style flow: verify the player ID first, then show the available game packages and proceed to payment.
- Keep the fulfillment layer server-side so game API calls, webhook handling, and manual fallback all work without exposing provider keys in the frontend.
- Support both local currency and crypto payment paths where needed, with LKR as the primary checkout currency and USDT as the alternative wallet option.

#### [NEW] Commission Engine
```php
// CommissionService.php
// On each completed order:
$devPct   = Setting::get('dev_commission_pct');    // e.g. 2%
$ownerPct = Setting::get('owner_commission_pct');  // e.g. 8%

$devCut   = $order->amount * ($devPct / 100);
$ownerCut = $order->amount * ($ownerPct / 100);

Commission::create([order_id, type='developer', amount=$devCut]);
Commission::create([order_id, type='owner',     amount=$ownerCut]);
```

---

### Phase 5 — Admin Panel (Laravel + custom blade)

#### [NEW] Admin Dashboard Routes (`/admin/*`)
| Section | Features |
|---|---|
| Dashboard | Revenue chart, orders today, commissions earned, pending orders |
| Games | CRUD games, upload banner/logo |
| Products | CRUD packages, set prices & costs |
| Orders | View all orders, manual fulfill, mark complete/failed |
| Commissions | View dev/owner splits, mark as paid, export CSV |
| Users | View customers, wallet balances, top-up manually |
| Settings | Set commission %, site name, maintenance mode |
| Announcements | Add/edit/delete banners in 3 languages |
| Reviews | Approve/reject customer reviews |

---

### Phase 6 — Payment Gateway (PayHere)

#### [NEW] PayHere Integration
- Package: `laravel-payhere/laravel-payhere`
- Sandbox mode in `.env` for testing
- Webhook handler for payment confirmation
- Wallet top-up flow
- Direct checkout for orders

#### Supported Payment Methods via PayHere:
- Visa / Mastercard / Amex
- FriMi / eZcash / mCash
- Internet Banking (all Sri Lanka banks)

---

### Phase 7 — Multi-Language (i18n)

#### [NEW] Language Files
```
lang/
  en/
    app.php, auth.php, nav.php, games.php, orders.php, wallet.php
  si/   (Sinhala)
    app.php, auth.php, nav.php, games.php, orders.php, wallet.php
  ta/   (Tamil)
    app.php, auth.php, nav.php, games.php, orders.php, wallet.php
```

Middleware: `SetLocale` — reads from session/cookie/user preference.

---

### Phase 8 — Notifications & Communication

- **Email**: Order confirmation, status updates (Laravel Mail + Mailtrap/Mailgun)
- **WhatsApp float button**: Direct contact link on all pages
- **Telegram bot** (optional): Admin notified of new orders

---

## Technology Stack Summary

| Layer | Technology |
|---|---|
| Backend | Laravel 11 (PHP 8.3) |
| Frontend | Blade + Alpine.js + Vanilla CSS |
| Database | MySQL 8.0 |
| Auth | Laravel Breeze + Spatie Permissions |
| Payment | PayHere (recommended for Sri Lanka) |
| Queues | Laravel Queues + MySQL driver (simple) |
| Image | Intervention Image |
| i18n | Laravel Lang (en/si/ta) |
| Email | Laravel Mail (Mailgun/Mailtrap) |
| Roles | admin, owner, customer |

---

## File Structure Overview

```
app/
  Http/
    Controllers/
      HomeController.php
      GameController.php
      OrderController.php
      WalletController.php
      Admin/ (AdminDashboard, AdminGame, AdminOrder, AdminCommission...)
    Middleware/
      SetLocale.php
      EnsureAdmin.php
  Models/
    User, Game, GameProduct, Order, Payment, Commission, WalletLedger, Setting
  Services/
    CommissionService.php
    TopUpService.php
    WalletService.php
  Jobs/
    ProcessTopUpJob.php
resources/
  views/
    layouts/ (app.blade.php, admin.blade.php)
    pages/ (home, game, order, wallet, leaderboard)
    admin/ (dashboard, games, orders, commissions, settings)
    components/ (navbar, hero, game-card, order-card, footer)
  lang/en/, lang/si/, lang/ta/
  css/ (app.css — custom design system)
  js/ (app.js — Alpine.js)
database/
  migrations/ (all tables above)
  seeders/ (GameSeeder, ProductSeeder, SettingsSeeder)
```

---

## Verification Plan

### Automated Tests
```bash
php artisan test --filter=OrderTest
php artisan test --filter=CommissionTest
php artisan test --filter=PaymentTest
```

### Manual Verification
1. ✅ Register/login works in all 3 languages
2. ✅ Order flow: select game → enter UID → pay → status updates
3. ✅ PayHere sandbox payment completes → order marked paid
4. ✅ Commission split recorded correctly in DB
5. ✅ Admin can view and mark commissions as paid
6. ✅ Mobile responsive design
7. ✅ Language switcher persists across pages

---

## Estimated Build Order

| Week | Focus |
|---|---|
| Week 1 | Laravel setup, DB migrations, auth, admin CRUD |
| Week 2 | Frontend (home, game pages, order flow) |
| Week 3 | PayHere integration, commission engine, wallet |
| Week 4 | Multi-language, notifications, admin commission panel |
| Week 5 | Testing, polish, deployment |
