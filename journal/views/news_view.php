<h1>Добро пожаловать на наш первый сайт!</h1>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>Postcard</th>
    </tr>
    <?php
    if ($data && $data->num_rows > 0) {
        for ($row_no = 0; $row_no < $data->num_rows; $row_no++) {
            $data->data_seek($row_no);
            $row = $data->fetch_assoc();
            echo "<tr>";
            echo "<td>" . $row['id_news'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['content'] . "</td>";
            echo "<td><img src='" . $row['postcard'] . "' width='150'></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Нет новостей</td></tr>";
    }
    ?>
</table>