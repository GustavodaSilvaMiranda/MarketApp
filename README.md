
# Market App (Laravel + Vue 3 + Vite)

Full-stack project that integrates a **Laravel backend** with a **Vue 3 + Vite frontend**.  
It consumes an external API (Parcl) through a service layer.

---

## 🚀 Requirements

- PHP >= 8.1  
- Composer  
- Node.js (>= 18) + npm  
- MySQL or SQLite (if database is used)  

---

## ⚙️ Installation

### 1. Clone repository
```bash
git clone https://github.com/GustavodaSilvaMiranda/MarketApp.git
cd market-app

2. Backend (Laravel)
bash
Copiar código
# Install PHP dependencies
composer install

# Copy .env example
cp .env.example .env

# Generate app key
php artisan key:generate
⚠️ Configure .env with your database and API credentials:

ini
Copiar código
EXTERNAL_API_URL=https://api.parcllabs.com/v1
EXTERNAL_API_KEY=Bearer YOUR_API_KEY

3. Frontend (Vue + Vite)
bash
Copiar código
# Install JS dependencies
npm install
▶️ Run project
Run both backend and frontend in separate terminals:

Backend
bash
Copiar código
php artisan serve
➡ Laravel will run at http://127.0.0.1:8000

Frontend
bash
Copiar código
npm run dev
➡ Vue will run at http://127.0.0.1:5173

📂 Project structure
bash
Copiar código
market-app/
├── app/Http/Controllers/MarketController.php   # Routes entry point
├── app/Services/ExternalApi/                   # External API Client + Service
├── config/services.php                         # External API config
├── routes/web.php                              # Laravel routes
├── resources/js/pages/                         # Vue pages (MarketSearch, MarketDetails)
├── vite.config.js                              # Vite + Vue config
└── ...
🌐 API Endpoints (Laravel Proxy)
/search?q=<term> → Search markets

/counts/{id} → Housing event counts

/prices/{id} → Housing event prices

📜 License
MIT