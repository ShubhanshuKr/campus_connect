<?php
if(session_status() == PHP_SESSION_NONE) session_start();
include("db_connect.php");

$user_id = $_SESSION['user_id'] ?? 0;
if(!$user_id){
    header("Location: login.php");
    exit();
}

// Fetch current user
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
$profile_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'assets/profile.png';

// Fetch unread messages only
$unread_msgs = $conn->query("
    SELECT m.*, u.name, u.profile_pic 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id='$user_id'
      AND m.id > IFNULL((SELECT last_read_id FROM message_reads WHERE user_id='$user_id'), 0)
    ORDER BY m.created_at DESC
");
$unread_count = $unread_msgs->num_rows;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* General navbar styling */
.header-navbar {
  position: sticky;
  top: 0;
  z-index: 1030;
  background-color: #fff;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.header-navbar .navbar-brand {
  font-size: 1.4rem;
  font-weight: 700;
  color: #0d6efd;
}

.header-navbar .nav-link {
  color: #333;
  font-weight: 500;
  transition: 0.2s;
}

.header-navbar .nav-link:hover {
  color: #0d6efd;
}

/* Badge for notifications */
.navbar .badge {
  font-size: 0.65rem;
  padding: 3px 6px;
  top: 5px;
}

/* Dropdown messages styling */
.dropdown-menu {
  min-width: 300px;
  max-height: 400px;
  overflow-y: auto;
  border-radius: 15px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}

.dropdown-menu .dropdown-item img {
  width: 40px;
  height: 40px;
  object-fit: cover;
  border-radius: 50%;
  margin-right: 10px;
}

.text-truncate {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Profile dropdown hover effect */
.dropdown-toggle::after {
  margin-left: 0.3rem;
}

/* Responsive tweaks */
@media(max-width: 991px) {
  .navbar-text {
    display: none !important;
  }
}
</style>

<nav class="navbar navbar-expand-lg navbar-light header-navbar">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="assets/logo.jpg" alt="Logo" width="40" height="40" class="me-2 rounded-circle shadow-sm">
      <span>SAIT</span>
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <!-- Left Menu -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="post_announcement.php"><i class="bi bi-megaphone"></i>
            Announcements</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_note.php"><i class="bi bi-journal-bookmark"></i> Upload
            Notes</a></li>
        <li class="nav-item"><a class="nav-link" href="view_notes.php"><i class="bi bi-folder2-open"></i> View Notes</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="users.php"><i class="bi bi-people"></i> Users</a></li>
      </ul>

      <!-- Welcome Text -->
      <span class="navbar-text me-3 d-none d-lg-inline">
        Welcome, <strong><?= htmlspecialchars($user['name']) ?></strong>!
      </span>

      <!-- Messages Dropdown -->
      <div class="dropdown me-3">
        <a class="position-relative text-decoration-none" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-chat-dots fs-4"></i>
          <?php if($unread_count > 0): ?>
          <span
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $unread_count ?></span>
          <?php endif; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end p-2">
          <?php
          if($unread_count > 0){
              while($msg = $unread_msgs->fetch_assoc()):
                  $pic = !empty($msg['profile_pic']) ? $msg['profile_pic'] : 'assets/profile.png';
          ?>
          <li class="dropdown-item d-flex align-items-center">
            <img src="<?= $pic ?>" class="rounded-circle">
            <div>
              <strong><?= htmlspecialchars($msg['name']) ?></strong><br>
              <span class="text-truncate"
                style="max-width:180px;"><?= htmlspecialchars(substr($msg['message'],0,30)) ?>...</span>
            </div>
            <a href="chat.php?user_id=<?= $msg['sender_id'] ?>" class="btn btn-sm btn-primary ms-auto">Chat</a>
          </li>
          <?php endwhile;
          } else {
              echo "<li class='dropdown-item text-center text-muted'>No new messages</li>";
          } ?>
        </ul>
      </div>

      <!-- User Profile Dropdown -->
      <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown">
          <img src="<?= $profile_pic ?>" alt="Profile" width="40" height="40" class="rounded-circle shadow-sm me-2">
          <span class="d-none d-lg-inline"><?= htmlspecialchars($user['name']) ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> Edit Profile</a></li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i>
              Logout</a>
          </li>
        </ul>
      </div>

    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>