<?php 
session_start();
include_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user ID from the session
    $user_id = $_SESSION['unique_id'];

    // Sanitize and validate the input fields
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if a new profile image is uploaded
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Process the uploaded image
        $file_tmp_name = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_error = $_FILES['image']['error'];

        // Check file size
        if ($file_size > 2097152) {
            echo "File size must be less than 2MB";
            exit;
        }

        // Check if the file is an image
        $file_type = exif_imagetype($file_tmp_name);
        $allowed = array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG);
        if (!in_array($file_type, $allowed)) {
            echo "Only JPG, JPEG, PNG, and GIF files are allowed";
            exit;
        }

        // Move uploaded file to destination directory
        $upload_dir = 'images/';
        $new_file_name = uniqid('profile_') . '_' . $file_name;
        $destination = $upload_dir . $new_file_name;
        if (!move_uploaded_file($file_tmp_name, $destination)) {
            echo "Failed to move uploaded file";
            exit;
        }

        // Update user's profile image in the database
        $update_img_sql = "UPDATE users SET img = '{$new_file_name}' WHERE unique_id = '{$user_id}'";
        if (!mysqli_query($conn, $update_img_sql)) {
            echo "Error updating profile image: " . mysqli_error($conn);
            exit;
        }
    }

    // Update the user's profile information in the database
    $update_sql = "UPDATE users SET fname = '$fname', lname = '$lname', email = '$email',password = '$pass' WHERE unique_id = '$user_id'";
    if (!mysqli_query($conn, $update_sql)) {
        echo "Error updating profile: " . mysqli_error($conn);
        exit;
    }

    // Redirect to the profile page after updating
    header("location: ../profile.php?user_id=$user_id");
    exit;
} else {
    // Redirect to the edit profile page if accessed directly without POST request
    header("location: ../edit_profile.php");
    exit;
}
?>
