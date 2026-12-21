<?php

namespace Tests\Unit\Middleware;

use App\Middleware\NoCacheHeader;
use Laminas\Diactoros\Response;
use Laminas\Diactoros\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class NoCacheHeaderTest extends TestCase
{
    public function testPreventsStorageOfHtmlPages(): void
    {
        $response = (new Response())->withHeader('Content-Type', 'Text/HTML; charset=utf-8');

        $this->assertSame('no-store', $this->process($response)->getHeaderLine('Cache-Control'));
    }

    public function testPreservesManifestCachePolicy(): void
    {
        $response = (new Response())
            ->withHeader('Content-Type', 'application/manifest+json')
            ->withHeader('Cache-Control', 'private, max-age=3600');

        $this->assertSame('private, max-age=3600', $this->process($response)->getHeaderLine('Cache-Control'));
    }

    public function testLeavesResponsesWithoutContentTypeUnchanged(): void
    {
        $response = new Response();

        $this->assertFalse($this->process($response)->hasHeader('Cache-Control'));
    }

    private function process(ResponseInterface $response): ResponseInterface
    {
        $handler = $this->createStub(RequestHandlerInterface::class);
        $handler->method('handle')->willReturn($response);

        return (new NoCacheHeader())->process(new ServerRequest(), $handler);
    }
}
