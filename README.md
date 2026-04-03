# Blackcube Demo — Laravel

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Laravel. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## Requirements

- PHP 8.2+
- MySQL / MariaDB
- Composer

## Installation

```bash
composer create-project blackcube/demo-laravel my-project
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

Start the dev server:

```bash
php artisan serve
```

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

final class BlackcubeServiceProvider extends BaseBlackcubeServiceProvider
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
        'driver' => env('DB_DRIVER', 'mysql'),
        'host' => env('DB_HOST', 'localhost'),
        'port' => (int) env('DB_PORT', 3306),
        'database' => env('DB_DATABASE'),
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

A handler renders CMS content. The SSR middleware resolves the handler via the Type's `handler` field: a Type with `handler: 'article'` dispatches to the class carrying `#[RoutingHandler(route: 'article')]`.

Place handler classes in `app/Handlers/`. The attribute goes on the **method**, and CMS entities are **method parameters** (not constructor):

```php
final class ArticleHandler
{
    #[RoutingHandler(route: 'article')]
    public function handle(Request $request, Content|Tag $element): Response
    {
        // $element is the Content or Tag resolved from the slug
        // Xeo data via $request->attributes->get('xeo'), 'jsonLds', 'ogUrl', 'mdAlternateUrl'
    }
}
```

### Error handlers

```php
final class NotFoundHandler
{
    #[RoutingHandler(route: 'not-found', errorCode: 404)]
    public function handle(Request $request, Content|Tag $element): Response { }
}

final class ServerErrorHandler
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
