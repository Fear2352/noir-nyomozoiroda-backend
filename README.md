# Noir Nyomozóiroda – Backend (REST API)

Ügy- és gyanúsított-nyilvántartó alkalmazás Laravel 12 alapú REST API-ja.
- **Frontend repó:** https://github.com/Fear2352/noir-nyomozoiroda-frontend

## Technológiák
- PHP 8.2+
- Laravel 12
- MySQL
- Eloquent ORM (1:N kapcsolat, eager loading)

## Adatbázis-felépítés
- `proceedings` (akták): `id`, `title`, `description`, `is_solved` (alapértelmezetten `false`), `created_at`, `updated_at`
- `suspects` (gyanúsítottak): `id`, `name`, `danger_level`, `proceeding_id` (idegen kulcs → `proceedings.id`), `created_at`, `updated_at`

**Kapcsolatok:** `Proceeding` → `hasMany(Suspect::class)` | `Suspect` → `belongsTo(Proceeding::class)`

## API végpontok

| Metódus | Útvonal | Leírás | Státuszkódok |
|---|---|---|---|
| `GET` | `/api/cases` | Összes akta lekérdezése a hozzájuk tartozó gyanúsítottakkal (`with('suspects')`) | `200` |
| `POST` | `/api/cases` | Új akta létrehozása (`title`: min 5, `description`: min 10) | `201`, `422` |
| `PUT` | `/api/cases/{id}` | Akta lezárása (egyirányú státuszváltás: `is_solved = true`) | `200`, `404`, `409` |
| `GET` | `/api/suspects` | Összes gyanúsított listázása | `200` |
| `POST` | `/api/suspects` | Új gyanúsított rögzítése (`name`: min 3, `danger_level`: min 4, létező `proceeding_id`) | `201`, `422` |

## Telepítés és futtatás

```bash
git clone https://github.com/Fear2352/noir-nyomozoiroda-backend.git
cd noir-nyomozoiroda-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Alapértelmezett API cím: `http://localhost:8000/api`
