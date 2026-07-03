<?php
class Controller {
    public $model;
    public $view;

    function __construct() {
        $this->view = new View();
    }

    // Метод действия по умолчанию (будет переопределяться в дочерних классах)
    function action_index() {
        // заглушка
    }
}
?>