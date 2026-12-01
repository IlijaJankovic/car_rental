<?php

//From book : "(2016) Learning PHP 7 - Antonio Lopez"

namespace App\Core;

use App\Controllers\ErrorController;


class Router
{
    private $routeMap;
    private static $regexPatters = [
        'number' => '\d+',
        'string' => '\w'
    ];
    public function __construct()
    {
        $json = file_get_contents(
            __DIR__ . '/../../config/routes.json'
        );
        $this->routeMap = json_decode($json, true);
    }
    public function route(Request $request): string
    {
        $path = $request->getPath();
        foreach ($this->routeMap as $route => $info) {
            $regexRoute = $this->getRegexRoute($route, $info);
            if (preg_match("@^/$regexRoute$@", $path)) {
                return $this->executeController(
                    $route,
                    $path,
                    $info,
                    $request
                );
            }
        }
        $errorController = new ErrorController($request);
        return $errorController->notFound();
    }
    private function getRegexRoute(
        string $route,
        array $info
    ): string {
        if (isset($info['params'])) {
            foreach ($info['params'] as $name => $type) {
                $route = str_replace(
                    ':' . $name,
                    self::$regexPatters[$type],
                    $route
                );
            }
        }
        return $route;
    }

    private function extractParams(
        string $route,
        string $path
    ): array {
        $params = [];
        $pathParts = explode('/', $path);
        $routeParts = explode('/', $route);
        foreach ($routeParts as $key => $routePart) {
            if (strpos($routePart, ':') === 0) {
                $name = substr($routePart, 1);
                $params[$name] = $pathParts[$key + 1];
            }
        }
        return $params;
    }

    private function executeController(
        string $route,
        string $path,
        array $info,
        Request $request
    ): string {
        $controllerName = '\App\Controllers\\'
            . $info['controller'] . 'Controller';
        $controller = new $controllerName($request);


        if (isset($info['login'])) {
            if ($request->getCookies()->has('userId') && $request->getCookies()->has('userType')) {
                if ($info['login'] === 'customer') {
                    if ($request->getCookies()->get('userType') === 'customer') {
                        $userId = $request->getCookies()->get('userId');
                        $userType = $request->getCookies()->get('userType');
                        $controller->setUser($userId, $userType);
                    } else if ($request->getCookies()->get('userType') === 'employee') {
                        header("Location: /employee");
                    } else if ($request->getCookies()->get('userType') === 'admin') {
                        header("Location: /admin");
                    }
                } else if ($info['login'] === 'employee') {
                    if ($request->getCookies()->get('userType') === 'employee') {
                        $userId = $request->getCookies()->get('userId');
                        $userType = $request->getCookies()->get('userType');
                        $controller->setUser($userId, $userType);
                    } else if ($request->getCookies()->get('userType') === 'customer') {
                        header("Location: /customer");
                    } else if ($request->getCookies()->get('userType') === 'admin') {
                        header("Location: /admin");
                    }
                } else if ($info['login'] === 'admin') {
                    if ($request->getCookies()->get('userType') === 'admin') {
                        $userId = $request->getCookies()->get('userId');
                        $userType = $request->getCookies()->get('userType');
                        $controller->setUser($userId, $userType);
                    } else if ($request->getCookies()->get('userType') === 'customer') {
                        header("Location: /customer");
                    } else if ($request->getCookies()->get('userType') === 'employee') {
                        header("Location: /employee");
                    }
                }
            } else {

                header("Location: /login");
            }
        }

        $params = $this->extractParams($route, $path);
        return call_user_func_array(
            [$controller, $info['method']],
            $params
        );
    }
}
