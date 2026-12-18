# Отчёт по лабораторно-практической работе № 18

**Тема:** Основы разработки backend-приложения на Laravel
**Дисциплина:** Web-программирование

## 1. Карточка персональных параметров

| | | | |
|---|---|---|---|
| ФИО: Волков Кирилл | Группа: П 24-68б | N = 4 | V = 4 |
| SLUG = volkov | PORT = 8104 | ITEMS = 6 | CODE_L = 2, CODE_D = 2 |
| DB = lpr_volkov | PER_PAGE = 3 | MIN_LEN = 3 | STR_LEN = 112 |
| SEED = 16 | PARENTS = 4 | ON_DELETE = restrict | SORT = сначала новые |
| FORMAT = A | STAT = avg | Код занятия: U5-WGTH | |

Расчёт: V = ((4 − 1) mod 30) + 1 = 4; PORT = 8100 + 4 = 8104; ITEMS = 5 + (4 mod 3) = 6;
CODE_L = 2 + (4 mod 2) = 2; CODE_D = 2 + (4 mod 4) = 2 (код записи вида EL-01);
PER_PAGE = 3 + (4 mod 4) = 3; MIN_LEN = 2 + (4 mod 3) = 3; STR_LEN = 100 + 3·4 = 112;
SEED = 12 + 4 = 16; PARENTS = 3 + (4 mod 3) = 4; N чётный → ON_DELETE = restrict, SORT = сначала новые;
FORMAT: 4 mod 3 = 1 → A; STAT: 4 mod 4 = 0 → avg.

**Вариант 4. Интернет-магазин.** Родитель: Category (name, slug). Основная сущность: Product
(name str(150), sku str(20), price dec, stock int, is_active bool). M:N: Tag.

## 2. Лист контрольных точек

| КТ | Что показано | Время | Подпись преподавателя |
|---|---|---|---|
| 18.1 | Каталог товаров с подвалом и кодом занятия | | |
| 18.2 | Работа формы обратной связи, назначение @csrf | | |

## 3. Окружение

```
$ php -v
PHP 8.6.1 (cli) (built: Dec 15 2026 17:21:45) (NTS)
$ composer -V
Composer version 2.11.4 2026-12-09 16:36:26
$ git --version
git version 2.54.0 (Apple Git-157)
```

Проект: `~/Documents/lpr-volkov`, создан командой `composer create-project laravel/laravel lpr-volkov`,
запускается командой `php artisan serve --port=8104`.

## 4. Наблюдения

### Наблюдение 1. php artisan about и route:list

```
$ php artisan about --only=environment
 Application Name .. LPR volkov
 Laravel Version .. 13.48.0
 PHP Version .. 8.6.1
 Composer Version .. 2.11.4
 Environment .. local
 Debug Mode .. ENABLED
 URL .. 127.0.0.1:8104
 Locale .. ru
```

- Точная версия Laravel: **13.48.0**.
- Первые 8 символов APP_KEY (после `base64:`): **S9ynwJcJ**.
- Сразу после установки `route:list` показал 4 маршрута: `GET /` (welcome), `GET storage/{path}`,
  `PUT storage/{path}` и `GET up`. Маршрут `/up` объявлен не в web.php, а в `bootstrap/app.php`
  параметром `health: '/up'` метода `withRouting()`: это проверка «жив ли сервер».
  Маршруты `storage/{path}` добавляет сам фреймворк для локального диска (выдача файлов из storage).
- После выполнения всей работы маршрутов 12:

```
$ php artisan route:list
 GET|HEAD  / ........................................ routes/web.php:7
 GET|HEAD  catalog ................ catalog.index › CatalogController@index
 GET|HEAD  catalog/category/{category?} catalog.category › CatalogController@byCategory
 GET|HEAD  catalog/code/{code} ...... catalog.code › CatalogController@byCode
 GET|HEAD  catalog/stats .......... catalog.stats › CatalogController@stats
 GET|HEAD  catalog/{id} ............. catalog.show › CatalogController@show
 GET|HEAD  feedback ......... feedback.form › PageController@feedbackForm
 POST      feedback ......... feedback.send › PageController@feedbackSend
 GET|HEAD  hello/{name?} ................................ routes/web.php:21
 GET|HEAD  storage/{path} ........................................ storage.local
 PUT       storage/{path} ................................. storage.local.upload
 GET|HEAD  up .......................................... Illuminate\Foundation

 Showing [12] routes
```

