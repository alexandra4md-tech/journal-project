<?php
class Route {

    public static function getPathArray() {
        $BASE_URL = 'localhost:8081/journal/';
        $pathArray = [];

        $currentPath = $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        if (strpos($currentPath, $BASE_URL) >= 0) {
            $tmpPath = substr($currentPath, strlen($BASE_URL));
            $tmpArray = explode("/", $tmpPath);
            // Фильтруем пустые элементы
            $pathArray = array_values(array_filter($tmpArray, function($element) {
                return !empty($element);
            }));
        }
        return $pathArray;
    }

    public static function start() {
        $controller_name = 'News';
        $action_name = 'index';

        $routes = self::getPathArray();

        if (!empty($routes[0])) {
            $controller_name = $routes[0];
        }
        if (!empty($routes[1])) {
            $action_name = $routes[1];
        }

        // Формируем имя файла контроллера (например, controller_news.php)
        $controller_file = 'controllers/controller_' . strtolower($controller_name) . '.php';
        if (file_exists($controller_file)) {
            include $controller_file;
        } else {
            self::ErrorPage404();
            return;
        }

        // Имя класса контроллера (например, Controller_News)
        $controller_class = 'Controller_' . ucfirst($controller_name);
        if (class_exists($controller_class)) {
            $controller = new $controller_class();
        } else {
            self::ErrorPage404();
            return;
        }

        // Имя метода действия (action_имя)
        $action = 'action_' . $action_name;
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            self::ErrorPage404();
        }
    }

    public static function ErrorPage404() {
        $host = 'http://' . $_SERVER['HTTP_HOST'] . '/journal/';
        header('HTTP/1.1 404 Not Found');
        header("Status: 404 Not Found");
        header('Location: ' . $host . '404');
    }
}
?>