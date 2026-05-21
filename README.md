# Himalayan Explore Line

Himalayan Explore Line is a premium web platform built for high-altitude climbing expeditions, trekking packages, hypoxic performance training, and community insights. The system features a modern, responsive front-end and a robust, secure back-end admin panel powered by **Filament PHP**.

---

## 🛠️ System Requirements & Prerequisites

Before setting up the project locally, ensure your machine meets the following requirements:

- **PHP**: `^8.2` or higher
  - Required Extensions: `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `intl`, `zip`, `sqlite3`
- **Composer**: Dependency manager for PHP
- **Node.js & NPM**: Node.js `^18` or higher
- **Database**: SQLite (default configuration, no separate database server required)

---

## 🚀 Step-by-Step Local Deployment Guide

Follow these steps to set up the project on your local machine:

### 1. Clone & Navigate to the Project Root
```bash
git clone <repository-url>
cd himalayan-explore-line
```

### 2. Configure Environment Variables
Copy the default environment configuration file:
```bash
cp .env.example .env
```
*(On Windows PowerShell, use: `copy .env.example .env`)*

By default, the `.env` file is pre-configured to use **SQLite** as the database:
```env
DB_CONNECTION=sqlite
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### 3. Initialize the Database File
For SQLite, you need to create the database file manually:
```bash
touch database/database.sqlite
```
*(On Windows PowerShell, use: `New-Item database/database.sqlite -ItemType File` or `echo $null > database/database.sqlite`)*

### 4. Install Dependencies & Generate Keys
Install PHP vendor packages, generate the secure application key, run database migrations, seed default data, install npm packages, and build asset packages:

You can do this either **automatically** (recommended) or **manually**.

#### Option A: Automatic Setup (Recommended)
This repository includes a custom Composer setup script that handles the configuration in one command:
```bash
composer run setup
```

#### Option B: Manual Setup
If you prefer running the commands step-by-step:
```bash
# 1. Install PHP dependencies
composer install

# 2. Generate application key
php artisan key:generate

# 3. Run migrations and seed default content
php artisan migrate:fresh --seed

# 4. Create the symbolic link for files/uploads
php artisan storage:link

# 5. Install Node.js packages
npm install

# 6. Build frontend assets
npm run build
```

---

## 💻 Running the Application Locally

To start the development environment:

### Option A: Run Servers Concurrently (Recommended)
You can launch both the PHP Artisan server, Queue listener, Log tailing, and Vite dev server concurrently in a single terminal session:
```bash
composer run dev
```

### Option B: Run Servers Manually
Open two terminal windows/tabs and run:

**Terminal 1 (Laravel Back-End Server):**
```bash
php artisan serve
```
This runs the local development server at `http://127.0.0.1:8000`.

**Terminal 2 (Vite Front-End HMR Compiler):**
```bash
npm run dev
```
This enables Hot Module Replacement (HMR) for fast styling and layout edits.

---

## 🔐 Admin Panel Access

The back-end admin panel is powered by Filament. 

- **URL**: `http://127.0.0.1:8000/admin`
- **Default Login Credentials** (automatically created during seeding):
  - **Email**: `admin@himalayanexploreline.com`
  - **Password**: `password`

From the admin panel, you can manage:
- **Expeditions**: Climbing trips (e.g., Everest, K2, Kilimanjaro).
- **Treks**: Trekking packages.
- **Blog Posts**: News, advice, and announcements.
- **Team Members & Testimonials**: Content display.
- **Dynamic Settings**: Custom banners, currency configurations, and site metadata.

---

## 🔧 Troubleshooting Tips

- **Missing Uploaded Images**: Ensure you have run `php artisan storage:link`. If the link is broken, run `rm public/storage` and re-run the link command.
- **Vite/CSS Styling Missing**: Make sure `npm run build` or `npm run dev` is running, as Tailwind CSS v4 relies on the Vite asset compiler to process styles.
- **Database Locked / Empty**: Ensure that `database/database.sqlite` exists and is writeable by your system.
