<?php
class Model_Feedback extends Model {

    public function send_data($data) {
        if (!empty($data)) {
            $user = $this->mysqli->real_escape_string($data['user']);
            $comment = $this->mysqli->real_escape_string($data['comment']);
            $email = $this->mysqli->real_escape_string($data['email']);
            $query = "INSERT INTO feedback (user, comment, email) VALUES ('$user', '$comment', '$email')";
            $result = $this->executeQuery($query);
            if (!$result) {
                return $this->mysqli->error;
            }
            return 1; // успех
        }
        return 'Empty data!';
    }
}
?>