<?php
include("includes/session_check.php");
include("includes/db_connect.php");
include("includes/header.php");

$upload_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $file = $_FILES['file']['name'];
    $target = "assets/uploads/" . basename($file);
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $user_id = $_SESSION['user_id'];
        $sql = "INSERT INTO resources (user_id, title, file_path)
                VALUES ('$user_id', '$title', '$target')";
        if ($conn->query($sql)) {
            $upload_message = '<div class="alert alert-success">✅ File uploaded successfully!</div>';
        } else {
            $upload_message = '<div class="alert alert-danger">❌ Database error!</div>';
        }
    } else {
        $upload_message = '<div class="alert alert-danger">❌ Failed to upload file!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Upload Notes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
    background: #f8f9fa;
  }

  .upload-card {
    max-width: 500px;
    margin: 50px auto;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    padding: 30px;
    background: #fff;
  }

  .upload-card h2 {
    font-weight: 700;
    margin-bottom: 20px;
    text-align: center;
    color: #0d6efd;
  }

  .btn-upload {
    width: 100%;
  }
  </style>
</head>

<body>

  <div class="upload-card">
    <h2>📄 Upload Note</h2>

    <?php echo $upload_message; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" placeholder="Enter note title" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Select File</label>
        <input class="form-control" type="file" name="file" required>
      </div>
      <button class="btn btn-primary btn-upload"><i class="bi bi-cloud-upload"></i> Upload</button>
    </form>
  </div>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</body>

</html>