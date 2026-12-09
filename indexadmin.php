<?php
include "config.php";

if(isset($_POST['but_submit'])){
    $uname    = mysqli_real_escape_string($con, $_POST['txt_uname']);
    $password = mysqli_real_escape_string($con, $_POST['txt_pwd']);

    if($uname != "" && $password != ""){
        $sql_query = "select count(*) as cntUser from admin where username='".$uname."' and password='".$password."'";
        $result    = mysqli_query($con, $sql_query);
        $row       = mysqli_fetch_array($result);
        $count     = $row['cntUser'];

        if($count > 0){
            $_SESSION['uname'] = $uname;
            header('Location: deletedata.php');
        } else {
            $error = "Invalid Username or Password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login | BloodBank</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
      <h1><i class="fas fa-heartbeat"></i> BloodBank</h1>
      <p>Admin Login</p>

      <?php if(isset($error)): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="form-group">
          <label><i class="fas fa-user-shield"></i> Admin Username</label>
          <input type="text" name="txt_uname" placeholder="Enter admin username" required/>
        </div>
        <div class="form-group">
          <label><i class="fas fa-lock"></i> Password</label>
          <input type="password" name="txt_pwd" placeholder="Enter password" required/>
        </div>
        <button type="submit" name="but_submit" class="btn btn-primary" style="width:100%; margin-top:10px;">
          <i class="fas fa-sign-in-alt"></i> Admin Login
        </button>
      </form>
      <p style="margin-top:20px;">
        <a href="index.html" style="color:var(--accent);">← Back to Home</a>
      </p>
    </div>
  </div>
</body>
</html>
