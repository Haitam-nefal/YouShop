<?php

class Request
{
    public function getPath()
    {
        $path = $_SERVER['PATH_INFO'] ?? false;
        return $path === false
            ? "/"
            : $path;
    }
    public function getMethod()
    {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }
}