### Наблюдение 2. Маршрут /hello

| Запрос | Код ответа | Текст |
|---|---|---|
| `/hello` | 200 | Привет, гость! |
| `/hello/Kirill` | 200 | Привет, Kirill! |
| `/hello/Кирилл` (с `whereAlpha`) | 404 | страница 404 |

Почему кириллица даёт 404: `whereAlpha('name')` подставляет регулярное выражение `[a-zA-Z]+`,
то есть только латинские буквы. Строка «Кирилл» под него не подходит, маршрут не совпадает
ни с одним из объявленных, и Laravel возвращает 404.

Исправление: класс `\p{L}` означает «любая буква любого алфавита» (Laravel компилирует маршруты
с поддержкой UTF-8):

```php
Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "Привет, {$name}!";
})->where('name', '\p{L}+');
```

После исправления: `/hello/Кирилл` → 200, «Привет, Кирилл!»; `/hello/k1` → 404 (цифра не буква).

### Наблюдение 3. Каталог

| Запрос | Код ответа | Что показано |
|---|---|---|
| `/catalog?q=пыл` | 200 | одна строка: «Робот-пылесос Xiaomi S10» |
| `/catalog/6` | 200 | карточка «Умные часы Amazfit Bip 5» со всеми полями |
| `/catalog/7` | 404 | страница 404: записи с id = 7 нет, сработал `abort_if` |
| `/catalog/abc` | 404 | страница 404: не совпал ни один маршрут |
| `/catalog/code/BT-01` | 200 | карточка «Чайник электрический Polaris» |
| `/catalog/code/bt-01` | 404 | страница 404: строчные буквы не проходят `[A-Z]{2}-[0-9]{2}` |

Почему `/catalog/abc` даёт 404, хотя в контроллере нет проверки на буквы: проверка делается
раньше, на уровне маршрутизатора. У маршрута `/catalog/{id}` стоит `whereNumber('id')`, то есть
`{id}` должен состоять из цифр. «abc» не подходит, маршрут не выбирается, другие маршруты тоже
не подходят, поэтому до контроллера запрос не доходит и возвращается 404.

### Наблюдение 4. POST-форма

1. После отправки формы на вкладке Network (с Preserve log) два запроса:
   `POST /feedback` → **302 Found** и `GET /feedback` → **200 OK**. Их два, потому что контроллер
   на POST не отдаёт страницу, а возвращает `redirect()`: браузер получает 302 с заголовком
   `Location: http://127.0.0.1:8104/feedback` и сам делает новый GET-запрос. Сообщение передаётся
   через сессию (`with('status', ...)`) и показывается один раз.
2. Без `@csrf` форма возвращает **419 Page Expired**. В исходном коде страницы `@csrf` превращается
   в скрытое поле:
   `<input type="hidden" name="_token" value="(40 случайных символов)" autocomplete="off">`.
3. Текст `<b>жирный</b>` выводится как есть, с угловыми скобками, а не жирным шрифтом:
   «Спасибо, Кирилл! Сообщение получено: &lt;b&gt;жирный&lt;/b&gt;». Конструкция `{{ }}` пропускает
   значение через `htmlspecialchars()`, и `<` превращается в `&lt;`, `>` в `&gt;`.
   Это защита от XSS: пользователь не может внедрить свой HTML или скрипт в страницу.

## 5. Журнал ошибок

**Ошибка 1. `command not found: php`.**
При первой попытке выполнить `php -v` терминал ответил `(eval):1: command not found: php`.
Причина: на компьютере не был установлен PHP (и Composer), поэтому команда не найдена в PATH.
Исправление: установил их через Homebrew командой `brew install php composer`, после чего
`php -v` показал PHP 8.6.1.

