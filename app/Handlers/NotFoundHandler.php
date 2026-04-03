<?php

declare(strict_types=1);

namespace App\Handlers;

use App\Helpers\BlocToView;
use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class NotFoundHandler
{
    #[RoutingHandler(route: 'not-found', errorCode: 404)]
    public function handle(Request $request, Content|Tag $element): Response
    {
        $hero = BlocToView::convert($element);
        $blocs = BlocToView::convertAll($element->getBlocsQuery()->each());

        return response()->view('not-found', [
            'element' => $element,
            'hero' => $hero,
            'blocs' => $blocs,
            'path' => $request->getPathInfo(),
            'xeo' => $request->attributes->get('xeo'),
            'jsonLds' => $request->attributes->get('jsonLds', []),
            'ogUrl' => $request->attributes->get('ogUrl'),
            'mdAlternateUrl' => $request->attributes->get('mdAlternateUrl'),
        ], 404);
    }
}
