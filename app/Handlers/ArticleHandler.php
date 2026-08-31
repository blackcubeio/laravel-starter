<?php

declare(strict_types=1);

/**
 * ArticleHandler.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace App\Handlers;

use App\Helpers\BlocToView;
use App\Helpers\ContentHelper;
use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ArticleHandler
{
    #[RoutingHandler(route: 'article')]
    public function handle(Request $request, Content|Tag $element): Response
    {
        $locale = $element->getLanguageId() ?? ContentHelper::getLocale($request);
        $hero = BlocToView::convert($element);
        $blocs = BlocToView::convertAll($element->getBlocsQuery()->each());

        $response = response()->view('article', [
            'element' => $element,
            'locale' => $locale,
            'hero' => $hero,
            'blocs' => $blocs,
            'homeUrl' => ContentHelper::getHomeUrl($locale),
            'navItems' => ContentHelper::getNavItems($locale),
            'footerGroups' => ContentHelper::getFooterGroups($locale),
            'sidebarGroups' => ContentHelper::getSidebarGroups($locale),
            'translations' => ContentHelper::getTranslations($element),
            'prevNext' => ContentHelper::getPrevNext($element),
            'xeo' => $request->attributes->get('xeo'),
            'jsonLds' => $request->attributes->get('jsonLds', []),
            'ogUrl' => $request->attributes->get('ogUrl'),
            'mdAlternateUrl' => $request->attributes->get('mdAlternateUrl'),
        ]);

        return ContentHelper::applyLocaleCookie($response, $locale);
    }
}
