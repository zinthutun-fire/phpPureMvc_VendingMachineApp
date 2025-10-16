<?php
namespace App\Core;

class Controller
{
    protected $config;

    public function __construct($config = [])
    {
        $this->config = $config;
    }

    protected function render($view, $params = [])
    {
        extract($params, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../views/layout.php';
        if (!file_exists($viewFile)) {
            echo "View not found: " . htmlspecialchars($viewFile);
            return;
        }
        // expose helper functions into view scope
        $currentRole = $this->currentRole();
        $self = $this;
        // expose $url helper to views
        $url = function ($route, $params = []) use ($self) {
            return $self->url($route, $params);
        };

        ob_start();
        // make $url and $baseUrl available to views
        require $viewFile;
        $content = ob_get_clean();
        require $layoutFile;
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    // Build a URL relative to the front controller. Accepts either a route string or query string.
    protected function baseUrl()
    {
        // dirname of script name may be '/mvc/public' or '/'
        $script = dirname($_SERVER['SCRIPT_NAME']);
        if ($script === '/' || $script === '\\' ) {
            return '';
        }
        return rtrim($script, '/');
    }

    protected function url($route, $params = [])
    {
        $base = $this->baseUrl();

        // Absolute path: return as-is (keeping base prefix)
        if (str_starts_with($route, '/')) {
            $path = $route;
        }

        // Query-style route (fallback to front controller): keep using script name
        elseif (str_starts_with($route, '?')) {
            $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
            $path = $script . $route;
        } else {
            // Treat as 'controller/action' or 'controller' string
            // Also accept multi-segment literal routes like 'admin/product/create'
            if (strpos($route, '/') !== false) {
                $parts = array_values(array_filter(explode('/', $route), function ($p) { return $p !== ''; }));
                if (count($parts) === 1) {
                    $path = '/' . $parts[0];
                } elseif (count($parts) === 2) {
                    [$controller, $action] = $parts;
                    $controller = trim($controller, '/');
                    if ($action === 'index' || $action === '') {
                        $path = '/' . $controller;
                    } else {
                        $path = '/' . $controller . '/' . $action;
                    }
                } else {
                    // multi-segment route -> treat as literal path
                    $path = '/' . implode('/', $parts);
                }
            } else {
                $controller = $route;
                $action = 'index';
                $path = '/' . trim($controller, '/');
            }
        }

        $full = rtrim($base, '/') . $path;

        if (!empty($params)) {
            $qs = http_build_query($params);
            $sep = (strpos($full, '?') === false) ? '?' : '&';
            $full .= $sep . $qs;
        }

        return $full;
    }

    // Role helpers
    protected function currentRole()
    {
        return $_SESSION['role'] ?? 'guest';
    }

    protected function requireRole($role)
    {
        if ($this->currentRole() !== $role) {
            if($this->currentRole() === 'admin')
            $this->redirect($this->url('/admin/login'));
            else
            $this->redirect($this->url('/user/login'));
            return false;
        }
    }
}
