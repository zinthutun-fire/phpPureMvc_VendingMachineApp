<?php
namespace App\Core;

// Minimal application bootstrap and router for this project structure
class App
{
    protected $config;

    public function __construct($config = [])
    {
        $this->config = $config;
    }

    public function run()
    {
        // First, try to resolve a route via routes/web.php (pretty URLs)
        $route = null;
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // populate $_GET from REQUEST_URI query string when not already present
        $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        if ($query) {
            parse_str($query, $qparams);
            foreach ($qparams as $k => $v) {
                if (!isset($_GET[$k])) {
                    $_GET[$k] = $v;
                }
            }
        }
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        // normalize base path
        if ($scriptName !== '/') {
            // remove base path prefix
            if (strpos($requestUri, $scriptName) === 0) {
                $requestUri = substr($requestUri, strlen($scriptName));
            }
        }
        $requestUri = rtrim($requestUri, '/');
        if ($requestUri === '') { $requestUri = '/'; }

        $routesFile = __DIR__ . '/../../routes/web.php';
        if (file_exists($routesFile)) {
            $routes = require $routesFile;
            foreach ($routes as $path => $target) {
                $allowedMethods = null;
                $routePath = $path;
                // support keys like 'GET /products/{id}' or just '/products/{id}'
                if (preg_match('#^([A-Z|,\s]+)\s+(.+)$#', $path, $m)) {
                    $allowedMethods = array_map('trim', explode(',', $m[1]));
                    $routePath = $m[2];
                }

                // enforce HTTP method if present
                if (is_array($allowedMethods)) {
                    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
                    if (!in_array($method, $allowedMethods)) {
                        continue;
                    }
                }

                $pattern = preg_quote($routePath, '#');
                // replace placeholders like \{id\} with named capture groups
                $pattern = preg_replace('#\\\{([a-zA-Z0-9_]+)\\\}#', '(?P<\1>[^/]+)', $pattern);
                $pattern = '#^' . $pattern . '$#';
                if (preg_match($pattern, $requestUri, $matches)) {
                    // extract named params
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    foreach ($params as $k => $v) {
                        $_GET[$k] = $v;
                    }

                    // target can be 'Controller@method' or 'controller/action'
                    if (is_string($target) && strpos($target, '@') !== false) {
                        $route = $target; // keep in Controller@method form
                    } else {
                        $route = $target; // keep as-is (controller/action)
                    }
                    break;
                }
            }
        }

        // If explicit ?r= is provided prefer it (explicit override).
        // Otherwise if no route matched, try to use the configured home route from routes/web.php
        if (!empty($_GET['r'])) {
            $route = $_GET['r'];
        } elseif ($route === null) {
            // prefer an explicit mapping for the home page if present
            if (isset($routes) && is_array($routes)) {
                if (isset($routes['GET /'])) {
                    $route = $routes['GET /'];
                } elseif (isset($routes['/'])) {
                    $route = $routes['/'];
                } else {
                    $route = 'ProductsController@index';
                }
            } else {
                $route = 'ProductsController@index';
            }
        }

        // Resolve target formats: 'Controller@method' or 'controller/action'
        if (strpos($route, '@') !== false) {
            [$controllerClass, $action] = explode('@', $route, 2);
            if (!str_ends_with($controllerClass, 'Controller')) {
                $controllerClass = ucfirst($controllerClass) . 'Controller';
            }
        } else {
            [$controller, $action] = array_pad(explode('/', $route), 2, 'index');
            $controllerClass = ucfirst($controller) . 'Controller';
        }

        // Fully-qualified controller class under App\Controllers namespace
        $fqcn = 'App\\Controllers\\' . $controllerClass;

        if (!class_exists($fqcn)) {
            header('HTTP/1.0 404 Not Found');
            echo "Controller class not found: " . htmlspecialchars($fqcn);
            exit;
        }

        if ($fqcn === 'App\Controllers\AdminProductController') {
            $ctrl = new $fqcn(
                new \App\Models\Product($this->config),
                new \App\Models\Category($this->config)
            );
        } else {
            $ctrl = new $fqcn($this->config);
        }

        $id = $_GET['id'] ?? null;
        if (!method_exists($ctrl, $action)) {
            header('HTTP/1.0 404 Not Found');
            echo "Action not found: " . htmlspecialchars($action);
            exit;
        }

        if ($id !== null) {
            call_user_func([$ctrl, $action], $id);
        } else {
            call_user_func([$ctrl, $action]);
        }
    }
}
