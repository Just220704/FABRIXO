<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['users'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST["btnupload"])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $uploaded_by = $_SESSION['users']['email'];

    $target_dir = "uploads/";
    $target_file = $target_dir . time() . "_" . basename($_FILES["fileToUpload"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check === false) {
        echo "<script>alert('File is not an image'); window.history.back();</script>";
        exit();
    }

    if (file_exists($target_file)) {
        echo "<script>alert('File already exists'); window.history.back();</script>";
        exit();
    }

    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        echo "<script>alert('File is too large'); window.history.back();</script>";
        exit();
    }

    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "<script>alert('Only JPG, JPEG, PNG & GIF allowed'); window.history.back();</script>";
        exit();
    }

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $conn = connectdb();
        $stmt = $conn->prepare("INSERT INTO designs (title, category, description, image_path, uploaded_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $category, $description, $target_file, $uploaded_by);
        $stmt->execute();
        echo "<script>alert('Design uploaded successfully'); window.location='upload_designs.php';</script>";
    } else {
        echo "<script>alert('Error uploading file'); window.history.back();</script>";
    }
}
?>
