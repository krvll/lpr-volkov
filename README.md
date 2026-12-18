# LPR volkov: каталог интернет-магазина на Laravel

Лабораторно-практическая работа № 18 «Основы разработки backend-приложения на Laravel».
Дисциплина «Web-программирование». Вариант 4: интернет-магазин (Category, Product, Tag).

Студент: Волков Кирилл, N = 4.

## Что умеет приложение

| Адрес | Что показывает |
|---|---|
| `/` | перенаправление на каталог |
| `/catalog` | каталог товаров, поиск `?q=` и сортировка `?sort=name\|price\|stock` |
| `/catalog/{id}` | карточка товара (только цифры) |
| `/catalog/code/{code}` | товар по коду вида `EL-01` (2 заглавные латинские буквы, дефис, 2 цифры) |
| `/catalog/category` | список категорий со ссылками |
| `/catalog/category/{category}` | товары одной категории |
| `/catalog/stats` | количество товаров, средняя, минимальная и максимальная цена |
| `/feedback` | форма обратной связи (GET + POST с CSRF) |
| `/hello/{name?}` | приветствие, имя из букв любого алфавита |

Своя страница 404 лежит в `resources/views/errors/404.blade.php`.

## Запуск

Нужны PHP 8.3+ и Composer 2.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8104
```

В `.env` заполните переменные `LAB_STUDENT`, `LAB_SLUG`, `LAB_GROUP`, `LAB_N`, `LAB_CODE`
(код занятия выводится в подвале каждой страницы). Приложение откроется на http://127.0.0.1:8104.

## Персональные параметры

| Параметр | Значение |
|---|---|
| V | 4 (интернет-магазин) |
| SLUG | volkov |
| PORT | 8104 |
| ITEMS | 6 |
| CODE_L | 2 |
| CODE_D | 2 |

Отчёт по работе: [docs/otchet-lpr18.md](docs/otchet-lpr18.md), история коммитов: [docs/git-log-lpr18.txt](docs/git-log-lpr18.txt).
