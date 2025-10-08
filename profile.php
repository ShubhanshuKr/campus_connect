<?php
include("includes/session_check.php");
include("includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$user_query = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $user_query->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $branch = $_POST['branch'];
    $year = $_POST['year'];

    // Handle profile picture upload
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != "") {
        $file_name = time().'_'.$_FILES['profile_pic']['name'];
        $target = "assets/uploads/".$file_name;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);
        $conn->query("UPDATE users SET profile_pic='$target' WHERE id='$user_id'");
    }

    $conn->query("UPDATE users SET name='$name', branch='$branch', year='$year' WHERE id='$user_id'");
    $_SESSION['name'] = $name; // Update session
    echo "<script>alert('Profile updated!');window.location='dashboard.php';</script>";
}
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5" style="max-width:500px;">
  <h3>Edit Profile</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Profile Picture</label><br>
      <img src="<?= $user['profile_pic'] ?>" width="80" class="rounded-circle mb-2"><br>
      <input class="form-control" type="file" name="profile_pic">
    </div>
    <div class="mb-3"><input class="form-control" type="text" name="name" value="<?= $user['name'] ?>" required></div>
    <div class="mb-3"><input class="form-control" type="text" name="branch" value="<?= $user['branch'] ?>" required>
    </div>
    <div class="mb-3"><input class="form-control" type="text" name="year" value="<?= $user['year'] ?>" required></div>
    <button class="btn btn-primary w-100">Update Profile</button>
  </form>
</div>