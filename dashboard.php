<?php
include("includes/header.php");
include("includes/db_connect.php");

// Fetch latest 5 announcements
$announcements = $conn->query("SELECT p.*, u.name AS author FROM posts p JOIN users u ON p.user_id = u.id ORDER BY created_at DESC LIMIT 5");

// Optional: fetch counts for stats
$total_users = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$total_notes = $conn->query("SELECT COUNT(*) AS count FROM resources")->fetch_assoc()['count'];
$total_announcements = $announcements->num_rows;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background: #f2f6fc;
  font-family: 'Roboto', sans-serif;
}

/* Welcome Card */
.welcome-card {
  border-radius: 20px;
  background: linear-gradient(135deg, #0d6efd, #6610f2);
  color: #fff;
  padding: 30px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s;
}

.welcome-card:hover {
  transform: translateY(-5px);
}

/* Quick Action Cards */
.quick-card {
  border-radius: 15px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.quick-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

.quick-card i {
  font-size: 2.5rem;
  margin-bottom: 10px;
  transition: transform 0.3s;
}

.quick-card:hover i {
  transform: scale(1.2);
}

/* Announcement Cards */
.announcement-card {
  border-radius: 15px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.announcement-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

.announcement-card .card-footer small {
  color: #6c757d;
}

/* Responsive spacing */
@media(max-width: 768px) {
  .welcome-card {
    text-align: center;
  }

  .quick-card {
    text-align: center;
  }
}
</style>

<div class="container-fluid mt-4">

  <!-- Welcome Card -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="welcome-card">
        <h3 class="fw-bold">Welcome, <?= $_SESSION['name'] ?>! 👋</h3>
        <p class="mb-0">Glad to see you at <strong>Sri Aurobindo Institute of Technology</strong>. Explore the latest
          updates below.</p>
      </div>
    </div>
  </div>

  <!-- Quick Action Cards -->
  <div class="row mb-4 g-3">
    <div class="col-md-3 col-sm-6">
      <div class="card quick-card h-100 text-center p-3 shadow-sm">
        <i class="bi bi-megaphone text-primary"></i>
        <h5 class="mt-2">Announcements</h5>
        <p class="text-muted"><?= $total_announcements ?> recent posts</p>
        <a href="post_announcement.php" class="btn btn-primary btn-sm">Go</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card quick-card h-100 text-center p-3 shadow-sm">
        <i class="bi bi-journal-bookmark text-success"></i>
        <h5 class="mt-2">Upload Notes</h5>
        <p class="text-muted"><?= $total_notes ?> notes available</p>
        <a href="upload_note.php" class="btn btn-success btn-sm">Go</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card quick-card h-100 text-center p-3 shadow-sm">
        <i class="bi bi-folder2-open text-info"></i>
        <h5 class="mt-2">View Notes</h5>
        <p class="text-muted">Explore all uploaded notes</p>
        <a href="view_notes.php" class="btn btn-info btn-sm">Go</a>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card quick-card h-100 text-center p-3 shadow-sm">
        <i class="bi bi-people text-warning"></i>
        <h5 class="mt-2">Users</h5>
        <p class="text-muted"><?= $total_users ?> registered students</p>
        <a href="users.php" class="btn btn-warning btn-sm">Go</a>
      </div>
    </div>
  </div>

  <!-- Announcements Section -->
  <div class="row">
    <div class="col-12">
      <h4 class="mb-3">📢 Latest Announcements</h4>
      <div class="row g-3">
        <?php if($announcements->num_rows > 0): ?>
        <?php while($ann = $announcements->fetch_assoc()): ?>
        <div class="col-md-4 col-sm-6">
          <div class="card announcement-card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($ann['title']) ?></h5>
              <p class="card-text"><?= substr(htmlspecialchars($ann['content']),0,100) ?>...</p>
              <span class="badge bg-primary">New</span>
            </div>
            <div class="card-footer d-flex justify-content-between">
              <small>By <?= htmlspecialchars($ann['author']) ?></small>
              <small><?= date("d M Y", strtotime($ann['created_at'])) ?></small>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="col-12">
          <p class="text-center text-muted">No announcements yet.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>