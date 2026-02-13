# 🛡️ ScopeGuard AI

**AI-powered requirement risk analyzer for developers & freelancers.**

ScopeGuard AI helps you analyze client requirements before committing to a project. It detects ambiguities, missing clarifications, risky assumptions, and overall project risk level — helping you avoid scope creep and underpriced contracts.

---

## ✨ Features

- 🔍 Detects **ambiguities**
- ❓ Identifies **missing clarifications**
- ⚠️ Highlights **risky assumptions**
- 🧠 Suggests **follow-up questions**
- 📊 Calculates overall **risk level**
- 💾 Stores structured analysis in database

---

## 🛠️ Built With

- Laravel 12  
- Livewire 4 (Single File Components)  
- Laravel AI SDK
- Tailwind CSS  

---

## 🚀 How It Works

1. Paste a client requirement.
2. Click **Analyze Scope**.
3. Receive structured AI feedback instantly.
4. Use insights before sending proposals or signing contracts.

---

## ⚙️ Installation

```bash
git clone https://github.com/yourusername/scopeguard-ai.git
cd scopeguard-ai

composer install
npm install
cp .env.example .env
php artisan key:generate
```

Add your API key to `.env`:

Run migrations:

```bash
php artisan migrate
```

Start development:

```bash
npm run dev
php artisan serve
```