**Ошибка 2. 404 на `/hello/Кирилл`.**
Маршрут с `whereAlpha('name')` вернул 404 для имени на кириллице. Причина: `whereAlpha` разрешает
только латинские буквы `[a-zA-Z]`. Исправление: заменил ограничение на `where('name', '\p{L}+')`.

**Ошибка 3. 500 TypeError без `whereNumber('id')`.**
Временно убрал `whereNumber('id')` у маршрута `/catalog/{id}` и открыл `/catalog/abc`. Ответ: 500,
в `storage/logs/laravel.log`:
`TypeError: App\Http\Controllers\CatalogController::show(): Argument #1 ($id) must be of type int, string given`.
Причина: маршрут стал принимать любую строку, Laravel передал «abc» в метод `show(int $id)`,
а «abc» нельзя привести к int. Исправление: вернул `->whereNumber('id')`, снова 404.

**Ошибка 4. `Failed to listen on 127.0.0.1:8104 (reason: Address already in use)`.**
Попытался второй раз запустить `php artisan serve --port=8104`, а первый сервер ещё работал
(после изменения .env он сам перезапустился). Порт 8104 уже занят. Исправление: не запускать
второй экземпляр, работать с уже запущенным сервером (или остановить первый Ctrl+C).

## 6. Скриншоты

Скриншоты делаются на занятии с актуальным кодом занятия в `LAB_CODE` (видны адресная строка
с портом 8104, подвал с фамилией и кодом занятия, часы):

1. Каталог `/catalog`.
2. Карточка товара `/catalog/3`.
3. Фильтр по категории `/catalog/category/Электроника`.
4. Форма обратной связи с сообщением после отправки `/feedback`.
5. Задания ⭐: `/catalog/stats`, `/catalog/category`, своя страница 404 (`/catalog/abc`).

## 7. Ответы на контрольные вопросы

**1. Путь запроса GET /catalog/2.**
Веб-сервер (`php artisan serve`) передаёт запрос в `public/index.php` → загружается
`vendor/autoload.php` и `bootstrap/app.php` (создаётся приложение, подключаются маршруты и
промежуточное ПО) → HTTP-ядро пропускает запрос через middleware группы `web` (сессия, cookie,
проверка CSRF) → маршрутизатор ищет совпадение в `routes/web.php`: префикс `catalog`, маршрут
`/{id}` с `whereNumber('id')`, имя `catalog.show` → вызывается
`app/Http/Controllers/CatalogController.php`, метод `show(2)`: берёт массив `products()`,
находит запись с id = 2 → `view('catalog.show', ...)` рендерит
`resources/views/catalog/show.blade.php`, который наследует `resources/views/layouts/app.blade.php`
(подвал берёт данные из `config/lab.php`, а тот из `.env`) → готовый HTML уходит браузеру с кодом 200.

**2. Почему .env не хранится в Git? Для чего .env.example?**
В `.env` лежат настройки конкретной машины и секреты: APP_KEY, пароли к базе данных, ключи
сервисов. Если залить их в репозиторий, их увидят все, у кого есть доступ к нему. Кроме того,
у каждого разработчика и на сервере значения свои. Поэтому `.env` указан в `.gitignore`.
`.env.example` хранится в Git как шаблон: в нём перечислены все нужные переменные без секретных
значений. Новый участник делает `cp .env.example .env`, `php artisan key:generate` и заполняет своё.

**3. Чем config('lab.code') отличается от env('LAB_CODE')? Что изменится после config:cache?**
`env()` читает переменную окружения напрямую и должна использоваться только внутри файлов
`config/*.php`. `config('lab.code')` берёт значение из собранной конфигурации, которая уже
прочитала `.env`. После `php artisan config:cache` вся конфигурация сохраняется в
`bootstrap/cache/config.php`, а `.env` больше не загружается. Проверка:

```
$ php artisan config:cache
$ (в .env меняю LAB_CODE=TEST-CACHE)
config('lab.code') → U5-WGTH          (старое значение из кэша)
env('LAB_CODE')    → NULL             (.env при кэше не читается)
в подвале страницы → U5-WGTH
$ php artisan config:clear
config('lab.code') → TEST-CACHE       (новое значение из .env)
$ (возвращаю LAB_CODE=U5-WGTH)
```

