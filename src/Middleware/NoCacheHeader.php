<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class NoCacheHeader implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);
        $mediaType = trim(explode(';', $response->getHeaderLine('Content-Type'), 2)[0]);
        if (strcasecmp($mediaType, 'text/html') !== 0) {
            return $response;
        }

        // Keep Firefox from restoring pages with stale CSRF tokens.
        return $response->withAddedHeader('Cache-Control', 'no-store');
    }
}
