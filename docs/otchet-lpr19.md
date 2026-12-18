# Отчёт по лабораторно-практической работе № 19

**Тема:** Работа с базой данных и Eloquent ORM\
**Дисциплина:** Web-программирование\
**Студент:** Волков Кирилл, группа П 24-68б

## 1. Карточка персональных параметров

| | | | |
|---|---|---|---|
| ФИО: Волков Кирилл | Группа: П 24-68б | N = 4 | V = 4 |
| SLUG = volkov | PORT = 8104 | ITEMS = 6 | CODE_L = 2, CODE_D = 2 |
| DB = lpr_volkov | PER_PAGE = 3 | MIN_LEN = 3 | STR_LEN = 112 |
| SEED = 16 | PARENTS = 4 | ON_DELETE = restrict | SORT = сначала новые |
| FORMAT = A | STAT = avg | Код занятия: L4-GBDA | |

Вариант 4, интернет-магазин. Родитель: Category (name, slug). Основная сущность: Product
(name str(150), sku str(20), price dec, stock int, is_active bool). M:N: Tag.

Соответствие полей методам миграции:

| Поле | Тип в варианте | Метод миграции |
|------|------|------------|
| category_id | внешний ключ | `foreignId('category_id')->constrained()->restrictOnDelete()` |
| name | str(150), после изменения str(112) | `string('name', 150)`, затем `string('name', 112)->change()` |
| sku | str(20) | `string('sku', 20)->unique()` |
| price | dec | `decimal('price', 10, 2)` |
| stock | int | `integer('stock')` |
| is_active | bool | `boolean('is_active')->default(false)` |
| description | text (добавлено в ч. 3) | `text('description')->nullable()->after('name')` |

## 2. Лист контрольных точек

| КТ | Что показано | Время | Подпись преподавателя |
|----|----------------|------|----------|
| 19.1 | Список с пагинацией и поиском, результат наблюдения 4 | | |
| 19.2 | Полный цикл CRUD и вывод ошибок валидации | | |

## 3. Наблюдения

### Наблюдение 1. php artisan db:show

```
$ php artisan db:show
 MySQL .. 26.10.0
 Connection .. mysql
 Database .. lpr_volkov
 Host .. 127.0.0.1
 Port .. 3306
 Username .. root
 Tables .. 9
 Total Size .. 144.00 KB
 lpr_volkov / cache .. 16.00 KB
 lpr_volkov / cache_locks .. 16.00 KB
 lpr_volkov / failed_jobs .. 16.00 KB
 lpr_volkov / job_batches .. 16.00 KB
 lpr_volkov / jobs .. 16.00 KB
 lpr_volkov / migrations .. 16.00 KB
 lpr_volkov / password_reset_tokens .. 16.00 KB
 lpr_volkov / sessions .. 16.00 KB
 lpr_volkov / users .. 16.00 KB
```

В базе 9 таблиц, хотя своих миграций ещё не было. Их создали три стандартные миграции
Laravel из `database/migrations/0001_01_01_*`: users, password_reset_tokens, sessions
(первая), cache, cache_locks (вторая), jobs, job_batches, failed_jobs (третья).
Девятая таблица, migrations, служебная: в неё Laravel записывает, какие миграции уже выполнены.
Версия сервера БД: MySQL 26.10.0.

### Наблюдение 2. Внешний ключ

```
$ SHOW CREATE TABLE products;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`)
      REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

Имя ограничения: **products_category_id_foreign** (таблица + столбец + `_foreign`).
Действие при удалении: **ON DELETE RESTRICT**. Логическое поле в MySQL хранится как `tinyint(1)`.

### Наблюдение 3. Сидер и удаление родителя

```
>>> Product::count()
16
>>> Category::withCount('products')->get()->pluck('products_count', 'name')
{"Красота и здоровье":4,"Книги":5,"Канцелярия":3,"Обувь":4}
>>> Category::first()->delete()
Illuminate\Database\QueryException: SQLSTATE[23000]: Integrity constraint violation: 1451
Cannot delete or update a parent row: a foreign key constraint fails (`lpr_volkov`.`products`,
CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
ON DELETE RESTRICT)
>>> Product::count()
16
```

Количества совпадают с параметрами: товаров 16 (SEED), категорий 4 (PARENTS),
4 + 5 + 3 + 4 = 16. Благодаря `recycle($categories)` все товары распределены только по
созданным категориям, новые категории фабрика не создавала.

При удалении категории с товарами MySQL отказал с ошибкой 1451, а количество товаров не
изменилось. Так работает мой ON_DELETE = restrict: нельзя удалить родителя, пока на него
ссылаются дочерние записи. Если бы было cascadeOnDelete(), вместе с категорией удалились бы
и все её товары, и Product::count() уменьшился бы.

### Наблюдение 4. Проблема N+1 (PER_PAGE = 3)

