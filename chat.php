<?php
include("includes/header.php");
include("includes/db_connect.php");

$current_user = $_SESSION['user_id'];
if(!isset($_GET['user_id'])) {
    echo "<p class='text-center mt-5'>No user selected to chat.</p>";
    exit();
}

$chat_with = intval($_GET['user_id']);
$user_query = $conn->query("SELECT * FROM users WHERE id='$chat_with'");
if($user_query->num_rows == 0) {
    echo "<p class='text-center mt-5'>User not found.</p>";
    exit();
}
$chat_user = $user_query->fetch_assoc();

// MARK MESSAGES AS READ
$last_msg_id = $conn->query("
    SELECT MAX(id) as max_id 
    FROM messages 
    WHERE receiver_id='$current_user' AND sender_id='$chat_with'
")->fetch_assoc()['max_id'];

if($last_msg_id){
    $check = $conn->query("SELECT * FROM message_reads WHERE user_id='$current_user'");
    if($check->num_rows > 0){
        $conn->query("UPDATE message_reads SET last_read_id='$last_msg_id' WHERE user_id='$current_user'");
    } else {
        $conn->query("INSERT INTO message_reads(user_id,last_read_id) VALUES('$current_user','$last_msg_id')");
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

<div class="container mt-4" style="max-width: 800px;">
  <h4 class="fw-bold mb-3">Chat with <?= htmlspecialchars($chat_user['name']) ?></h4>
  <div class="chat-box p-3 mb-3" id="chat-box"></div>
  <form id="chat-form" class="d-flex">
    <input type="text" id="message" class="form-control me-2" placeholder="Type your message..." required>
    <button type="submit" class="btn btn-primary">Send</button>
  </form>
</div>

<style>
body {
  font-family: 'Roboto', sans-serif;
  background: #f2f6fc;
}

.chat-box {
  height: 400px;
  overflow-y: auto;
  background: #fff;
  border-radius: 15px;
  padding: 15px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
}

.msg {
  margin-bottom: 15px;
  display: flex;
  align-items: flex-end;
}

.msg.sent {
  justify-content: flex-end;
}

.msg .bubble {
  max-width: 70%;
  padding: 10px 15px;
  border-radius: 20px;
  position: relative;
  font-size: 0.9rem;
}

.msg.sent .bubble {
  background: #0d6efd;
  color: #fff;
  border-bottom-right-radius: 0;
}

.msg.received .bubble {
  background: #e9ecef;
  color: #000;
  border-bottom-left-radius: 0;
}

.msg img {
  width: 35px;
  height: 35px;
  border-radius: 50%;
  object-fit: cover;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadMessages() {
  $.post("load_messages.php", {
    chat_with: <?= $chat_with ?>
  }, function(data) {
    $('#chat-box').html(data);
    $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
  });
}

setInterval(loadMessages, 2000);
loadMessages();

$('#chat-form').submit(function(e) {
  e.preventDefault();
  let message = $('#message').val();
  if (message.trim() === '') return;

  $.post("send_message.php", {
    receiver_id: <?= $chat_with ?>,
    message: message
  }, function() {
    $('#message').val('');
    loadMessages();
  });
});
</script>