# 📊 Coinrates API

Symfony 7 + PHP 8.x web application that provides exchange rates of **EUR to BTC, ETH, LTC**.  
Source of data — [Binance API /api/v3/ticker/price](https://developers.binance.com/docs/binance-spot-api-docs/rest-api/market-data-endpoints#symbol-price-ticker).

## ✨ Features

- ⏱ Periodic rate fetching every **5 minutes** (Symfony Scheduler or cron).  
- 💾 Data persisted in **MySQL** with history (`rates` table).  
- 🔍 REST API endpoints for charts:
  - `GET /api/rates/last-24h?pair=EUR/BTC` – returns rates for the last 24 hours (5-minute intervals).
  - `GET /api/rates/day?pair=EUR/BTC&date=YYYY-MM-DD` – returns rates for a given day (5-minute intervals).
- ✅ Clean, type-safe code with validation, error handling, logging.  
- 🐳 Docker-first setup with Makefile helpers.  
- 📖 Swagger UI available at `/api/doc`.  

---

## ⚙️ Installation & Setup (Docker)

### Requirements
- Docker
- Docker Compose
- Make

### Steps

1. Clone the repository:
   ```bash
   git clone https://github.com/<your-username>/coinrates.git
   cd coinrates
   ```

2. Build and start containers:
   ```bash
   make up
   ```

3. Initialize project (DB, migrations, fixtures, messenger transports):
   ```bash
   make init
   ```

---

## ▶️ Running the App

### Useful Make targets

- Start containers:
  ```bash
  make up
  ```
- Stop containers:
  ```bash
  make down
  ```
- Show logs:
  ```bash
  make logs
  ```
- Reset DB and reload fixtures:
  ```bash
  make reset
  ```
- Run scheduler consumer (in foreground):
  ```bash
  make scheduler-run
  ```
- Debug scheduler tasks:
  ```bash
  make debug-scheduler
  ```
- Fetch rates immediately (manual run):
  ```bash
  make fetch-now
  ```

---

## 🕒 Scheduler

Scheduler runs inside the container and consumes tasks from Messenger transport.  
It fetches Binance rates every **5 minutes**.

Manual test:

```bash
make fetch-now
```

Run scheduler worker:

```bash
make scheduler-run
```

---

## 🔗 API Endpoints

### 1. Last 24 hours

```
GET /api/rates/last-24h?pair=EUR/BTC
```

**Response:**
```json
[
  {
    "pair": "EUR/BTC",
    "value": "0.00001612",
    "collectedAt": "2025-08-29T06:45:00Z"
  }
]
```

### 2. Specific day

```
GET /api/rates/day?pair=EUR/ETH&date=2025-08-28
```

**Response:**
```json
[
  {
    "pair": "EUR/ETH",
    "value": "0.00029",
    "collectedAt": "2025-08-28T10:15:00Z"
  }
]
```

---

## 📖 API Documentation

Swagger UI available at:

```
http://coinrates.localhost/api/doc
```

OpenAPI JSON spec:

```
http://coinrates.localhost/api/doc.json
```

---

## 📝 Code Quality

- Entities: `RatePair`, `Rate`  
- Repositories: custom methods for date filtering  
- DTOs with validation (`RateQuery`)  
- Custom logging (`RequestLogger`)  
- Error handling via exceptions and consistent JSON responses  

Code is ready for **Code Review**:  
- Type hints everywhere  
- Doctrine best practices (indexes, constraints)  
- Symfony Scheduler integration  
- Request/response logging  
