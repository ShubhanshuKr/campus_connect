<?php
session_start();
include("includes/db_connect.php");

$current_user = $_SESSION['user_id'];
$chat_with = intval($_POST['chat_with'] ?? 0);

if(!$chat_with) exit();

$msgs = $conn->query("
    SELECT m.*, u.name, u.profile_pic 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (m.sender_id='$current_user' AND m.receiver_id='$chat_with') 
       OR (m.sender_id='$chat_with' AND m.receiver_id='$current_user')
    ORDER BY m.created_at ASC
");

while($msg = $msgs->fetch_assoc()){
    $type = $msg['sender_id'] == $current_user ? 'sent' : 'received';
    $pic = !empty($msg['profile_pic']) ? $msg['profile_pic'] : 'assets/profile.png';
    echo "<div class='msg $type'>";
    if($type == 'received') echo "<img src='$pic'>";
    echo "<div class='bubble'>".htmlspecialchars($msg['message'])."</div>";
    if($type == 'sent') echo "<img src='$pic'>";
    echo "</div>";
}
?>