```
>>> DB::enableQueryLog();
>>> foreach (Product::paginate(3) as $p) { $p->category->name; }
>>> count(DB::getQueryLog())
5
>>> DB::flushQueryLog();
>>> foreach (Product::with('category')->paginate(3) as $p) { $p->category->name; }
>>> count(DB::getQueryLog())
3
  select count(*) as `aggregate` from `products`
  select * from `products` limit 3 offset 0
  select * from `categories` where `categories`.`id` in (1, 4)
```

Без `with()`: **5 запросов**, с `with('category')`: **3 запроса**.
Формула без `with()`: 2 + PER_PAGE = 2 + 3 = 5, где 2 означает count(*) для пагинации плюс выборку
страницы, и ещё по одному запросу на категорию каждого товара. С `with()` запросов всегда 3,
сколько бы ни было записей на странице: категории подгружаются одним запросом `where id in (...)`.

### Наблюдение 5. Ошибки валидации

Форма отправлялась с ошибочными данными, `category_id` подменён на несуществующий.

| Поле | Введённое значение | Сообщение | Правило |
|-----|------|----------|-----|
| category_id | 999 (подменено) | Выбранная категория не существует. | exists:categories,id |
| name | «Ла» (MIN_LEN − 1 = 2 символа) | Название не короче 3 символов. | min:3 |
| sku | bad-sku | Артикул: заглавные латинские буквы и цифры, через дефис (например, XM-RVC10). | regex |
| price | -5 | Цена не может быть меньше 0. | min:0 |
| stock | 1.5 | Поле «Остаток» должно быть целым числом. | integer |
| name, sku, price, stock, category_id | пусто | Поле «Название» обязательно. (и т. д.) | required |
| sku | BKY-33614 (уже есть в БД) | Товар с таким артикулом уже существует. | unique |
| price | abc | Поле «Цена» должно быть числом. | numeric |
| stock | 200000 | Остаток не может быть больше 100000. | max:100000 |

Корректные данные: «Добавлено: Ноутбук Volkov Pro 14 (id 17)». Редактирование с тем же
артикулом прошло («Изменения сохранены»), значит `ignore($productId)` работает.

Зачем серверная проверка `exists`, если категория выбирается из списка: список ограничивает
только честного пользователя в браузере. Значение `value` можно подменить через F12, отправить
запрос curl или Postman без всякой формы, или категорию могут удалить, пока форма открыта.
Сервер не должен доверять данным клиента, иначе в БД попадёт ссылка на несуществующую
категорию или запрос упадёт с ошибкой внешнего ключа (500).

## 4. Журнал ошибок

**Ошибка 1. `SQLSTATE[HY000] [1049] Unknown database 'lpr_volkov'`.**
Первый запуск `php artisan migrate --no-interaction` завершился этой ошибкой. Причина: базы
lpr_volkov ещё не было, а с флагом `--no-interaction` Laravel автоматически отвечает «нет» на
предложение её создать. Исправление: запустил `php artisan migrate` без флага и ответил yes,
база создалась.

**Ошибка 2. `ERROR at line 1: Unknown command '\G'`.**
Хотел вывести структуру таблицы командой `mysql -e "SHOW CREATE TABLE products\G"`. Причина:
`\G` (вертикальный вывод) работает только в интерактивном клиенте mysql, а в режиме `-e`
клиент воспринял его как неизвестную команду. Исправление: выполнил запрос без `\G` с ключом `-N`.

**Ошибка 3. Сообщения валидации на английском:
«The Название field must be at least 3 characters.»**
Я задал в `messages()` ключи `min.string` и `min.numeric`, но Laravel их не подхватил. Причина:
в своём массиве сообщений Laravel ищет только ключи вида `правило` или `поле.правило`, а
`min.string` есть только в языковых файлах. Исправление: задал сообщения по полям
(`name.min`, `price.min`, `stock.max` и т. д.).

**Ошибка 4. Подписи пагинации на английском (Previous, Next, Showing 1 to 3 of 16 results).**
Причина: в проекте нет русских языковых файлов, а APP_LOCALE=ru. Исправление: добавил
`lang/ru/pagination.php` и `lang/ru.json` с переводом строк Showing, to, of, results.

## 5. Скриншоты

