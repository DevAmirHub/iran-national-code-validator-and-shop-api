# API Toolkit

This repository contains two lightweight PHP services that can be deployed together or separately:

- **National Code Validator** (`index.php`): validates Iranian national ID codes and maps them to the city list shipped in `national_code_cities.php`.
- **Shop Product API** (`shop/`): a small REST-style service for browsing and managing products stored in a MySQL database, returning either JSON or XML responses.

---

## Requirements

- PHP 8.1+ with the `mysqli` and `SimpleXML` extensions
- MySQL 5.7+ (or MariaDB equivalent)
- A web server (Apache/Nginx) or PHP's built-in server
- Composer is *not* required; there are no external dependencies

---

## Project Structure

| Path | Purpose |
|------|---------|
| `index.php` | Entry point for national-code validation (`GET /?code=XXXXXXXXXX`). |
| `national_code_cities.php` | Lookup table that maps the first three digits of a national code to a city name. |
| `shop/config.php` | Environment-style settings (site URL, DB credentials, pagination caps). |
| `shop/function-*.php` | Reusable helpers (database layer, product helpers, router callbacks). |
| `shop/router.php` & `shop/routing.php` | Minimalistic router registry + dispatcher. |
| `shop/uploads/` | Runtime directory for uploaded product thumbnails (ignored by Git). |

---

## Setup

1. **Clone the repository** into your web root (e.g. `C:\laragon\www\api`).
2. **Database**
   - Create a MySQL database that matches `shop/config.php` (`digishop` by default).
   - Create a `products` table with at least: `ID`, `title`, `description`, `thumbnail`, `price`, `sale_price`, `stock`, `status`, `created_at`, `updated_at`.
   - Grant the configured user (`DB_USER` / `DB_PASSWORD`) read/write access.
3. **Configuration**
   - Update `shop/config.php` with your base URL, timezone, and DB credentials.
   - Ensure the web server has write permission on `shop/uploads/` and `shop/db-error.txt`.
4. **Serve the project**
   - For Apache/Nginx, point a virtual host to the repository root.
   - For quick testing you can run `php -S localhost:8000 -t .` from the project root and visit `http://localhost:8000`.

---

## National Code Validation API

### Request

```
GET /index.php?code=1234567890
```

### Responses

- **200 OK** – valid code

```json
{
  "message": "National code is valid.",
  "city": "Tehran"
}
```

- **400 Bad Request** – malformed/invalid code

```json
{
  "message": "National ID codes must contain exactly 10 digits."
}
```

---

## Shop Product API

Base path: `/shop/`

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/products` | List products (supports pagination, filtering, ordering). |
| `POST` | `/products` | Create a product (JSON body or multipart form; thumbnails saved to `uploads/`). |
| `GET` | `/products/{id}` | Fetch a single product (only `publish` / `presale` are exposed). |
| `PUT` | `/products/{id}` | Update selected fields of a product. |
| `DELETE` | `/products/{id}` | Remove a product. |

### Listing parameters

- `search` – substring match on the `title`
- `orderby` – one of `date`, `title`, `price`, `sale_price`, `stock`
- `order` – `asc` or `desc`
- `page` / `per_page` – pagination (capped by `MAX_PER_PAGE`)
- `min_price` / `max_price` – numeric price filters

Response headers include `X-Total-Pages` and `X-Total-Items`. The body returns:

```json
{
  "items": [
    {
      "ID": 42,
      "title": "Sample product",
      "thumbnail": "https://api.test/shop/uploads/2025/08/22/thumbnail.png",
      "price": 120000,
      "sale_price": 99000,
      "status": "publish",
      "date": "2025-08-21 15:30:00"
    }
  ],
  "total": 1,
  "total_pages": 1
}
```

### Creating / Updating

Send `Content-Type: application/json` (or multipart form data when uploading `thumbnail`).

```json
{
  "title": "Gaming Mouse",
  "description": "RGB, wireless",
  "stock": 25,
  "price": 1299000,
  "sale_price": 999000,
  "status": "publish"
}
```

Successful creation returns **201** with the stored product. Updates return **200** with the refreshed resource. Validation errors respond with **400** and an `invalid_*` code. Deletion returns **200** with a confirmation message.

### Content negotiation

`echo_results()` inspects the `Accept` header. Send `Accept: application/xml` to receive XML. JSON is used by default.

---

## Development Notes

- Database errors are logged to `shop/db-error.txt`. Keep this file writable and out of Git (already ignored).
- Uploaded thumbnails live inside dated folders under `shop/uploads/`. The directory contains its own `.gitignore` so that the tree stays clean.
- Routing is defined declaratively in `shop/router.php` and dispatched in `shop/routing.php`.
- `products.php` remains as a legacy script; new deployments should use the router endpoints above.

---

## Next Steps

- Add automated tests (PHPUnit/Pest) for the validator and router callbacks.
- Provide a SQL migration or schema dump for the `products` table.
- Containerize the stack (Docker + docker-compose) for one-command local bootstrapping.

