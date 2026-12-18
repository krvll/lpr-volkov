# Отчёт по лабораторно-практической работе № 20

**Тема:** Разработка REST API сервера на Laravel\
**Дисциплина:** Web-программирование\
**Студент:** Волков Кирилл, группа П 24-68б

## 1. Карточка персональных параметров

| | | | |
|---|---|---|---|
| ФИО: Волков Кирилл | Группа: П 24-68б | N = 4 | V = 4 |
| SLUG = volkov | PORT = 8104 | ITEMS = 6 | CODE_L = 2, CODE_D = 2 |
| DB = lpr_volkov | PER_PAGE = 3 | MIN_LEN = 3 | STR_LEN = 112 |
| SEED = 16 | PARENTS = 4 | ON_DELETE = restrict | SORT = сначала новые |
| FORMAT = A | STAT = avg | Код занятия: K9-SWAT | |

FORMAT: 4 mod 3 = 1, формат **A**: ключи записей snake_case, логические значения true/false,
успешный ответ `{"success": true, "data": ..., "meta": {"student", "lesson", "pagination"}}`,
ошибка `{"success": false, "error": {"code", "message"}, "errors": {...}}` (errors только для 422).
STAT: 4 mod 4 = 0, агрегат **avg**.

## 2. Лист контрольных точек

| КТ | Что показано | Время | Подпись преподавателя |
|----|----------------|------|----------|
| 20.1 | Запуск коллекции, ответы 404 и 422 в формате A | | |

## 3. Наблюдения

### Наблюдение 1. GET /api/ping

```
GET http://127.0.0.1:8104/api/ping

HTTP/1.1 200 OK
Cache-Control: no-cache, private
Content-Type: application/json
Access-Control-Allow-Origin: *

{"message":"pong","time":"2026-12-18T13:27:10+05:00","student":"volkov"}
```

Заголовок ответа: **Content-Type: application/json**.

