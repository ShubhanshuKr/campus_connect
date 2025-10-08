<?php
include("includes/session_check.php");
include("includes/db_connect.php");
include("includes/header.php");

// Fetch all notes with uploader
$result = $conn->query("
    SELECT r.*, u.name as posted_by 
    FROM resources r 
    JOIN users u ON r.user_id = u.id
    ORDER BY uploaded_at DESC
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
  <h2 class="mb-4">📚 All Notes</h2>

  <!-- Search Bar -->
  <div class="mb-4">
    <input type="text" id="searchInput" class="form-control" placeholder="Search notes by title or uploader...">
  </div>

  <!-- Notes Grid -->
  <div class="row g-4" id="notesContainer">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="col-12 col-md-6 col-lg-4 note-card" data-title="<?= strtolower($row['title']) ?>"
      data-uploader="<?= strtolower($row['posted_by']) ?>">
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
          <p class="card-text text-muted mb-2">Posted by: <strong><?= htmlspecialchars($row['posted_by']) ?></strong>
          </p>
          <p class="card-text text-muted mb-3">Uploaded: <?= $row['uploaded_at'] ?></p>
          <a href="<?= $row['file_path'] ?>" target="_blank" class="btn btn-primary mt-auto">View Note</a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<style>
body {
  background: #f2f6fc;
}

.card {
  border-radius: 15px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
}

.card-title {
  font-weight: 600;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  $("#searchInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $(".note-card").filter(function() {
      $(this).toggle(
        $(this).data("title").includes(value) ||
        $(this).data("uploader").includes(value)
      );
    });
  });
});
</script>