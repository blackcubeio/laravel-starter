# Blackcube Demo — Laravel

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Laravel. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## What this is

A **starter** — a point of departure, not a framework to follow.

Blackcube gives you **content**: structured entities ([dcore](https://github.com/blackcubeio/dcore)) and routing that
hands each public URL to your code ([ssr](https://github.com/blackcubeio/ssr)). It ships no theme and no templates.
This is not WordPress.

Everything under `app/` and `resources/views/` — handlers, helpers, views — is just **one example** of how to render
that content, here to get you running. **Modify it, replace it, or throw it away** and build the site you need. There
is no required structure and no rendering model to respect: the content comes from Blackcube, every choice about how
to display it is yours.

## What's included

Example handlers, ready to adapt or replace:

| Handler               | Route           | Role                                                     |
|-----------------------|-----------------|----------------------------------------------------------|
| `LandingHandler`      | `landing`       | landing page                                             |
| `PageHandler`         | `page`          | page with a sidebar, previous/next and table of contents |
| `ContactHandler`      | `contact`       | page with the contact form, shown and not processed      |
| `NotFoundHandler`     | `not-found`     | 404 error page                                           |
| `ServerErrorHandler`  | `server-error`  | 5xx error page                                           |
| `RedirectLangHandler` | `redirect-lang` | language redirect at the root (`/` -> `/fr`)             |

Alongside them: the Blade views (`resources/views`), the helpers (`app/Helpers`) and the stylesheet
(`public/css/app.css`). All of it is a starting point — keep what fits, change the rest.

The pages are the ones of the [Yii starter](https://github.com/blackcubeio/starter), on the same database; the
markup and the stylesheet are this starter's.

## Related starters

This starter exists on five technologies, on the same database and the same content:

| Starter | |
|---|---|
| [Yii](https://github.com/blackcubeio/starter) | PHP, Yii3, PHP views. It creates the tables, imports the sample content and carries the admin panel |
| [Slim](https://github.com/blackcubeio/slim-starter) | PHP, Slim 4, Twig templates |
| [NestJS](https://github.com/blackcubeio/nestjs-starter) | Node.js, NestJS, Eta views |
| [Rust](https://github.com/blackcubeio/rust-starter) | Rust, axum, Sailfish templates |

## Requirements

- PHP 8.3+
- MySQL / MariaDB: the database of a Blackcube CMS, with its tables and its content
- Composer
- The files of the contents (images, icons)

## Installation

```sh
composer create-project blackcube/laravel-starter my-project
cd my-project
cp .env.example .env
php artisan key:generate
```

| Variable      | Role                                          |
|---------------|-----------------------------------------------|
| `APP_NAME`    | Name of the application                       |
| `APP_ENV`     | Environment of the application (`local`)      |
| `APP_KEY`     | Key of the application, set by `key:generate` |
| `APP_DEBUG`   | `true` details the errors                     |
| `DB_DRIVER`   | Driver of the database (`mysql`)              |
| `DB_HOST`     | Host of the database                          |
| `DB_PORT`     | Port of the database                          |
| `DB_DATABASE` | Name of the database                          |
| `DB_USER`     | User of the database                          |
| `DB_PASSWORD` | Password of the database                      |

This starter does not create the tables: they are the ones the migrations of `blackcube/dcore` create. The
[Yii starter](https://github.com/blackcubeio/starter) creates them and imports a sample content
(`php yii.php migrate:up`, `php yii.php app:seed`); this starter then reads the same database. The files of the
contents are read from `data/`: copy there the content of the `data/files` directory of the Yii starter.

## Build and run

```sh
php artisan serve
```

There is no front to build: the stylesheet is in the repository (`public/css/app.css`).

## Administration

The [dboard](https://github.com/blackcubeio/dboard) admin panel runs inside the application through
`blackcube/dboard-bridge`:

```sh
composer require blackcube/dboard-bridge
```

It is then served under `/dboard`, with the configuration of the `dboard/` directory. Its oauth2 keys are generated
on first use in `dboard/keys/`; to bring your own, drop `public.pem` and `private.pem` there before the first request.

## GraphQL

`POST /api/graphql` is answered by `blackcube/graphql`.

## Configuration

The CMS is mounted by `blackcube/ssr`: its service provider, the configuration of the application, the middleware.

### Service provider

`Blackcube\Ssr\Laravel\BlackcubeServiceProvider` registers all Blackcube bindings. Extend it in `app/Providers/`:

```php
namespace App\Providers;

use Blackcube\Ssr\Laravel\BlackcubeServiceProvider as BaseBlackcubeServiceProvider;

class BlackcubeServiceProvider extends BaseBlackcubeServiceProvider
{
}
```

Register in `bootstrap/providers.php`:

```php
return [
    App\Providers\BlackcubeServiceProvider::class,
];
```

### Config — `config/blackcube.php`

```php
return [
    'db' => [
        'dsn' => sprintf('%s:host=%s;dbname=%s;port=%d',
            env('DB_DRIVER', 'mysql'),
            env('DB_HOST', 'localhost'),
            env('DB_DATABASE', ''),
            (int) env('DB_PORT', 3306),
        ),
        'user' => env('DB_USER'),
        'password' => env('DB_PASSWORD'),
    ],
    'ssr' => [
        'scanAttributes' => true,
        'scanAliases' => [app_path('Handlers')],
        'excludedPrefixes' => ['api/'],
        'xeo' => true,
        'mdAlternate' => true,
    ],
    'fileProvider' => [
        'filesystems' => [
            '@blfs' => ['type' => 'local', 'path' => base_path('data')],
            '@bltmp' => ['type' => 'local', 'path' => storage_path('tmp')],
        ],
        'defaultAlias' => '@blfs',
    ],
    'cacheFile' => [
        'cachePath' => public_path('assets'),
        'cacheUrl' => '/assets',
    ],
];
```

### Middleware — `bootstrap/app.php`

The SSR middleware is registered as global middleware (runs before routing):

```php
use Blackcube\Ssr\LaravelSsrRoutingMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(LaravelSsrRoutingMiddleware::class);
    })
    ->create();
```

## Layout

| Path              | Content                                                                 |
|-------------------|-------------------------------------------------------------------------|
| `app/Handlers`    | One handler per type of page, routed by `blackcube/ssr`                 |
| `app/Helpers`     | Mapping of the blocs to the views, navigation, language of the visitor  |
| `app/Providers`   | Service provider of the CMS                                             |
| `resources/views` | Blade views: layout, pages, widgets, partials                           |
| `config`          | Configuration of the application and of the CMS (`blackcube.php`)       |
| `bootstrap`       | Middleware and providers                                                |
| `routes`          | Routes that are not the CMS's: `/health`, the admin panel               |
| `dboard`          | Configuration of the admin panel                                        |
| `public`          | Entry point, stylesheet                                                 |
| `data`            | Files of the contents                                                   |

## Writing a handler

A handler is a class whose method answers a route of the CMS: the type of a content names the route.

```php
class LandingHandler
{
    #[RoutingHandler(route: 'landing')]
    public function handle(Request $request, Content|Tag $element): Response
    {
        $locale = $element->getLanguageId() ?? ContentHelper::getLocale($request);
        $hero = BlocToView::convert($element);
        $blocs = BlocToView::convertAll($element->getBlocsQuery()->each());

        $response = response()->view('landing', [
            'element' => $element,
            'locale' => $locale,
            'hero' => $hero,
            'blocs' => $blocs,
            // navigation, translations, SEO
        ]);

        return ContentHelper::applyLocaleCookie($response, $locale);
    }
}
```

`#[RoutingHandler]` on the method, the injection of the element (`Content|Tag`) in its parameters and the SEO data in
the attributes of the request (`xeo`, `jsonLds`, `ogUrl`, `mdAlternateUrl`) are the contract of `blackcube/ssr`. The
handlers are the example: each one gives its view the hero, the blocs and the navigation `ContentHelper` reads.

### Error handlers

```php
class NotFoundHandler
{
    #[RoutingHandler(route: 'not-found', errorCode: 404)]
    public function handle(Request $request, Content|Tag $element): Response { /* … */ }
}

class ServerErrorHandler
{
    #[RoutingHandler(route: 'server-error', errorCodesRange: [500, 599])]
    public function handle(Request $request, Content|Tag $element): Response { /* … */ }
}
```

`NotFoundHandler` and `ServerErrorHandler` are declared with their views; `blackcube/ssr` hands an error to such
handlers under Yii only, so an unknown url gets the error page of Laravel.

## Writing a widget

A bloc has no class here: `BlocToView` names it by its schema, in lower case, and the page includes the view of that
name.

```php
$hero = BlocToView::convert($element);            // ['type' => 'hero', 'elastic' => [...]]
$blocs = BlocToView::convertAll($element->getBlocsQuery()->each());
```

```blade
@foreach ($blocs as $bloc)
    @include('widgets.'.$bloc['type'], array_merge($bloc, ['locale' => $locale ?? 'en']))
@endforeach
```

Consecutive blocs of the same schema that carry the `group` flag are given together to the view of the plural name
(`features`, `faqs`, `images`, `stats`). A new bloc is a new view in `resources/views/widgets`.

## Writing a view

The views are [Blade](https://laravel.com/docs/blade) views. The view of a widget reads the values of its bloc on
`$elastic`:

```blade
@php $ctaUrl = \App\Helpers\ContentHelper::resolveRoute($elastic['route'] ?? '') ?? ($elastic['url'] ?? null); @endphp
<div>
@if (!empty($elastic['title']))
    <h2>{{ $elastic['title'] }}</h2>
@endif
@if (!empty($elastic['label']))
    <a href="{{ $ctaUrl ?? '#' }}">{{ $elastic['label'] }}</a>
@endif
</div>
```

- `{{ $value }}` is encoded; `{!! \Blackcube\Ssr\Helpers\Quill::cleanHtml($html) !!}` writes a rich text, cleaned by
  `Quill` of `blackcube/ssr`.
- `ContentHelper::resolveRoute($route)` gives the url of a link to a content; `CacheFile` of `blackcube/fileprovider`
  the url of an image at a width and an inline SVG.
- The view of a group reads its blocs on `$elastics`.
- The pages extend `layout` and include `partials.header` and `partials.footer`.

## Special routes

Answered by `blackcube/ssr`, no code needed:

| Route | Content-Type | Source |
|---|---|---|
| `/sitemap.xml` | `application/xml` | Active CMS slugs with sitemap metadata |
| `/robots.txt` | `text/plain` | GlobalXeo "Robots" entry |
| `/llms.txt` | `text/plain` | LlmMenu navigation tree |
| `/llms-full.txt` | `text/plain` | LlmMenu tree with full markdown content |
| `/{slug}.md` | `text/markdown` | Markdown export of any CMS page |
| Redirects | 301/302 | Slugs with a target URL |

## Stack

- [blackcube/dcore](https://github.com/blackcubeio/dcore) — data layer (entities, slugs, SEO)
- [blackcube/ssr](https://github.com/blackcubeio/ssr) — server-side routing and rendering
- [blackcube/graphql](https://github.com/blackcubeio/graphql) — GraphQL endpoint
- [laravel/framework](https://github.com/laravel/framework) — Laravel framework

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

## Author

Philippe Gaultier <philippe@blackcube.io>