![Рисунок 1. Ответ GET http://127.0.0.1:8104/api/ping в браузере Chrome](screenshots/lpr20-01-ping.png)

### Наблюдение 2. Запуск коллекции

Коллекция «LPR20 Волков» (`postman/LPR20_volkov.postman_collection.json`) и окружение
«LPR20 volkov» (`postman/LPR20_volkov.postman_environment.json`). Кроме 8 запросов из методички
добавлены: 0 (вход, сохраняет токен в переменную token), 9 (статистика) и 10 (создание без
токена, ожидается 401). Результат запуска коллекции:

```
→ 0. Вход: получить токен
  POST /api/login [200 OK]
    ✓ Код 200
    ✓ Есть токен
→ 1. Список: per_page=2, sort=-price
  GET /api/products?per_page=2&sort=-price [200 OK]
    ✓ Код 200
    ✓ Формат A
    ✓ Две записи, цена по убыванию
→ 2. Создание: корректные данные
  POST /api/products [201 Created]
    ✓ Код 201
    ✓ Есть id и Location
    ✓ Типы полей
→ 3. Создание: пустое тело
  POST /api/products [422 Unprocessable Content]
    ✓ Код 422
    ✓ Ошибки полей в errors
→ 4. Одна запись
  GET /api/products/17 [200 OK]
    ✓ Код 200
    ✓ Тот же id
→ 5. PATCH: одно поле
  PATCH /api/products/17 [200 OK]
    ✓ Код 200
    ✓ Цена изменилась
→ 6. PUT: одно поле
  PUT /api/products/17 [422 Unprocessable Content]
    ✓ Код 422
    ✓ Нет обязательных полей
→ 7. Удаление
  DELETE /api/products/17 [204 No Content]
    ✓ Код 204
    ✓ Пустое тело
→ 8. Запись после удаления
  GET /api/products/17 [404 Not Found]
    ✓ Код 404
    ✓ Ошибка в формате A
→ 9. Статистика (avg по цене)
  GET /api/products-stats [200 OK]
    ✓ Код 200
    ✓ avg и разбивка
    ✓ X-Student
→ 10. Создание без токена
  POST /api/products [401 Unauthorized]
    ✓ Код 401
    ✓ Ошибка в формате A

requests: 11 executed, 0 failed;  assertions: 25 executed, 0 failed
```

![Рисунок 2. Результаты запуска коллекции «LPR20 Волков» (newman, отчёт htmlextra): 11 запросов, 25 проверок, 0 ошибок](screenshots/lpr20-02-run.png)

**Второй запуск подряд:** все 25 проверок снова прошли (11 запросов, 0 ошибок). Товар
создавался с тем же названием и артикулом VK-PRO1404, но запрос 7 в конце первого прогона его
удалил, поэтому правило unique не сработало. Если удаление не выполнится (например, запустить
только запрос 2 дважды), второй POST вернёт 422:

```
POST #1: {"success":true,"data":{"id":19,"name":"Ноутбук Volkov Pro 14", ...}} [201]
POST #2: {"success":false,"error":{"code":422,"message":"Ошибка валидации"},
          "errors":{"name":["В этой категории уже есть товар с таким названием."],
                    "sku":["Товар с таким артикулом уже существует."]}} [422]
```

### Наблюдение 3. PUT и PATCH, ошибки

- **PUT с одним полем вернул 422, а PATCH с одним полем 200.** В ProductApiRequest для PATCH
  поля помечены `sometimes`: правило проверяется, только если поле прислано. Для PUT стоит
  `required`, так как PUT по смыслу заменяет запись целиком и все обязательные поля должны быть
  в теле. В PUT пришла только цена, поэтому name, sku, category_id и stock не прошли `required`.
- **PATCH /api/products без id** вернул
  `{"success":false,"error":{"code":405,"message":"Метод не поддерживается для этого адреса"}}`
  с кодом **405**. Адрес /api/products существует, но для него объявлены только GET (список) и
  POST (создание). PATCH определён только для /api/products/{product}.
- **POST с битым JSON `{"title": `** вернул **422**, а не 400. Laravel не выбрасывает ошибку
  при неразборчивом JSON: `json_decode` возвращает null, тело считается пустым, и запрос
  доходит до валидации, где не находит обязательных полей. Ответ:
  `{"success":false,"error":{"code":422,"message":"Ошибка валидации"},"errors":{"category_id":["Поле «Категория» обязательно."], ...}}`.

## 4. Журнал ошибок

**Ошибка 1. Ответ 422 не в моём формате и с кириллицей в виде \u-кодов.**
До части 4 запрос `POST /api/products` с телом `{}` вернул
`{"message":"Поле ... (and 4 more errors)","errors":{...}}`.
Причина: ValidationException обрабатывал стандартный обработчик Laravel: свой формат JSON,
и кириллица экранирована. Исправление: в `bootstrap/app.php` добавил `render()` для
ValidationException и HttpException, который для `api/*` возвращает `ApiFormat::error()` с
`JSON_UNESCAPED_UNICODE`.

**Ошибка 2. Сообщение «The selected sort is invalid.»**
`GET /api/products?sort=foo` вернул 422 в моём формате, но текст ошибки был на английском.
Причина: в `$request->validate()` в index() я не передал сообщения, а русских языковых файлов
валидации в проекте нет. Исправление: передал вторым аргументом `validate()` свои сообщения
для `sort.in` и `per_page.between`.

**Ошибка 3. `newman not found`.**
Postman у меня не установлен, а консольного запускателя коллекций newman тоже не было.
Исправление: запустил коллекцию через `npx newman run postman/LPR20_volkov.postman_collection.json
-e postman/LPR20_volkov.postman_environment.json`, npx сам скачал newman.

## 5. Таблица эндпоинтов

Базовый адрес: `http://127.0.0.1:8104/api`. Заголовок `Accept: application/json`.
Изменяющие запросы требуют `Authorization: Bearer <токен>` из POST /login.

| Метод | Адрес | Параметры | Пример тела | Коды ответа |
|---|-----|------|---------|-----|
| GET | /ping | нет | нет | 200 |
| POST | /login | нет | `{"email":"volkov@example.com","password":"..."}` | 200, 401, 422 |
| GET | /products | `q`, `sort` (name, -name, price, -price, stock, -stock), `per_page` (1–50, по умолчанию 3) | нет | 200, 422 |
| GET | /products/{id} | id в пути | нет | 200, 404 |
| POST | /products | нет | `{"category_id":1,"name":"Ноутбук Volkov Pro 14","sku":"VK-PRO1404","price":74990.5,"stock":5,"is_active":true,"tags":[1,2]}` | 201 + Location, 401, 422 |
| PUT | /products/{id} | id в пути | все обязательные поля, как в POST | 200, 401, 404, 422 |
| PATCH | /products/{id} | id в пути | любое подмножество полей, например `{"price":59990}` | 200, 401, 404, 422 |
| DELETE | /products/{id} | id в пути | нет | 204, 401, 404 |
| GET | /products-stats | нет | нет | 200 |
| POST | /logout | нет | нет | 204, 401 |

Пример ответа GET /products/1 (формат A):

```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Кроссовки Polaris PG-132",
    "description": null,
    "sku": "OBA-22043",
    "price": 12883.11,
    "stock": 431,
    "is_active": false,
    "category": {"id": 2, "name": "Электроника"},
    "tags": [],
    "created_at": "2026-12-18T13:29:19+05:00",
    "updated_at": "2026-12-18T13:29:19+05:00"
  },
  "meta": {"student": "volkov", "lesson": "K9-SWAT"}
}
```

## 6. Ответы на контрольные вопросы

**1. Какие принципы REST нарушает GET /api/deleteAlbum?id=5?**
Во-первых, в адресе стоит действие (deleteAlbum), а в REST адрес обозначает ресурс
(/api/products/5), а действие задаёт HTTP-метод. Во-вторых, удаление сделано методом GET,
который по стандарту безопасный и не должен изменять данные: браузер, прокси или поисковый робот
могут выполнить такой запрос сами (предзагрузка, повтор, кэш), и запись удалится. Правильно:
`DELETE /api/products/5`.

**2. Чем отличаются 401 и 403? 404 и 405? Примеры.**
401 Unauthorized: сервер не знает, кто вы (нет токена или он неверный). Пример:
`POST /api/products` без заголовка Authorization вернёт 401. 403 Forbidden: пользователь
известен, но прав на действие нет (например, обычному пользователю запрещено удалять). В моём
API отдельных ролей нет, поэтому 403 не возникает. 404: ресурса нет, например
`GET /api/products/9999`. 405: адрес есть, но такой метод для него не поддерживается, например
`PATCH /api/products` (без id).

**3. Зачем при создании возвращать 201 и Location?**
201 Created говорит клиенту, что ресурс именно создан, а не просто запрос обработан (200).
Заголовок `Location: http://127.0.0.1:8104/api/products/17` сообщает адрес новой записи:
клиент может сразу её запросить, не собирая URL сам. В коллекции тест запроса 2 проверяет,
что Location содержит `/api/products/` + id.

**4. Чем API Resource лучше, чем return Album::all();?**
Ресурс явно задаёт, какие поля и под какими именами уходят клиенту. Без него в ответ попадут
все столбцы таблицы, включая служебные и, для других моделей, секретные (у User это хэш пароля,
если забыть $hidden). Ресурс даёт контроль над типами (price как число, is_active как true/false),
вложенными объектами (category с id и name), а структура ответа не ломается при изменении
таблицы. К тому же `Product::all()` выгружает всю таблицу без пагинации.

**5. Как работает sometimes и почему один Form Request подходит и для PUT, и для PATCH?**
`sometimes` означает «проверять поле, только если оно есть в запросе». В ProductApiRequest
переменная `$required` равна `'sometimes'` для PATCH и `'required'` для PUT и POST. Так одни и те
же правила (типы, min/max, unique, regex) применяются в обоих случаях, а разница только в
обязательности: PATCH проверяет присланные поля, PUT и POST требуют все.

**6. Что такое идемпотентность? Какие запросы идемпотентны?**
Запрос идемпотентен, если повторное выполнение даёт то же состояние сервера, что и однократное.
У меня идемпотентны: GET /products и /products/{id} (ничего не меняют), PUT /products/{id}
(повторная замена теми же данными даёт тот же результат), DELETE /products/{id} (после первого
вызова записи нет, повторный вернёт 404, но состояние БД то же). PATCH с абсолютным значением
`{"price": 59990}` у меня тоже идемпотентен. POST /products не идемпотентен: каждый вызов
пытается создать новую запись (второй с тем же sku получает 422).

**7. Зачем маршрутам API префикс имён name('api.')? Что сломается без него?**
`apiResource('products')` и `resource('products')` из ЛПР 19 генерируют одинаковые имена:
products.index, products.store, products.update, products.destroy. Без префикса имена
совпадут, и `route('products.index')` в Blade-шаблонах вернёт адрес того маршрута, что
зарегистрирован последним, то есть /api/products вместо /products. Меню и редиректы веб-части
поведут в API. С префиксом имена API: api.products.index и т. д., а в контроллере для заголовка
Location я использую `route('api.products.show', $product)`.

## 7. Задания повышенного уровня ⭐

1. **Статистика** `GET /api/products-stats` (STAT = avg по полю price):
   ```json
   {"success":true,"data":{"aggregate":"avg","field":"price","products_count":16,"avg_price":33701.86,
    "by_category":[{"id":3,"name":"Игрушки","products_count":6,"avg_price":35687.85},
                   {"id":2,"name":"Канцелярия","products_count":3,"avg_price":31975.15},
                   {"id":4,"name":"Красота и здоровье","products_count":5,"avg_price":26004.34},
                   {"id":1,"name":"Обувь","products_count":2,"avg_price":49577.73}]},
    "meta":{"student":"volkov","lesson":"K9-SWAT"}}
   ```
   По категориям считается через `Category::withCount('products')->withAvg('products', 'price')`.
   Маршрут объявлен до apiResource.
2. **Журнал запросов:** middleware LogApiRequest после `$next($request)` пишет в таблицу
   api_logs метод, путь, код ответа, время выполнения в мс и IP, а также добавляет заголовок
   `X-Student: volkov`. Подключено в `bootstrap/app.php` через `$middleware->api(prepend: ...)`.
   ```
   id  method  path                 status  duration_ms  ip
   1   POST    /api/products        401     8            127.0.0.1
   2   POST    /api/login           401     207          127.0.0.1
   3   POST    /api/login           200     177          127.0.0.1
   4   GET     /api/products-stats  200     2            127.0.0.1
   ```
3. **Аутентификация Sanctum:** трейт HasApiTokens у модели User, `POST /api/login` выдаёт токен
   (`createToken('postman')->plainTextToken`). POST, PUT, PATCH, DELETE для products и logout
   находятся в группе `auth:sanctum`, чтение открыто. Ответ без токена:
   `{"success":false,"error":{"code":401,"message":"Требуется авторизация: передайте токен Bearer"}}`.
   В коллекции авторизация Bearer Token `{{token}}` задана на уровне коллекции, токен сохраняет
   запрос 0. Тестовый пользователь создаётся сидером (`volkov@example.com`, пароль из UserFactory).

## 8. Листинги
