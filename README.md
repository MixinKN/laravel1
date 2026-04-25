# 🌸 Flowers Ukraine — Laravel 11 + SQLite

Локальний інформаційно-презентаційний сайт квіткового магазину з адмін-панеллю.

---

## 📋 Вимоги

- PHP 8.2+
- Composer
- PHP-розширення: `pdo_sqlite`, `sqlite3` (зазвичай вже є в OSPanel)

---

## 🚀 Встановлення (OSPanel / локально)

### 1. Розпакуйте архів у папку хосту
```
C:\OSPanel\home\flowers\
```

### 2. Встановіть залежності
```bash
composer install
```

### 3. Налаштуйте .env
```bash
copy .env.example .env
php artisan key:generate
```

Відредагуйте `.env` — лише один рядок за потреби:
```env
ADMIN_PASSWORD=ваш_пароль
```
> БД SQLite вже налаштована і файл `database/database.sqlite` вже є в архіві.

### 4. Запустіть міграції з тестовими даними
```bash
php artisan migrate --seed
```

### 5. Символічне посилання для фото товарів
```bash
php artisan storage:link
```

### 6. Готово! Відкрийте сайт
```
http://flowers.localhost/
http://flowers.localhost/admin  (пароль: admin123)
```

---

## 🔐 Адмін-панель `/admin`

| Розділ | Опис |
|--------|------|
| Дашборд | Статистика: товари, акції, повідомлення |
| Товари | CRUD — назва, опис, ціна, фото, сортування |
| Акції | CRUD — заголовок, текст, активність |
| Повідомлення | Перегляд і видалення заявок з форми |

Пароль задається в `.env` → `ADMIN_PASSWORD` (за замовчуванням: `admin123`)

---

## 🏠 Секції головної сторінки

| # | Секція | Дані |
|---|--------|------|
| 1 | Hero-банер + категорії | `AboutSeeder` |
| 2 | Акції | Адмін → Акції |
| 3 | Каталог товарів | Адмін → Товари |
| 4 | Про нас | `AboutSeeder` |
| 5 | Контакти + форма зворотного зв'язку | `ContactSeeder` |
| 6 | Відгуки клієнтів | `ReviewSeeder` |

---

## 🎨 Дизайн

- Колір акценту: `#8B6B7A` (пудровий рожево-ліловий)
- Хедер/футер: `#2C2C2C`
- Шрифт: Montserrat
- Адаптивний: Desktop / Tablet / Mobile + мобільне меню

---

## 🔄 Корисні команди

```bash
# Скинути і переналити БД з нуля
php artisan migrate:fresh --seed

# Очистити кеш
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

*© 2024 Flowers Ukraine*
