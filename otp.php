<?php
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if OTP is correct
    if (isset($_POST['otp']) && $_POST['otp'] == $_SESSION['otp']) {
        // OTP is correct, proceed with login validation
        // Implement your login validation logic here
        // For example, you can redirect the user to the dashboard page if login is successful
        
        exit();
    } else {
        // Invalid OTP
        $error = "Invalid OTP. Please try again.";
    }
} else {
    // OTP request is made
    $_SESSION['otp_requested'] = true;
    // Generate and store OTP in session variable $_SESSION['otp']
    // Implement your OTP generation logic here
    $_SESSION['otp'] = "123456"; // Example OTP, replace with your logic to generate OTP
    // You can also send the OTP to the user's email or phone number here
}
?>

<?php include_once "header.php"; ?>
<body>
    <div class="wrapper">
        <section class="form login">
            <header>Realtime Chat App</header>
            <?php if(isset($_SESSION['otp_requested'])): ?>
                <div class="message">An OTP has been sent to your email. Please check your inbox.</div>
            <?php endif; ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="error-txt"><?php if(isset($error)) echo $error; ?></div> <!-- Display error message -->
                <!-- Add OTP field -->
                <div class="field input">
                    <label>OTP</label>
                    <input type="text" name="otp" placeholder="Enter OTP" required> <!-- Add 'required' attribute to make OTP field mandatory -->
                </div>
                <div class="field button">
                    <input type="submit" value="Verify OTP">
                </div>
            </form>
            <?php if(isset($_SESSION['otp_requested'])): ?>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="field button">
                        <input type="submit" name="resend_otp" value="Resend OTP">
                    </div>
                </form>
            <?php endif; ?>
            <div class="link">Not yet signed up? <a href="index.php">Signup now</a></div>
        </section>
    </div>

    <script src="javascript/pass-show-hide.js"></script>
    <script src="javascript/login.js"></script>

</body>
</html>