То есть после кэширования изменения в `.env` не видны, пока не выполнить `config:clear`
(или снова `config:cache`), а `env()` вне конфигов возвращает null. Поэтому в коде используют `config()`.

**4. Чем отличаются $request->query('x') и $request->input('x')?**
`query('x')` берёт значение только из строки запроса (после `?` в адресе, например `?q=пыл`).
`input('x')` ищет и в теле запроса (данные POST-формы, JSON), и в строке запроса. В каталоге
используется `query()`, потому что поиск и сортировка передаются в адресе GET-запроса,
а в форме обратной связи `input()`, потому что данные приходят в теле POST.

**5. Почему после POST-формы возвращается redirect(), а не view()?**
Это шаблон Post/Redirect/Get. Если вернуть страницу прямо на POST, то при обновлении страницы
(F5) браузер повторно отправит форму, и данные обработаются второй раз (двойная заявка, двойной
заказ). После редиректа последний запрос в истории браузера обычный GET, обновление безопасно.
Сообщение об успехе передаётся через сессию `with()` и показывается один раз.

**6. Что такое CSRF-атака и как @csrf защищает?**
CSRF (межсайтовая подделка запроса): злоумышленник размещает на своём сайте форму или скрипт,
который отправляет POST на наш сайт. Браузер жертвы прикладывает к этому запросу её cookie
сессии, и сервер думает, что действие выполнил сам пользователь. `@csrf` вставляет в форму
скрытое поле `_token` со случайным токеном, привязанным к сессии. Middleware проверяет, что
токен из формы совпадает с токеном в сессии. Чужой сайт этот токен узнать не может, поэтому
его запрос отклоняется с кодом 419.

**7. Что будет, если убрать whereNumber('id') и открыть /catalog/abc?**
Проверил: ответ **500**, ошибка
`TypeError: CatalogController::show(): Argument #1 ($id) must be of type int, string given`.
Без ограничения маршрут `/catalog/{id}` принимает любую строку, и «abc» передаётся в метод,
который ждёт `int`. Кроме того, такой маршрут перехватывал бы и другие адреса вида
`/catalog/что-угодно`, если бы они были объявлены после него. С `whereNumber('id')` маршрут
просто не совпадает и возвращается корректный 404.

## 8. Задания повышенного уровня ⭐

1. `/catalog/stats`: количество товаров 6, средняя цена 9 433,25 ₽, минимальная 649,00 ₽,
   максимальная 21 990,00 ₽, всего на складе 185 шт. Маршрут объявлен до `/{id}`, а `/{id}`
   ограничен цифрами, поэтому конфликта нет.
2. `/catalog/category` без параметра выводит список категорий
   (`pluck('category')->unique()`): Бытовая техника, Книги, Электроника, со ссылками.
   Несуществующая категория даёт 404.
3. Своя страница 404 `resources/views/errors/404.blade.php` наследует макет и показывает
   запрошенный путь через `request()->path()`.

## 9. Листинги

### routes/web.php

```php
<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalog.index'));

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/category/{category?}', 'byCategory')->name('category');
    Route::get('/code/{code}', 'byCode')
        ->where('code', '[A-Z]{2}-[0-9]{2}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "Привет, {$name}!";
})->where('name', '\p{L}+');
```

### config/lab.php

```php
<?php

return [
    'student' => env('LAB_STUDENT', 'Не указан'),
    'slug'    => env('LAB_SLUG', 'unknown'),
    'group'   => env('LAB_GROUP', ''),
    'number'  => (int) env('LAB_N', 0),
    'code'    => env('LAB_CODE', '-'),
];
```

