<?php
class Model_News extends Model {

    public function get_data() {
        // Запрос к таблице last_news
        $result = $this->executeQuery("SELECT * FROM last_news");
        return $result;
    }
}
?>