![Рисунок 1. Список товаров с пагинацией, http://127.0.0.1:8104/products](screenshots/lpr19-01-list.png)

![Рисунок 2. Форма с ошибками валидации, http://127.0.0.1:8104/products/create](screenshots/lpr19-02-errors.png)

![Рисунок 3. Сообщение после добавления товара, http://127.0.0.1:8104/products](screenshots/lpr19-03-added.png)

![Рисунок 4. Сообщение после изменения товара (цена 74 990,50 → 69 990,00), http://127.0.0.1:8104/products](screenshots/lpr19-04-updated.png)

![Рисунок 5. Сообщение после удаления товара, http://127.0.0.1:8104/products](screenshots/lpr19-05-deleted.png)

## 6. Ответы на контрольные вопросы

**1. Что хранится в таблице migrations? Что такое batch и что делает migrate:rollback?**
В таблице migrations по строке на каждую выполненную миграцию: id, имя файла и номер batch.
Так Laravel понимает, какие миграции уже применены и какие нужно выполнить. Batch означает
номер запуска `php artisan migrate`: все миграции, выполненные за один запуск, получают
одинаковый номер. Например, у меня таблицы categories и products создались в одном batch, а
добавление description в следующем. `php artisan migrate:rollback` откатывает последний batch
целиком: вызывает `down()` у его миграций в обратном порядке и удаляет их строки из таблицы migrations.

```
$ select * from migrations;   (после migrate:fresh всё в batch 1)
1  0001_01_01_000000_create_users_table                 1
4  2026_12_18_132312_create_categories_table            1
5  2026_12_18_132313_create_products_table              1
6  2026_12_18_132333_add_description_to_products_table  1
7  2026_12_18_132537_create_tags_table                  1
8  2026_12_18_132538_create_product_tag_table           1
```

**2. Почему нельзя изменять уже выполненную миграцию?**
Laravel проверяет только имя файла в таблице migrations, поэтому изменённую миграцию он
повторно не выполнит. У меня изменения не появятся, а у других разработчиков и на сервере,
где миграция уже прошла, структура БД разойдётся с кодом. Поэтому изменения оформляются
новой миграцией, как `add_description_to_products_table`.

**3. От чего защищает $fillable? Пример.**
От массового присваивания (mass assignment): `Product::create($request->all())` запишет только
поля из `$fillable`. В моей модели `$fillable = ['category_id', 'name', 'description', 'sku',
'price', 'stock', 'is_active']`. Если злоумышленник допишет в форму поле `id=1` или
`created_at`, оно будет проигнорировано. Без `$fillable` такие поля попали бы в запрос.

**4. Как Laravel по маршруту /products/{product}/edit находит запись? Что если её нет?**
Это привязка модели к маршруту (route model binding). В методе `edit(Product $product)` тип
аргумента совпадает с именем параметра `{product}`, поэтому Laravel выполняет
`Product::findOrFail($значение)`, то есть `select * from products where id = ? limit 1`. Если
записи нет, выбрасывается ModelNotFoundException, и пользователь получает 404. Проверил:
`/products/9999/edit` вернул мою страницу 404.

**5. Чем $request->all() отличается от $request->validated()?**
`all()` возвращает все пришедшие данные, включая лишние поля и `_token`, и без проверки.
`validated()` возвращает только поля, для которых есть правила в ProductRequest, и только
после успешной проверки. Поэтому в `create()` и `update()` передаётся `validated()`.

**6. Что делает Rule::unique(...)->ignore($id) и что будет при редактировании без ignore?**
`ignore($id)` исключает из проверки уникальности текущую запись: `where id <> ?`. Без него при
сохранении товара с неизменённым артикулом проверка найдёт в БД этот же товар и выдаст ошибку
«Товар с таким артикулом уже существует», то есть отредактировать запись, не меняя sku,
было бы нельзя.

**7. Чем restrictOnDelete() отличается от cascadeOnDelete()? Что подходит по смыслу?**
`restrictOnDelete()` запрещает удалить родителя, пока у него есть дочерние записи (ошибка 1451).
`cascadeOnDelete()` при удалении родителя автоматически удаляет все дочерние записи. Для
интернет-магазина подходит restrict: если случайно удалить категорию, каскад уничтожил бы все её
товары, а вместе с ними историю цен и остатков. Правильнее сначала перенести товары в другую
категорию. Для промежуточной таблицы product_tag я использовал cascade: связь товара с меткой
без самого товара смысла не имеет.

## 7. Задания повышенного уровня ⭐

1. **Фильтры списка:** выпадающие списки категории (`?category_id=`) и статуса
   (`?is_active=1/0`), работают вместе с поиском и пагинацией. Проверка: категория 2 и
   «в продаже» дают 5 записей, в БД `count(*) where category_id=2 and is_active=1` тоже 5.
2. **Страница категорий** `/categories`: список с количеством товаров (`withCount('products')`).
   Удаление категории с товарами перехватывает QueryException и показывает сообщение:
   «Нельзя удалить категорию «Красота и здоровье»: в ней есть товары (4 шт.). Сначала удалите
   или перенесите товары.»
3. **Многие-ко-многим с Tag:** таблицы tags и product_tag (составной первичный ключ, каскад),
   `belongsToMany` в обеих моделях, флажки меток в форме, `sync()` при сохранении. Сидер
   создаёт 6 меток и привязывает к каждому товару от 0 до 3. Проверка: товар создан с метками
   1 и 3, в product_tag появились две связи.

## 8. Листинги
