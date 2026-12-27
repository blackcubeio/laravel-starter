# Blackcube Demo — Laravel

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Laravel. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## What this is

A **starter** — a point of departure, not a framework to follow.

Blackcube gives you **content**: structured entities ([dcore](https://github.com/blackcubeio/dcore)) and routing that hands each public URL to your code ([ssr](https://github.com/blackcubeio/ssr)). It ships no theme and no templates.

Everything under `app/` and `resources/views/` — handlers, helpers, Blade views — is just **one example** of how to render that content. **Modify it, replace it, or throw it away**: the content comes from Blackcube, every choice about how to display it is yours.

## What's included

| Handler | Route | Role |
|---|---|---|
| `LandingHandler` | `landing` | landing page |
| `PageHandler` | `page` | content page |
| `ContactHandler` | `contact` | contact page |
| `NotFoundHandler` | `not-found` | 404 error page |
| `ServerErrorHandler` | `server-error` | 5xx error page |
| `RedirectLangHandler` | `redirect-lang` | language redirect at the root (`/` -> `/fr`) |

The contact page shows its form; the form is not processed.

`NotFoundHandler` and `ServerErrorHandler` are declared with their views; `blackcube/ssr` hands an error to such handlers
under Yii only, so an unknown url gets the error page of Laravel.

## Requirements

- PHP 8.3+
- MySQL / MariaDB: the database of a Blackcube CMS, with its tables and its content
- Composer

## Installation

```bash
composer create-project blackcube/laravel-starter my-project
cd my-project
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:

```env
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=myapp
DB_USER=myapp
DB_PASSWORD=myapp
```

This starter does not create the tables: they are the ones the migrations of `blackcube/dcore` create. The
[Yii starter](https://github.com/blackcubeio/starter) creates them and imports a sample content (`php yii.php migrate:up`,
`php yii.php app:seed`); this starter then reads the same database. The files of the content (images, icons) are read
from `data/`: copy there the content of the `data/files` directory of the Yii starter.

Start the dev server:

```bash
php artisan serve
```

## Administration

The dboard admin panel runs inside the application through `blackcube/dboard-bridge`:

```bash
composer require blackcube/dboard-bridge
```

It is then served under `/dboard`, with the configuration of the `dboard/` directory. The oauth2 keys are generated on
first use in `dboard/keys/`; to bring your own, drop `public.pem` and `private.pem` there.

## GraphQL

`POST /api/graphql` is answered by `blackcube/graphql`.

## Stack

- [blackcube/dcore](https://github.com/blackcubeio/dcore) — data layer (entities, slugs, SEO)
- [blackcube/ssr](https://github.com/blackcubeio/ssr) — server-side routing and rendering
- [laravel/framework](https://github.com/laravel/framework) — Laravel framework

## Configuration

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

## Handlers

A handler renders CMS content. The SSR middleware resolves the handler via the Type's `handler` field: a Type with `handler: 'page'` dispatches to the class carrying `#[RoutingHandler(route: 'page')]`.

Place handler classes in `app/Handlers/`. The attribute goes on the **method**, and CMS entities are **method parameters** (not constructor):

```php
class PageHandler
{
    #[RoutingHandler(route: 'page')]
    public function handle(Request $request, Content|Tag $element): Response
    {
        // $element is the Content or Tag resolved from the slug
        // Xeo data via $request->attributes->get('xeo'), 'jsonLds', 'ogUrl', 'mdAlternateUrl'
    }
}
```

### Error handlers

```php
class NotFoundHandler
{
    #[RoutingHandler(route: 'not-found', errorCode: 404)]
    public function handle(Request $request, Content|Tag $element): Response { }
}

class ServerErrorHandler
{
    #[RoutingHandler(route: 'server-error', errorCodesRange: [500, 599])]
    public function handle(Request $request, Content|Tag $element): Response { }
}
```

## Special routes

Handled automatically by the SSR package — no code needed:

| Route | Content-Type | Source |
|---|---|---|
| `/sitemap.xml` | `application/xml` | Active CMS slugs with sitemap metadata |
| `/robots.txt` | `text/plain` | GlobalXeo "Robots" entry |
| `/llms.txt` | `text/plain` | LlmMenu navigation tree |
| `/llms-full.txt` | `text/plain` | LlmMenu tree with full markdown content |
| `/{slug}.md` | `text/markdown` | Markdown export of any CMS page |
| Redirects | 301/302 | Slugs with a target URL |

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

## Author

Philippe Gaultier <philippe@blackcube.io>
