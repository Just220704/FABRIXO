<?php
session_start();
include 'connect.php';
$conn = connectdb();

if (!isset($_SESSION['users'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['users'];
$userId = $user['user_id'];

$msg = "";

$query = "SELECT * FROM users WHERE user_id = $userId";
$result = mysqli_query($conn, $query);
$currentUser = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['mobile']);

    // Handle profile image upload
    if ($_FILES['profile_pic']['name']) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $target_file = $target_dir . basename($_FILES["profile_pic"]["name"]);
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
    } else {
        $target_file = $currentUser['profile_pic'];
    }

    $update = "UPDATE users SET name='$name', mobile='$phone', profile_pic='$target_file' WHERE user_id=$userId";
    if (mysqli_query($conn, $update)) {
        $_SESSION['users']['name'] = $name;
        $_SESSION['users']['mobile'] = $phone;
        $_SESSION['users']['profile_pic'] = $target_file;
        $msg = "Profile updated successfully!";
        $currentUser = $_SESSION['users'];
    } else {
        $msg = "Error updating profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO - Update Profile</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        .container {
            max-width: 600px;
            margin-top: 60px;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container bg-white shadow p-5">
        <h3 class="mb-4 text-center">Update Profile</h3>

        <?php if ($msg): ?>
            <div class="alert alert-info text-center"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="text-center">
                <img src="<?php echo !empty($currentUser['profile_pic']) ? $currentUser['profile_pic'] : 'img/default-avatar.png'; ?>" class="profile-img" alt="Profile">
            </div>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($currentUser['name']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($currentUser['mobile']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Profile Picture</label>
                <input type="file" name="profile_pic" class="form-control">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success px-4">Update</button>
                <a href="profile.php" class="btn btn-secondary px-4">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