### app/Http/Controllers/CatalogController.php

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private const SORTS = ['name', 'price', 'stock'];

    private function products(): array
    {
        return [
            ['id' => 1, 'code' => 'EL-01', 'name' => 'Смартфон Redmi Note 13', 'category' => 'Электроника',
             'sku' => 'RDM-N13-128', 'price' => 21990.00, 'stock' => 15, 'is_active' => true],
            ['id' => 2, 'code' => 'BT-01', 'name' => 'Чайник электрический Polaris', 'category' => 'Бытовая техника',
             'sku' => 'PWK-1725', 'price' => 2490.50, 'stock' => 40, 'is_active' => true],
            ['id' => 3, 'code' => 'EL-02', 'name' => 'Наушники беспроводные JBL Tune 520', 'category' => 'Электроника',
             'sku' => 'JBL-T520-BLK', 'price' => 4990.00, 'stock' => 0, 'is_active' => false],
            ['id' => 4, 'code' => 'KN-01', 'name' => 'Книга «Мастер и Маргарита»', 'category' => 'Книги',
             'sku' => 'BK-978517090', 'price' => 649.00, 'stock' => 120, 'is_active' => true],
            ['id' => 5, 'code' => 'BT-02', 'name' => 'Робот-пылесос Xiaomi S10', 'category' => 'Бытовая техника',
             'sku' => 'XM-RVC-S10', 'price' => 18990.00, 'stock' => 7, 'is_active' => true],
            ['id' => 6, 'code' => 'EL-03', 'name' => 'Умные часы Amazfit Bip 5', 'category' => 'Электроника',
             'sku' => 'AMZ-BIP5-GRY', 'price' => 7490.00, 'stock' => 3, 'is_active' => true],
        ];
    }

    public function index(Request $request)
    {
        $products = collect($this->products());

        $search = $request->query('q');
        if ($search) {
            $products = $products->filter(fn ($p) => mb_stripos($p['name'], $search) !== false);
        }

        $sort = $request->query('sort', 'name');
        if (in_array($sort, self::SORTS)) {
            $products = $products->sortBy($sort);
        }

        return view('catalog.index', [
            'title'    => 'Каталог товаров',
            'products' => $products,
            'search'   => $search,
            'sort'     => $sort,
        ]);
    }

    public function show(int $id)
    {
        $product = collect($this->products())->firstWhere('id', $id);
        abort_if(! $product, 404);

        return view('catalog.show', ['title' => $product['name'], 'product' => $product]);
    }

    public function byCode(string $code)
    {
        $product = collect($this->products())->firstWhere('code', $code);
        abort_if(! $product, 404);

        return view('catalog.show', ['title' => $product['name'], 'product' => $product]);
    }

    public function byCategory(?string $category = null)
    {
        $products = collect($this->products());

        if (! $category) {
            return view('catalog.categories', [
                'title'      => 'Категории',
                'categories' => $products->pluck('category')->unique()->sort()->values(),
            ]);
        }

        $products = $products->where('category', $category);
        abort_if($products->isEmpty(), 404);

        return view('catalog.index', [
            'title'    => "Категория: {$category}",
            'products' => $products,
            'search'   => null,
            'sort'     => 'name',
        ]);
    }

    public function stats()
    {
        $products = collect($this->products());

        return view('catalog.stats', [
            'title' => 'Статистика каталога',
            'count' => $products->count(),
            'avg'   => $products->avg('price'),
            'min'   => $products->min('price'),
            'max'   => $products->max('price'),
            'stock' => $products->sum('stock'),
        ]);
    }
}
```

### app/Http/Controllers/PageController.php

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback', ['title' => 'Обратная связь']);
    }

    public function feedbackSend(Request $request)
    {
        $name    = $request->input('name') ?: 'Аноним';
        $message = $request->input('message');

        return redirect()
            ->route('feedback.form')
            ->with('status', "Спасибо, {$name}! Сообщение получено: {$message}");
    }
}
```

### resources/views/layouts/app.blade.php

```blade
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Без названия' }} - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand bg-dark navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('catalog.index') }}">{{ config('app.name') }}</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('catalog.index') }}">Каталог</a>
                <a class="nav-link" href="{{ route('catalog.category') }}">Категории</a>
                <a class="nav-link" href="{{ route('feedback.form') }}">Обратная связь</a>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-light border-top py-3 mt-4">
        <div class="container small text-muted">
            {{ config('lab.student') }} ({{ config('lab.group') }}, N = {{ config('lab.number') }})
            · код занятия: <strong>{{ config('lab.code') }}</strong>
            · {{ now()->format('d.m.Y H:i:s') }}
        </div>
    </footer>
</body>
</html>
```

