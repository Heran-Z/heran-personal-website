
<?php

$connection = mysqli_connect(
    "localhost",
    "root",
    "",
    "heran_personal_website"
);
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
