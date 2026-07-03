<h1>Список авторов нашего сайта</h1>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Ф.И.О.</th>
        <th>Возраст</th>
        <th>Подробнее</th>
    </tr>
    <?php
    if ($data && $data->num_rows > 0) {
        for ($row_no = 0; $row_no < $data->num_rows; $row_no++) {
            $data->data_seek($row_no);
            $row = $data->fetch_assoc();
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['fio'] . "</td>";
            echo "<td>" . $row['age'] . "</td>";
            echo "<td><a href='/journal/about/author/?id=" . $row['id'] . "' target='_blank'>Подробнее</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Нет авторов</td></tr>";
    }
    ?>
</table>