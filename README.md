# AINest — The AI Generator for Everyone

AINest is a self-hosted SaaS platform where anyone can **build, share and use custom AI tools** without writing code. A user turns a prompt into a reusable "AI" with its own input form; other users discover it, run it, discuss it and save the results. The platform owner monetizes usage through a token-based billing system.

I built AINest solo and sold it as a commercial product on CodeCanyon (v1.0 released December 2023, followed by four updates through v1.1.4 in 2024) before withdrawing it from the marketplace. It is published here as a portfolio project.

> 📸 _Screenshots / demo video: coming soon_

---

## Features

### For users
- **No-code AI builder.** Create an AI from a prompt template with dynamic input fields (name, label, type, options). Three AI types:
  - **Text**: fill-in-the-form generators (e.g. "product description writer").
  - **Chat**: conversational assistants with a configurable system prompt and few-shot training messages.
  - **Image**: image generation with selectable sizes.
- **Image input** on prompts that support it.
- **Explore & discover.** Browse public AIs, filter by tags, save favorite tags, mark favorites.
- **Results history.** Every run is stored; results can be flagged, saved to a **Workbook** (rich-text editor built on Tiptap) or to a personal **Gallery**.
- **Community.** User profiles, follow/followers, threaded discussions with likes on each AI.
- **Private AIs.** Keep an AI to yourself or publish it.
- **Personal REST API** (Laravel Sanctum) with read / create / update permissions per token, plus an in-app API reference page.
- Light/dark mode and multi-language UI with per-user language preference.

### For the platform owner (admin)
- **Token economy.** New users receive starter tokens; usage is metered per request (text tokens counted with `tiktoken`, images priced per size).
- **Payments with Stripe.** Admin-defined token packages, checkout, invoices and gift tokens. Payment providers sit behind a `PaymentInterface`, so new gateways can be added.
- **Dashboard & income reports** with ECharts.
- **Settings UI** for OpenAI models, branding (logos, colors, landing page), API access policy and more, with an optional settings lock and demo mode.
- **Web installer** for first-time setup and an **in-app updater**.
- **Extension (plugin) system.** Extensions live in `extensions/`, declare a manifest (`extension.json`), can register their own pages and admin settings, and hook into the AI editor form at defined locations. Bundled example: *Video Description* (embed YouTube / Vimeo / DailyMotion videos in an AI's description).
- Social login support (Google, Facebook, LinkedIn, Twitter) via Socialite.

---

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2, Laravel 10, Jetstream (Fortify, Sanctum) |
| Frontend | Livewire 3, Blade, Tailwind CSS, Vite, Tiptap, ECharts |
| AI | OpenAI API (`openai-php/client`): text, chat and image models; `yethee/tiktoken` for token counting |
| Payments | Stripe |
| Testing | Pest |

---

## Architecture overview

```
app/
├── Actions/
│   ├── AiNest.php          # Route registration (web + API), extension route loading
│   ├── Installer.php       # First-run installer
│   ├── Ai/                 # GenerateOpenAiText / Chat / Image (shared base: GenerateOpenAi)
│   ├── Payments/           # PaymentInterface + Stripe implementation
│   └── Commands/           # Token operations: invoices, gifts, starter tokens
├── Livewire/               # UI components: Prompt, Workbook, Gallery, Admin, Checkout, ...
├── Http/Controllers/Api/   # Public REST API
├── Models/                 # Prompt, PromptResult, Workbook, UserToken, TokenInvoice, ...
├── Observers/              # Side effects (e.g. paid invoice → credit tokens)
└── Enums/                  # AI types, API access levels, extension hook locations, ...
extensions/                 # Plugins (each with extension.json + config.json)
```

Key design decisions:
- **Livewire over a separate SPA.** It let one developer ship a reactive UI quickly while keeping all logic in PHP.
- **Token ledger.** Balances change only through invoices and logged usage (`user_token_logs`), so every credit and debit is auditable.
- **Payment abstraction.** The active gateway is resolved from configuration (`AINEST_PAYMENT_CHANNEL_INSTANCE`), keeping Stripe-specific code isolated.
- **Extensions as first-class modules.** They are autoloaded under the `Extensions\` namespace, registered at boot, and can add routes, settings pages and form sections without touching core code.

---

## Getting started

### Requirements
PHP 8.2+, Composer, Node.js 18+, MySQL/MariaDB (or another Laravel-supported database), an OpenAI API key and (optionally) a Stripe account.

### Installation
```bash
git clone https://github.com/putrasurya/ai-nest.git
cd ai-nest
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env`, then open the app in the browser: the **web installer** runs automatically on first launch, creates the database schema and sets up the admin account.

Main AINest settings in `.env` (they can also be changed later from the admin settings page):

| Variable | Purpose |
|---|---|
| `AINEST_OPENAI_API_TOKEN` | OpenAI API key |
| `AINEST_OPENAI_TEXT_MODEL` / `_CHAT_MODEL` / `_IMAGE_MODEL` | Models used per AI type |
| `AINEST_PAYMENT_CHANNEL_PUBLIC_KEY` / `_SECRET_KEY` | Stripe keys |
| `AINEST_CURRENCY_CODE`, `AINEST_CURRENCY_SYMBOL` | Pricing currency |
| `AINEST_OTHER_NEW_USER_INITIAL_TOKEN` | Starter tokens for new users |
| `AINEST_DEMO_MODE`, `AINEST_SETTINGS_LOCKED` | Demo / locked-settings modes |

### Running tests
```bash
php artisan test
```

---

## Status

AINest is no longer actively maintained. The default OpenAI models reflect what was current in 2024 (`gpt-4`, `gpt-3.5-turbo`, `dall-e-2`); you can point them at newer models through the settings.

## License

Released under the [MIT License](LICENSE).
