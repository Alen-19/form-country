<?php
include 'db.php';

$state_id = $_POST['state_id'];
$query = "SELECT * FROM cities WHERE state_id = $state_id ORDER BY city ASC";
$result = $connect->query($query);

while ($row = $result->fetch_assoc()) {
    echo "<option value='{$row['id_city']}'>{$row['city']}</option>";
}
?>
