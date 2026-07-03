<?php
class Model {
    public $mysqli;

    function __construct() {
        // Подключаем БД (хост "db" – алиас, заданный через --link)
        $this->mysqli = mysqli_connect("db", "root", "mypassword", "POSTS");
        // Проверяем соединение
        if ($this->mysqli === false) {
            die("ERROR: Could not connect. " . mysqli_connect_error());
        }
        // Устанавливаем кодировку UTF-8 для корректного отображения кириллицы
        mysqli_set_charset($this->mysqli, "utf8mb4");
    }

    // Общий метод выполнения запросов
    public function executeQuery($query) {
        $res = $this->mysqli->query($query);
        return $res;
    }

    function __destruct() {
        // Закрываем соединение при уничтожении объекта
        if ($this->mysqli) {
            $this->mysqli->close();
        }
    }
}
?>