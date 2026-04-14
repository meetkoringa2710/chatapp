<?php 
session_start();
if(!isset($_SESSION['unique_id'])){
  header("location: login.php");
}
?>

<?php include_once "header.php"; ?>
  <body>
    <div class="wrapper">
      <section class="edit-profile">
        <header>
          <?php 
            include "php/config.php";
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
            if(mysqli_num_rows($sql) > 0){
              $row = mysqli_fetch_assoc($sql);
            }
          ?>
          <div class="content1">
            <a href="profile.php?user_id=<?php echo $_SESSION['unique_id']; ?>" class="back-icon1"><i class="fas fa-arrow-left"></i></a>
            <img src="php/images/<?php echo $row['img'] ?>" alt="">
            <div class="details">
              <span><?php echo $row['fname']." ". $row['lname'] ?></span>
              <p><?php echo $row['status'] ?></p>
            </div>
          </div>
        </header>
        <form action="php/update_profile.php" method="post" enctype="multipart/form-data">
          <div class="input-group">
            <label for="fname">First Name</label>
            <input type="text" id="fname" name="fname" value="<?php echo $row['fname']; ?>" required>
          </div>
          <div class="input-group">
            <label for="lname">Last Name</label>
            <input type="text" id="lname" name="lname" value="<?php echo $row['lname']; ?>" required>
          </div>
          <div class="input-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>
          </div>
          <div class="input-group">
              <label>Password</label>
              <input type="password" name="password" placeholder="Enter New Password" required>
              <i class="fas fa-eye"></i>
            </div>
          <div class="input-group">
            <label for="image">Profile Image</label>
            <input type="file" id="image" name="image">
          </div>
          <button type="submit" name="update">Update</button>
        </form>
      </section>
    </div>

    <script>
      const pswrdField = document.querySelector(".edit-profile input[type='password']"),
      toggleBtn = document.querySelector(".edit-profile .input-group i");

      toggleBtn.onclick = ()=>{
          if(pswrdField.type == "password"){
              pswrdField.type = "text";
              toggleBtn.classList.add("active");
          }else{
              pswrdField.type = "password";
              toggleBtn.classList.remove("active");
          }
      }
    </script>

  </body>
</html>
