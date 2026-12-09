<?php
class script {
    public $con;
    public function __construct(){
        $server = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com";
        $user   = "admin";
        $pass   = "admin123";
        $db     = "customers";
        $this->con = mysqli_connect($server, $user, $pass, $db) or die("unable to connect");
    }

    public function add($username, $name, $password){
        $sql = "insert into users(username,name,password) values('".urlencode($username)."','".urlencode($name)."','".urlencode($password)."')";
        $res = mysqli_query($this->con, $sql);
        return $res ? true : false;
    }
}

$success = "";
$error = "";
$script = new script();

if(isset($_POST['sub'])){
    $result = $script->add($_POST['username'], $_POST['name'], $_POST['password']);
    if($result) $success = "Account created successfully! You can now login.";
    else $error = "Registration failed. Username may already exist.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up | BloodBank</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
      <h1><i class="fas fa-heartbeat"></i> BloodBank</h1>
      <p>Create your account</p>

      <?php if($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
      <?php endif; ?>
      <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="form-group">
          <label><i class="fas fa-user"></i> Username</label>
          <input type="text" name="username" placeholder="Choose a username" required/>
        </div>
        <div class="form-group">
          <label><i class="fas fa-id-card"></i> Full Name</label>
          <input type="text" name="name" placeholder="Your full name" required/>
        </div>
        <div class="form-group">
          <label><i class="fas fa-lock"></i> Password</label>
          <input type="password" name="password" placeholder="Choose a password" required/>
        </div>
        <button type="submit" name="sub" class="btn btn-primary" style="width:100%; margin-top:10px;">
          <i class="fas fa-user-plus"></i> Create Account
        </button>
      </form>

      <p style="margin-top:20px; color:#666;">
        Already have an account? <a href="index.php" style="color:var(--primary); font-weight:600;">Login here</a>
      </p>
      <p style="margin-top:10px;">
        <a href="index.html" style="color:var(--accent);">← Back to Home</a>
      </p>
    </div>
  </div>
</body>
</html>
