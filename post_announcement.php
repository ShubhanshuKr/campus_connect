<?php
include("includes/session_check.php");
include("includes/db_connect.php");
include("includes/header.php"); 

$success_msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    if ($conn->query($sql)) $success_msg = "✅ Announcement posted successfully!";
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: #f2f6fc;
  font-family: 'Roboto', sans-serif;
}

.announcement-card {
  max-width: 500px;
  margin: 60px auto;
  padding: 25px 30px;
  border-radius: 15px;
  background: #ffffff;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
}

.announcement-card h2 {
  text-align: center;
  margin-bottom: 20px;
  font-weight: 700;
  background: linear-gradient(135deg, #0d6efd, #6610f2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.form-control {
  border-radius: 10px;
  padding: 10px;
  margin-bottom: 15px;
}

textarea.form-control {
  resize: none;
  height: 120px;
}

.btn-post {
  background: #0d6efd;
  border: none;
  color: #fff;
  width: 100%;
  padding: 10px;
  border-radius: 10px;
  font-weight: 500;
  transition: background 0.2s;
}

.btn-post:hover {
  background: #6610f2;
}

.success-msg {
  text-align: center;
  margin-bottom: 15px;
  font-weight: 600;
  color: green;
}
</style>

<div class="announcement-card">
  <?php if($success_msg) echo "<div class='success-msg'>{$success_msg}</div>"; ?>
  <h2>📢 Post Announcement</h2>
  <form method="POST">
    <input class="form-control" name="title" placeholder="Title" required>
    <textarea class="form-control" name="content" placeholder="Write something..." required></textarea>
    <button class="btn btn-post">Post</button>
  </form>
</div>