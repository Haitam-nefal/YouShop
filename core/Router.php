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
        if (is_array($callback)) {
            $callback[0] = new $callback[0];
        }
        // echo "<pre>" ;
        // var_dump($callback) ;
        // echo "</pre>" ;
        // die ;
        return call_user_func($callback);
    }

    public function renderView($view, $params = [], $path = "")
    {
        $layoutContent = $this->layoutContent();
        $viewContent = $this->renderOnlyView($view, $params, $path);
        return str_replace("{{content}}", $viewContent, $layoutContent);
    }

    public function layoutContent()
    {
        ob_start();
        require_once Application::$ROOT_DIR . "/views/layout/main.php";
        return ob_get_clean();
    }

    public function renderOnlyView($view, $params, $path)
    {
        // echo "<pre>";
        // print_r($params);
        // echo "</pre>";
        // die;

        // foreach ($params as $key => $value) {
        //     $$key = $value;
        // }

        // echo $name;
        // die ;

        if (str_contains($path, "/admin")) {
            ob_start();
            require_once Application::$ROOT_DIR . "/views/admin/$view.php";
            return ob_get_clean();
        }
        ob_start();
        require_once Application::$ROOT_DIR . "/views/$view.php";
        return ob_get_clean();
    }
}