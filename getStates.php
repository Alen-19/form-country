<?php
include 'db.php';

if ($_POST['type'] == "load_countries") {
    $query = "SELECT * FROM countries ORDER BY country_name ASC";
    $result = $connect->query($query);

    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['country_id']}'>{$row['country_name']}</option>";
    }
}

if ($_POST['type'] == "load_states") {
    $country_id = $_POST['country_id'];
    $query = "SELECT * FROM states WHERE country_id = $country_id ORDER BY state ASC";
    $result = $connect->query($query);

    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id_state']}'>{$row['state']}</option>";
    }
}
?>
