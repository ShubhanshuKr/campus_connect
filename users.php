<?php
include("includes/header.php");
include("includes/db_connect.php");

$current_user_id = $_SESSION['user_id'];
$users = $conn->query("SELECT * FROM users WHERE id != $current_user_id");
?>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<div class="container mt-5">
  <h3 class="mb-4 fw-bold" style="font-family: 'Roboto', sans-serif;">👥 All Students</h3>
  <div class="row g-4">
    <?php while($u = $users->fetch_assoc()): 
            $check_follow = $conn->query("SELECT * FROM follows WHERE follower_id='$current_user_id' AND following_id='".$u['id']."'");
            $is_following = $check_follow->num_rows > 0;

            $followers_count = $conn->query("SELECT COUNT(*) as cnt FROM follows WHERE following_id='".$u['id']."'")->fetch_assoc()['cnt'];
            $notes_count = $conn->query("SELECT COUNT(*) as cnt FROM resources WHERE user_id='".$u['id']."'")->fetch_assoc()['cnt'];
            $ann_count = $conn->query("SELECT COUNT(*) as cnt FROM posts WHERE user_id='".$u['id']."'")->fetch_assoc()['cnt'];
        ?>
    <div class="col-lg-4 col-md-6">
      <div class="user-card p-4 shadow-sm rounded-4 text-center position-relative">
        <div class="profile-pic mx-auto">
          <img src="<?= !empty($u['profile_pic']) ? $u['profile_pic'] : 'assets/profile.png' ?>"
            class="rounded-circle border border-white" alt="Profile">
        </div>
        <h5 class="mt-3 fw-bold"><?= htmlspecialchars($u['name']) ?></h5>
        <p class="mb-1 text-secondary"><?= htmlspecialchars($u['branch']) ?> | Year <?= htmlspecialchars($u['year']) ?>
        </p>
        <small class="text-muted"><?= htmlspecialchars($u['email']) ?></small>

        <!-- Stats -->
        <div class="d-flex justify-content-around mt-3 stats">
          <div>
            <h6 class="mb-0"><?= $notes_count ?></h6>
            <small>Notes</small>
          </div>
          <div>
            <h6 class="mb-0"><?= $ann_count ?></h6>
            <small>Posts</small>
          </div>
        </div>

        <!-- Buttons -->
        <div class="mt-3 d-flex justify-content-center gap-2">
          <button class="btn btn-sm <?= $is_following ? 'btn-unfollow' : 'btn-follow' ?>"
            onclick="toggleFollow(<?= $current_user_id ?>, <?= $u['id'] ?>, this)">
            <?= $is_following ? 'Unfollow' : 'Follow' ?>
          </button>
          <a href="chat.php?user_id=<?= $u['id'] ?>" class="btn btn-sm btn-chat">Chat</a>
        </div>

        <!-- Followers badge -->
        <span class="followers-badge position-absolute top-0 end-0 bg-primary text-white rounded-pill px-2 py-1">
          <?= $followers_count ?> Followers
        </span>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<style>
body {
  font-family: 'Roboto', sans-serif;
  background: #f2f6fc;
}

/* Card style */
.user-card {
  background: linear-gradient(135deg, #ffffff, #f8f9ff);
  transition: transform 0.3s, box-shadow 0.3s;
}

.user-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 25px rgba(0, 0, 0, 0.15);
}

/* Profile pic */
.profile-pic img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border: 3px solid #0d6efd;
}

/* Stats */
.stats div h6 {
  color: #0d6efd;
  font-weight: 600;
}

/* Buttons */
.btn-follow {
  background: linear-gradient(45deg, #0d6efd, #6610f2);
  color: #fff;
  border: none;
  transition: transform 0.2s;
}

.btn-follow:hover {
  transform: scale(1.05);
}

.btn-unfollow {
  background: linear-gradient(45deg, #dc3545, #fd7e14);
  color: #fff;
  border: none;
  transition: transform 0.2s;
}

.btn-unfollow:hover {
  transform: scale(1.05);
}

.btn-chat {
  background: linear-gradient(45deg, #198754, #20c997);
  color: #fff;
  border: none;
  transition: transform 0.2s;
}

.btn-chat:hover {
  transform: scale(1.05);
}

/* Followers badge */
.followers-badge {
  font-size: 0.75rem;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function toggleFollow(follower_id, following_id, btn) {
  $.post("toggle_follow.php", {
    follower_id: follower_id,
    following_id: following_id
  }, function(data) {
    let response = JSON.parse(data);
    if (response.status === "followed") {
      $(btn).removeClass('btn-follow').addClass('btn-unfollow').text('Unfollow');
    } else {
      $(btn).removeClass('btn-unfollow').addClass('btn-follow').text('Follow');
    }
    $(btn).closest('.user-card').find('.followers-badge').text(response.followers_count + ' Followers');
  });
}
</script>