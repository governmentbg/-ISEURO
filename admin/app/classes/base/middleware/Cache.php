<?php

declare(strict_types=1);

namespace base\middleware;

use vakata\http\Request;
use vakata\http\Response;
use vakata\cache\CacheInterface;
use Laminas\Diactoros\Response\Serializer as ResponseSerializer;

class Cache
{
    protected CacheInterface $cache;
    protected int $ttl;

    public function __construct(CacheInterface $cache, int $ttl = 60)
    {
        $this->cache = $cache;
        $this->ttl = $ttl;
    }
    /**
     * @param Request $req
     * @param callable(Request):Response $next
     * @return Response
     */
    public function __invoke(Request $req, callable $next): Response
    {
        $cacheable = in_array($req->getMethod(), ['GET', 'HEAD', 'OPTIONS', 'TRACE']);
        if (!$cacheable) {
            return $next($req);
        }
        $key = md5($req->getMethod() . ' ' . $req->getUrl()->getRealPath());
        if ($cached = $this->cache->get($key)) {
            $tmp = ResponseSerializer::fromString($cached)->withHeader('X-Cache-Hit', $key);
            return new Response(
                $tmp->getStatusCode(),
                (string)$tmp->getBody(),
                $tmp->getHeaders()
            );
        }
        $res = $next($req);
        if (!$res->hasHeader('X-No-Cache') && $res->getStatusCode() === 200) {
            $this->cache->set(
                $key,
                ResponseSerializer::toString($res),
                $res->hasHeader('X-Cache-For') ?
                    (int)$res->getHeaderLine('X-Cache-For') :
                    $this->ttl
            );
        }
        return $res
            ->withoutHeader('X-Cache-For')
            ->withoutHeader('X-No-Cache');
    }
}
