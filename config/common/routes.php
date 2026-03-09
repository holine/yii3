<?php

declare(strict_types=1);

use Common\Middlewares\Response;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Yiisoft\Router\Route;


return [
    Route::methods([$_SERVER['REQUEST_METHOD']], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))->action(function (
        Response $response,
        ServerRequestInterface $request,
        ContainerInterface $container
    ): ResponseInterface {
        $segments = explode('/', trim($request->getUri()->getPath(), '/'));
        $controller = str_replace('-', '', ucwords(strlen($segments[0]) ? $segments[0] : 'index', '-'));
        $class = "App\\Controllers\\{$controller}Controller";

        if (class_exists($class)) {
            $action = str_replace('-', '', ucwords($segments[1] ?? 'index', '-'));
            $method = strtolower($request->getMethod()) . $action;
            if (!method_exists($class, $method)) {
                $method = 'action' . $action;
                if (!method_exists($class, $method)) {
                    throw new Exception("Action {$action} not found in controller {$controller}", 404);
                }
            }
        } else {
            throw new Exception("Controller {$class} not found", 404);
        }
        $controller = $container->get($class);
        $reflection = new ReflectionMethod($controller, $method);

        $args = [];

        $query = $request->getQueryParams();

        foreach ($reflection->getParameters() as $param) {

            $type = $param->getType();
            $name = $param->getName();

            if ($type) {
                $typeName = $type->getName();

                if ($typeName === ServerRequestInterface::class) {
                    $args[] = $request;
                    continue;
                }

                if ($container->has($typeName)) {
                    $args[] = $container->get($typeName);
                    continue;
                }
            }

            if (isset($query[$name])) {
                $args[] = $query[$name];
                continue;
            }

            if ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
                continue;
            }

            throw new Exception("Cannot resolve parameter $name", 500);
        }
        return $response->withData(call_user_func_array([$controller, $method], $args));
    }),
];
