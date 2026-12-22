<?php

require __DIR__ . "/Request.php";
require __DIR__ . "/Router.php";

class Application
{

    public static $app;
    public static $ROOT_DIR;
    public Router $router;
    public Request $request;
    public function __construct($routePath)
    {
        self::$ROOT_DIR = $routePath;
        $this->request = new Request();
        $this->router = new Router($this->request);
        self::$app = $this;
    }
    public function run()
    {
        echo $this->router->resolve();
    }
}
