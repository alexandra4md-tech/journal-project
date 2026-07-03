<?php
require_once 'models/model_feedback.php';
class Controller_Feedback extends Controller {

    function __construct() {
        $this->model = new Model_Feedback();
        $this->view = new View();
    }

    function action_index() {
        $this->view->generate('feedback_view.php', 'template_view.php');
    }

    function action_send() {
        $data = array();
        if (isset($_POST['user'])) {
            $data['user'] = $_POST['user'];
            $data['email'] = isset($_POST['email']) ? $_POST['email'] : '';
            $data['comment'] = isset($_POST['comment']) ? $_POST['comment'] : '';
            $result = $this->model->send_data($data);
        } else {
            $result = 'Empty data!';
        }
        $this->view->generate('feedback_result_view.php', 'api_template_view.php', $result);
    }
}
?>