<?php

class Router
{

    protected array $routes = [];

    public Request $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function get($path, $callback)
    {
        $this->routes['get'][$path] = $callback;
    }

    public function resolve()
    {
        $path = $this->request->getPath();
        $method = $this->request->getMethod();
        $callback = $this->routes[$method][$path] ?? false;
        if ($callback === false) {
            http_response_code(404);
            return $this->renderView("_404");
        }
        if (is_string($callback)) {
            return $this->renderView($callback, $path);
        }
        return call_user_func($callback);
    }

    public function renderView($view, $path = "")
    {
        $layoutContent = $this->layoutContent();
        $viewContent = $this->renderOnlyView($view, $path);
        return str_replace("{{content}}", $viewContent, $layoutContent);
    }

    public function layoutContent()
    {
        ob_start();
        require_once dirname(__DIR__) . "/views/layout/main.php";
        return ob_get_clean();
    }

    public function renderOnlyView($view, $path)
    {
        if (str_contains($path, "/admin")) {
            ob_start();
            require_once dirname(__DIR__) . "/views/admin/$view.php";
            return ob_get_clean();
        }
        ob_start();
        require_once dirname(__DIR__) . "/views/$view.php";
        return ob_get_clean();
    }
}