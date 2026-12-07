<?php
// core/Router.php
require_once __DIR__ . '/Auth.php';

class Router {
    private $routes = [];

    public function add($method, $path, $controller, $action, $middleware = null) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public function dispatch($requestMethod, $requestUri) {
        // Remove query string
        $uri = parse_url($requestUri, PHP_URL_PATH);
        
        // Strip base path defined in BASE_URL (e.g., /navjagran-foundation/)
        $basePath = parse_url(BASE_URL, PHP_URL_PATH);
        if ($basePath && $basePath !== '/') {
            if (strpos($uri, $basePath) === 0) {
                $uri = substr($uri, strlen($basePath));
            }
        }
        $uri = '/' . ltrim($uri, '/');

        foreach ($this->routes as $route) {
            // Check method match (allow GET for HEAD requests too)
            if ($route['method'] !== $requestMethod) {
                if ($requestMethod === 'HEAD' && $route['method'] === 'GET') {
                    // Allow
                } else {
                    continue;
                }
            }

            // Convert {parameter} into a regex pattern group ([^/]+)
            $routePattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route['path']);
            $routePattern = '#^' . $routePattern . '$#';

            if (preg_match($routePattern, $uri, $matches)) {
                // Remove the first element (the full matched string)
                array_shift($matches);

                // Check middleware
                if ($route['middleware'] && !$this->checkMiddleware($route['middleware'])) {
                    // Not authorized, redirect to login page
                    redirect(ADMIN_URL . 'login');
                }

                $controllerName = $route['controller'];
                $actionName = $route['action'];

                // Automatically include the controller file
                $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                } else {
                    http_response_code(500);
                    die("Controller file not found: " . htmlspecialchars($controllerName));
                }

                if (!class_exists($controllerName)) {
                    http_response_code(500);
                    die("Controller class not found: " . htmlspecialchars($controllerName));
                }

                $controller = new $controllerName();
                if (!method_exists($controller, $actionName)) {
                    http_response_code(500);
                    die("Action " . htmlspecialchars($actionName) . " not found in controller " . htmlspecialchars($controllerName));
                }

                // Execute action method with URI parameters as arguments
                call_user_func_array([$controller, $actionName], $matches);
                return;
            }
        }

        // If a request comes for obsolete spam/hacked URL patterns (e.g., /item/...)
        if (preg_match('#/(?:item|product|goods|shop)/#i', $uri) || preg_match('#^/item#i', $uri)) {
            http_response_code(410); // 410 Gone tells Google to permanently purge this from index
            header("X-Robots-Tag: noindex, nofollow, noarchive, nosnippet");
            header("Cache-Control: no-cache, no-store, must-revalidate");
            $custom404 = __DIR__ . '/../views/404.php';
            if (file_exists($custom404)) {
                require_once $custom404;
            } else {
                echo "<h1>410 Page Removed Permanently</h1>";
            }
            return;
        }

        // 404 handler
        http_response_code(404);
        header("X-Robots-Tag: noindex, nofollow");
        $custom404 = __DIR__ . '/../views/404.php';
        if (file_exists($custom404)) {
            require_once $custom404;
        } else {
            echo "<h1>404 Not Found</h1>";
            echo "<p>The requested URL was not found on this server.</p>";
        }
    }

    private function checkMiddleware($middleware) {
        if ($middleware === 'auth') {
            $auth = new Auth();
            return $auth->isLoggedIn();
        }
        return true;
    }
}
?>