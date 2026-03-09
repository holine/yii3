<?php

namespace Common\Middlewares;

use HttpSoft\Message\StreamFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Server\MiddlewareInterface;
use Yiisoft\Http\Status;

class JsonResponse implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $data = [
            'code' => 0,
            'message' => 'success',
            'data' => null,
        ];

        $response = $handler->handle($request);
        if ($response instanceof Response) {
            if ($response->hasException()) {
                $exception = $response->getException();
                $data['code'] = $exception->getCode() ?: 500;
                $data['message'] = $exception->getMessage();
            } else {
                $data['data'] = $response->getData();
            }
        } else {
            $data['data'] = $response->getBody()->__toString();
        }

        return (new Response())->withBody((new StreamFactory())->createStream(json_encode($data, JSON_UNESCAPED_UNICODE)))
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(Status::OK);
    }
}
