<?php
session_start();
include("includes/db_connect.php");

$follower_id = $_POST['follower_id'];
$following_id = $_POST['following_id'];

if($follower_id == $following_id) exit; // Prevent following self

// Check if already following
$check = $conn->query("SELECT * FROM follows WHERE follower_id='$follower_id' AND following_id='$following_id'");
if($check->num_rows > 0) {
    // Unfollow
    $conn->query("DELETE FROM follows WHERE follower_id='$follower_id' AND following_id='$following_id'");
    $status = "unfollowed";
} else {
    // Follow
    $conn->query("INSERT INTO follows (follower_id, following_id) VALUES ('$follower_id','$following_id')");
    $status = "followed";
}

// Get updated followers count
$followers_count = $conn->query("SELECT COUNT(*) as cnt FROM follows WHERE following_id='$following_id'")->fetch_assoc()['cnt'];

// Return JSON response
echo json_encode([
    "status" => $status,
    "followers_count" => $followers_count
]);