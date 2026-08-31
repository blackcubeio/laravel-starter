<?php

declare(strict_types=1);

/**
 * RedirectLangHandler.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace App\Handlers;

use App\Helpers\ContentHelper;
use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RedirectLangHandler
{
    #[RoutingHandler(route: 'redirect-lang')]
    public function handle(Request $request, Content|Tag $element): Response
    {
        $locale = ContentHelper::getLocale($request);

        $child = $element->relativeQuery()
            ->children()
            ->andWhere(['languageId' => $locale])
            ->one();

        if ($child === null) {
            $child = $element->relativeQuery()
                ->children()
                ->one();
        }

        if ($child !== null) {
            $url = ContentHelper::resolveUrl($child);
            if ($url !== null) {
                return redirect($url, 302);
            }
        }

        abort(404);
    }
}
