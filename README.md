# Admin Shop — Laravel Admin Panel + REST API

Небольшая админ-панель для управления страницами, категориями и товарами, плюс REST API для получения и управления данными.

## Стек

- Laravel 11
- MySQL 8.0 (через Docker)
- Laravel Breeze — авторизация админ-панели
- Laravel Sanctum — Bearer-токен авторизация для API
- Blade + Tailwind CSS

## Функционал

### Админ-панель

- Авторизация (регистрация/вход/выход) через Laravel Breeze
- CRUD для трёх сущностей:
    - **Страницы** (`pages`) — название, короткое описание, полное описание (HTML)
    - **Категории** (`categories`) — название, картинка, короткое описание, полное описание (HTML)
    - **Товары** (`products`) — название, картинка, короткое описание, полное описание (HTML), привязка к категории
- Валидация данных через Form Requests
- Загрузка и хранение картинок в `storage/app/public`, доступ через симлинк `public/storage`
- Пагинация списков

### REST API

Базовый URL: `/api`

| Метод | Endpoint | Описание | Авторизация |
|---|---|---|---|
| GET | `/api/categories` | Список всех категорий | Не требуется |
| GET | `/api/categories/{id}` | Одна категория | Не требуется |
| POST | `/api/categories` | Создать категорию | Bearer token |
| PUT | `/api/categories/{id}` | Обновить категорию | Bearer token |
| DELETE | `/api/categories/{id}` | Удалить категорию | Bearer token |
| GET | `/api/products` | Список всех товаров | Не требуется |
| GET | `/api/products/{id}` | Один товар | Не требуется |
| POST | `/api/products` | Создать товар | Bearer token |
| PUT | `/api/products/{id}` | Обновить товар | Bearer token |
| DELETE | `/api/products/{id}` | Удалить товар | Bearer token |

Формат ответа — JSON (через Laravel API Resources).

## Установка и запуск

### 1. Клонирование и зависимости

```bash
composer install
npm install
```

### 2. Окружение

```bash
cp .env.example .env
php artisan key:generate
```

Пропиши в `.env` подключение к базе данных:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_shop
DB_USERNAME=root
DB_PASSWORD=root123
```

### 3. База данных (Docker)

```bash
docker run --name admin-shop-mysql \
  -e MYSQL_ROOT_PASSWORD=root123 \
  -e MYSQL_DATABASE=admin_shop \
  -p 3306:3306 \
  -d mysql:8.0
```

### 4. Миграции и симлинк для storage

```bash
php artisan migrate
php artisan storage:link
```

### 5. Сборка фронтенда

```bash
npm run build
# или для разработки:
npm run dev
```

### 6. Запуск сервера

```bash
php artisan serve
```

Приложение доступно на `http://127.0.0.1:8000`.

## Получение Bearer-токена для API

Через `php artisan tinker`:

```php
$user = \App\Models\User::first();
$token = $user->createToken('api-token')->plainTextToken;
echo $token;
```

Полученный токен передаётся в заголовке:

```
Authorization: Bearer {token}
```

## Примеры запросов

**Получить список категорий:**
```bash
curl http://127.0.0.1:8000/api/categories
```

**Создать категорию (с авторизацией):**
```bash
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json" \
  -F "name=Электроника" \
  -F "short_description=Краткое описание"
```

**Обновить категорию:**
```bash
curl -X PUT http://127.0.0.1:8000/api/categories/1 \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json" \
  -F "name=Новое название"
```

**Удалить категорию:**
```bash
curl -X DELETE http://127.0.0.1:8000/api/categories/1 \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

## Структура проекта (основные файлы)

```
app/
  Models/
    Page.php
    Category.php
    Product.php
  Http/
    Controllers/
      PageController.php          # CRUD для админки
      CategoryController.php
      ProductController.php
      Api/
        CategoryController.php    # REST API
        ProductController.php
    Requests/
      StorePageRequest.php, UpdatePageRequest.php
      StoreCategoryRequest.php, UpdateCategoryRequest.php
      StoreProductRequest.php, UpdateProductRequest.php
    Resources/
      CategoryResource.php
      ProductResource.php
database/
  migrations/
    ..._create_pages_table.php
    ..._create_categories_table.php
    ..._create_products_table.php
routes/
  web.php    # маршруты админ-панели
  api.php    # маршруты REST API
resources/
  views/
    pages/
    categories/
    products/
```
