# LPR volkov: интернет-магазин на Laravel

Лабораторно-практические работы № 18–20 по дисциплине «Web-программирование».
Вариант 4: интернет-магазин (Category, Product, Tag).

Студент: Волков Кирилл, группа П 24-68б, N = 4.

| ЛПР | Тема | Отчёт | История коммитов |
|---|---|---|---|
| 18 | Основы Laravel | [otchet-lpr18.docx](docs/otchet-lpr18.docx) | [git-log-lpr18.txt](docs/git-log-lpr18.txt) |
| 19 | БД и Eloquent | [otchet-lpr19.docx](docs/otchet-lpr19.docx) | [git-log-lpr19.txt](docs/git-log-lpr19.txt) |
| 20 | REST API | [otchet-lpr20.docx](docs/otchet-lpr20.docx) | [git-log-lpr20.txt](docs/git-log-lpr20.txt) |

## Веб-страницы

| Адрес | Что показывает |
|---|---|
| `/catalog` | каталог из массива (ЛПР 18): поиск, сортировка, карточка, код, категории, статистика |
| `/feedback` | форма обратной связи (GET + POST с CSRF) |
| `/hello/{name?}` | приветствие, имя из букв любого алфавита |
| `/products` | товары из БД (ЛПР 19): пагинация по 3, поиск, фильтры, добавление, изменение, удаление |
| `/categories` | категории с количеством товаров, удаление с учётом ON DELETE RESTRICT |

## REST API (ЛПР 20)

Базовый адрес `http://127.0.0.1:8104/api`, формат ответа A
(`{"success": true, "data": ..., "meta": {...}}`).

| Метод | Адрес | Доступ |
|---|---|---|
| GET | `/ping` | открыт |
| POST | `/login` | открыт, выдаёт токен |
| GET | `/products?q=&sort=-price&per_page=3` | открыт |
| GET | `/products/{id}` | открыт |
| GET | `/products-stats` | открыт |
| POST | `/products` | Bearer-токен |
| PUT, PATCH | `/products/{id}` | Bearer-токен |
| DELETE | `/products/{id}` | Bearer-токен |

Коллекция и окружение Postman лежат в папке `postman/`.

## Запуск

Нужны PHP 8.3+, Composer 2 и MySQL 8.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8104
```

В `.env` заполните `LAB_STUDENT`, `LAB_SLUG`, `LAB_GROUP`, `LAB_N`, `LAB_CODE` и параметры
подключения `DB_*` (база `lpr_volkov`). Сидер создаёт 4 категории, 16 товаров, 6 меток и
тестового пользователя `volkov@example.com` с паролем `password` для входа в API.

## Персональные параметры

| Параметр | Значение | Параметр | Значение |
|---|---|---|---|
| V | 4 | PER_PAGE | 3 |
| SLUG | volkov | MIN_LEN | 3 |
| PORT | 8104 | STR_LEN | 112 |
| ITEMS | 6 | SEED | 16 |
| CODE_L | 2 | PARENTS | 4 |
| CODE_D | 2 | ON_DELETE | restrict |
| DB | lpr_volkov | SORT | сначала новые |
| FORMAT | A | STAT | avg |
