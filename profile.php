<?php 
session_start();

// Redirect to login page if user is not logged in
if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
    exit; // Ensure no further code execution
}

include_once "php/config.php";

// Get user ID from URL and sanitize it
$user_id = isset($_GET['user_id']) ? mysqli_real_escape_string($conn, $_GET['user_id']) : '';

// Fetch user data from the database
$sql = "SELECT * FROM users WHERE unique_id = '{$user_id}'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
} else {
    // Handle case where user ID is not found
    echo "User not found!";
    exit; // Ensure no further code execution
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Add your CSS styles here -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .profile-details {
            text-align: center;
            margin-top: 50px;
            position: relative; /* Add position relative */
        }
        .profile-details img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 6px solid #ccc;
        }
        .online-dot {
            width: 15px;
            height: 15px;
            background-color: green;
            border-radius: 50%;
            position: absolute; /* Position the dot absolutely */
            bottom: 100px; /* Adjust vertical position */
            right: 630px; /* Adjust horizontal position */
        }
        .inactive-dot {
            width: 15px;
            height: 15px;
            background-color: red;
            border-radius: 50%;
            position: absolute; /* Position the dot absolutely */
            bottom: 100px; /* Adjust vertical position */
            right: 630px; /* Adjust horizontal position */
}
        .profile-details h2 {
            margin-top: 20px;
            color: #333;
        }
        .profile-details p {
            color: #666;
        }

        .redirect-btn {
            margin-top: 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <h1>User Profile</h1>
    <div class="profile-details">
        <img src="php/images/<?php echo $row['img'] ?>" alt="Profile Image">
        <?php if($row['status'] == 'Active now'): ?>
            <div class="online-dot"></div>
        <?php elseif($row['status'] == 'Offline now'): ?>
            <div class="inactive-dot"></div>
        <?php endif; ?>
        <h2><?php echo $row['fname']." ". $row['lname'] ?></h2>
        <p>Status: <?php echo $row['status'] ?></p>
        <!-- Add more profile details here as needed -->
    </div>
    <center><button class="redirect-btn" onclick="window.location.href='users.php'">Go to Users</button></center>
</body>
</html>
