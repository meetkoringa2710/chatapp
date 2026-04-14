<?php 
  session_start();
  if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
  }
?>

<?php include_once "header.php"; ?>
  <body>
    <div class="wrapper">
      <section class="chat-area">
      <header>
                <?php 
                    include "php/config.php";
                    $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
                    $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
                    if(mysqli_num_rows($sql) > 0){
                        $row = mysqli_fetch_assoc($sql);
                    }
                ?>
                <a href="users.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
                <img src="php/images/<?php echo $row['img'] ?>" alt="">
                <div class="details">
                    <span><?php echo $row['fname']." ". $row['lname'] ?></span>
                    <p><?php echo $row['status'] ?></p>
                </div>
                <div class="video_cam">
                    <span><i class="fas fa-video"></i></span>
                    <span><i class="fas fa-phone"></i></span>
                </div>
                <span id="action_menu_btn"><i class="fas fa-ellipsis-v"></i></span>
                <div class="action_menu" id="action_menu">
                    <ul>
                        <li><i class="fas fa-user-circle"></i> <a href="profile.php?user_id=<?php echo $user_id; ?>">View profile</a></li>
                        <li><i class="fas fa-users"></i> Add to close friends</li>
                        <li><i class="fas fa-plus"></i> Add to group</li>
                        <li><i class="fas fa-ban"></i> Block</li>
                    </ul>
                </div>
            </header>
        <div class="chat-box">
        </div>
        <form action="#" class="typing-area" autocomplete="off">
        <input type="text" name="outgoing_id" value="<?php echo $_SESSION['unique_id']; ?>" hidden>
            <input type="text" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
            <input type="text" name="message" class="input-field" placeholder="Type a message here...">
            <button><i class="fab fa-telegram-plane"></i></button>
        </form>
      </section>
    </div>

    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <script src="javascript/chat.js"></script>

    <script type="text/javascript">
        // Toggle action menu visibility
        $("#action_menu_btn").click(function() { 
            // assumes element with id='button'
            $("#action_menu").toggle('show');
        });

        // Function to delete a message
        function deleteMessage(msg_id) {
            var confirmDelete = confirm("Are you sure you want to delete this message?");
            if (confirmDelete) {
                $.ajax({
                    type: "POST",
                    url: "php/delete_message.php",
                    data: { 
                        msg_id: msg_id,
                        action: "delete"
                    },
                    success: function(response) {
                        if(response == 1) {
                            alert("Message deleted successfully!");
                            $('#message-' + msg_id).style.display = "none";
                        } else if(response == 0) {
                            alert('Failed to delete message.');
                        }
                    }
                });
            }
        }
    </script>
  </body>
</html>
