<?php
session_start();
include("includes/db_connect.php");

if(isset($_POST['following_id'])) {
    $follower_id = $_SESSION['user_id'];
    $following_id = $_POST['following_id'];

    if($follower_id != $following_id) {
        // Check if already following
        $check = $conn->query("SELECT * FROM follows WHERE follower_id='$follower_id' AND following_id='$following_id'");
        if($check->num_rows == 0) {
            $conn->query("INSERT INTO follows (follower_id, following_id) VALUES ('$follower_id', '$following_id')");
        }
    }
}

header("Location: users.php");
exit();
?>