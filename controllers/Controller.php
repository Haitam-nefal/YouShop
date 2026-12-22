<?php

class Controller
{

    public function index()
    {
        return Application::$app->router->renderView("admin/index");
    }

    public function categories()
    {
        return Application::$app->router->renderView("admin/categories");
    }

    public function tags()
    {
        return Application::$app->router->renderView("admin/tags");
    }

}
