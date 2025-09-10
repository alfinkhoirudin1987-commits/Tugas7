<?php
include "db.php";

$id = $_GET['id'];
$sql = "DELETE FROM user WHERE id_user=$id";

if(mysqli_query($conn, $sql)){
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
