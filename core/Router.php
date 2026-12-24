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
            return $this->renderView($callback);
        }
        if (is_array($callback)) {
            // echo "<pre>" ;
            // var_dump($callback);
            // echo "</pre>" ;
            $callback[0] = new $callback[0];
            // echo "<pre>" ;
            // var_dump($callback);
            // echo "</pre>" ;
            // die;
        }
        return call_user_func($callback);
    }

    public function renderView($view, $params = [], $path = "")
    {
        $layoutContent = $this->layoutContent($path);
        $viewContent = $this->renderOnlyView($view, $params);
        return str_replace("{{content}}", $viewContent, $layoutContent);
    }

    public function layoutContent($path)
    {
        ob_start();
        if ($path === "admin") {
            require_once Application::$ROOT_DIR . "/views/layout/admin.php";
        }
        if ($path !== "admin") {
            require_once Application::$ROOT_DIR . "/views/layout/main.php";
        }
        return ob_get_clean();
    }

    public function renderOnlyView($view, $params)
    {
        ob_start();
        require_once Application::$ROOT_DIR . "/views/$view.php";
        return ob_get_clean();
    }
}