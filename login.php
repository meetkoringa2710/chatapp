<?php 
  session_start();
  if(isset($_SESSION['unique_id'])){ //if user is logged in
    header("location: users.php");
  }
?>
<?php include_once "header.php"; ?>
  <body>
    <div class="wrapper">
      <section class="form login">
        <header>Realtime Chat web</header>
        <form action="validate.php" method="post">
          <div class="error-txt"></div>
            <div class="field input">
              <label>Email Address</label>
              <input type="text" name="email" placeholder="Enter Your Email">
            </div>
            <div class="field input">
              <label>Password</label>
              <input type="password" name="password" placeholder="Enter your Password">
              <i class="fas fa-eye"></i>
            </div>
            <div class="g-recaptcha" data-sitekey="6Lc62JEmAAAAAJdv3rEaSLviWNE-GNrlXXyU9zHl"></div>
            <div class="flink">Forgot password? <a href="forgot-password.php">Click Here</a></div>
          <div class="field button">
            <input type="submit" value="Continue to Chat">
          </div>
        </form>
        <div class="link">Not yet signed up? <a href="index.php">Signup now</a></div>
      </section>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="javascript/pass-show-hide.js"></script>  
    <script src="javascript/login.js"></script>  

  </body>
  </html>