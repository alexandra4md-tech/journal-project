<h1>Информация об авторе</h1>
<?php
if ($data && $data->num_rows > 0) {
    $data->data_seek(0);
    $row = $data->fetch_assoc();
    echo "<p><strong>ID:</strong> " . $row['id'] . "</p>";
    echo "<p><strong>ФИО:</strong> " . $row['fio'] . "</p>";
    echo "<p><strong>Возраст:</strong> " . $row['age'] . "</p>";
    echo "<p><strong>Местоположение:</strong> " . $row['location'] . "</p>";
    echo "<p><strong>Доп. информация:</strong> " . $row['additional'] . "</p>";
} else {
    echo "<p>Автор не найден</p>";
}
?>