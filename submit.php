<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p style='color:red;'>Invalid request.</p>";
    exit;
}

// sanitize helper
function s($v) { return htmlspecialchars(trim($v)); }

$fullname = s($_POST['fullname']);
$email    = s($_POST['email']);
$phone    = s($_POST['phone']);
$gender   = s($_POST['gender']);
$dob      = s($_POST['dob']);
$address  = nl2br(s($_POST['address']));
$course   = s($_POST['course']);

// handle profile photo upload
$photo_url = "";
if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $uploadDir = __DIR__ . "/uploads";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $newName = uniqid("IMG_") . "." . $ext;
        $target  = $uploadDir . "/" . $newName;

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target)) {
            $photo_url = "uploads/" . $newName;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Form Submission</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f3ff;
  padding: 30px;
}
.card {
  background: white;
  padding: 25px;
  width: 500px;
  margin: auto;
  border-radius: 15px;
  box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
}
h2 {
  color: #333;
  text-align: center;
}
.info p {
  font-size: 16px;
  margin: 8px 0;
}
.photo img {
  width: 130px;
  height: 130px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #ddd;
  display:block;
  margin: auto;
  margin-bottom: 15px;
}
</style>
</head>
<body>

<div class="card">
  <h2>Submitted Biodata</h2>

  <?php if ($photo_url) { ?>
  <div class="photo">
    <img src="<?= $photo_url ?>" alt="Profile Photo">
  </div>
  <?php } ?>

  <div class="info">
    <p><strong>Full Name:</strong> <?= $fullname ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Gender:</strong> <?= $gender ?></p>
    <p><strong>Date of Birth:</strong> <?= $dob ?></p>
    <p><strong>Address:</strong><br><?= $address ?></p>
    <p><strong>Course Selected:</strong> <?= $course ?></p>
  </div>
</div>

</body>
</html>
