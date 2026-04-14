<?php
require_once "c:/xampp/htdocs/Efarm/config.php";
$conn = getDbConnection();
$res = mysqli_query($conn, "DESCRIBE sales");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
$res = mysqli_query($conn, "SELECT date FROM sales LIMIT 3");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
