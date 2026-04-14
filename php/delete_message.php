<?php
session_start();
include_once "config.php";


if (isset($_POST["action"]) && !empty($_POST["action"])) {
    if ($_POST["action"] == "delete") {
        delete();
    }
}

function delete() {
    global $conn;

    $msg_id = $_POST["msg_id"];

    $rows = mysqli_fetch_assoc(mysqli_query($conn, "DELETE FROM messages WHERE msg_id = $msg_id"));

    mysqli_query($conn, "DELETE FROM messages WHERE msg_id = $msg_id");
    
    echo 1;


}

?>
