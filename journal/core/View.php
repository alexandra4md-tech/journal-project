<?php
class View {
    // $content_view – имя файла с содержимым страницы (например, news_view.php)
    // $template_view – имя файла общего шаблона (template_view.php)
    // $data – данные, переданные из модели (массив или объект)
    function generate($content_view, $template_view, $data = null) {
        // Если данные переданы, можно извлечь их в переменные (опционально)
        /*
        if (is_array($data)) {
            extract($data);
        }
        */
        include 'views/' . $template_view;
    }
}
?>