### resources/views/catalog/index.blade.php

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Название товара...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="price" @selected($sort === 'price')>По цене</option>
                <option value="stock" @selected($sort === 'stock')>По остатку</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table align-middle">
        <tr>
            <th>№</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th></th>
        </tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('catalog.show', ['id' => $product['id']]) }}">{{ $product['name'] }}</a></td>
                <td><a href="{{ route('catalog.category', $product['category']) }}">{{ $product['category'] }}</a></td>
                <td>{{ number_format($product['price'], 2, ',', ' ') }} ₽</td>
                <td>{{ $product['stock'] }} шт.</td>
                <td>
                    @if ($product['is_active'])
                        <span class="badge bg-success">В продаже</span>
                    @else
                        <span class="badge bg-secondary">Снят с продажи</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>
@endsection
```

### resources/views/catalog/show.blade.php

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $product['name'] }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Код</dt>
        <dd class="col-sm-9">{{ $product['code'] }}</dd>
        <dt class="col-sm-3">Артикул (SKU)</dt>
        <dd class="col-sm-9">{{ $product['sku'] }}</dd>
        <dt class="col-sm-3">Категория</dt>
        <dd class="col-sm-9">
            <a href="{{ route('catalog.category', $product['category']) }}">{{ $product['category'] }}</a>
        </dd>
        <dt class="col-sm-3">Цена</dt>
        <dd class="col-sm-9">{{ number_format($product['price'], 2, ',', ' ') }} ₽</dd>
        <dt class="col-sm-3">Остаток на складе</dt>
        <dd class="col-sm-9">{{ $product['stock'] }} шт.</dd>
        <dt class="col-sm-3">Статус</dt>
        <dd class="col-sm-9">
            @if ($product['is_active'])
                <span class="badge bg-success">В продаже</span>
            @else
                <span class="badge bg-secondary">Снят с продажи</span>
            @endif
        </dd>
    </dl>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
```

### resources/views/catalog/categories.blade.php

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <ul class="list-group col-md-6">
        @foreach ($categories as $category)
            <li class="list-group-item">
                <a href="{{ route('catalog.category', $category) }}">{{ $category }}</a>
            </li>
        @endforeach
    </ul>
@endsection
```

### resources/views/catalog/stats.blade.php

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <table class="table col-md-6 w-auto">
        <tr><th>Количество товаров</th><td>{{ $count }}</td></tr>
        <tr><th>Средняя цена</th><td>{{ number_format($avg, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Минимальная цена</th><td>{{ number_format($min, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Максимальная цена</th><td>{{ number_format($max, 2, ',', ' ') }} ₽</td></tr>
        <tr><th>Всего единиц на складе</th><td>{{ $stock }} шт.</td></tr>
    </table>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
```

### resources/views/feedback.blade.php

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="POST" action="{{ route('feedback.send') }}" class="col-md-6">
        @csrf
        <input type="text" name="name" class="form-control mb-2" placeholder="Имя">
        <textarea name="message" class="form-control mb-2" rows="3" placeholder="Сообщение"></textarea>
        <button class="btn btn-primary">Отправить</button>
    </form>
@endsection
```

### resources/views/errors/404.blade.php

```blade
@extends('layouts.app', ['title' => 'Страница не найдена'])

@section('content')
    <h1>404: страница не найдена</h1>
    <p>Запрошенный адрес <code>/{{ request()->path() }}</code> не существует.</p>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
```

### .env (фрагмент)

```
APP_NAME="LPR volkov"
APP_URL=http://127.0.0.1:8104
APP_TIMEZONE=Asia/Almaty
APP_LOCALE=ru

LAB_STUDENT="Волков Кирилл"
LAB_SLUG=volkov
LAB_GROUP="П 24-68б"
LAB_N=4
LAB_CODE=U5-WGTH
```

## 10. История коммитов

Файл [git-log-lpr18.txt](git-log-lpr18.txt).
