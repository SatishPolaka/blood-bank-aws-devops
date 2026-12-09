<?php
include "config.php";

if(!isset($_SESSION['uname'])){
    header('Location: index.php');
}

if(isset($_POST['but_logout'])){
    session_destroy();
    header('Location: index.php');
}

$success = "";
$error = "";

class script {
    public $con;
    public function __construct(){
        $server = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com";
        $user   = "admin";
        $pass   = "admin123";
        $db     = "customers";
        $this->con = mysqli_connect($server, $user, $pass, $db) or die("unable to connect");
    }

    public function add($fname,$lname,$mobileno,$city,$bfrom,$bto,$dob,$bloodgroup){
        $sql = "insert into donors(fname,lname,mobileno,city,bfrom,bto,dob,bloodgroup) values('".urlencode($fname)."','".urlencode($lname)."','".urlencode($mobileno)."','".urlencode($city)."','".urlencode($bfrom)."','".urlencode($bto)."','".urlencode($dob)."','".urlencode($bloodgroup)."')";
        $res = mysqli_query($this->con, $sql);
        return $res ? true : false;
    }
}

$script = new script();
if(isset($_POST['sub'])){
    $result = $script->add($_POST['fname'],$_POST['lname'],$_POST['mobileno'],$_POST['city'],$_POST['bfrom'],$_POST['bto'],$_POST['dob'],$_POST['bloodgroup']);
    if($result) $success = "Donor registered successfully!";
    else $error = "Registration failed. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Donate Blood | BloodBank</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

  <nav class="navbar">
    <a href="index.html" class="logo"><i class="fas fa-heartbeat"></i> Blood<span>Bank</span></a>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="donate-blood.php" class="active">Donate Blood</a></li>
      <li><a href="find-donor.php">Find Donor</a></li>
      <li>
        <form method="post" style="display:inline;">
          <button type="submit" name="but_logout" class="btn btn-primary">Logout</button>
        </form>
      </li>
    </ul>
  </nav>

  <section class="hero" style="padding:50px 40px;">
    <h1><i class="fas fa-tint"></i> Donate Blood</h1>
    <p>Register as a blood donor and help save lives in your community.</p>
  </section>

  <section class="form-section">
    <div class="form-container">
      <h2><i class="fas fa-user-plus"></i> Donor Registration</h2>

      <?php if($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
      <?php endif; ?>
      <?php if($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="form-row">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="fname" placeholder="First name" required/>
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lname" placeholder="Last name" required/>
          </div>
        </div>

        <div class="form-group">
          <label>Mobile Number</label>
          <input type="number" name="mobileno" placeholder="10-digit mobile number" maxlength="10" required/>
        </div>

        <div class="form-group">
          <label>City</label>
          <input type="text" name="city" placeholder="Your city" required/>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Available From</label>
            <input type="date" name="bfrom" required/>
          </div>
          <div class="form-group">
            <label>Available To</label>
            <input type="date" name="bto" required/>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Date of Birth (Age 18-65)</label>
            <input type="date" name="dob" max="<?php echo date('Y-m-d', strtotime('-18 Years')); ?>" required/>
          </div>
          <div class="form-group">
            <label>Blood Group</label>
            <select name="bloodgroup" required>
              <option value="">Select Blood Group</option>
              <option value="AB_Positive">AB Positive</option>
              <option value="AB_Negative">AB Negative</option>
              <option value="A_Positive">A Positive</option>
              <option value="A_Negative">A Negative</option>
              <option value="B_Positive">B Positive</option>
              <option value="B_Negative">B Negative</option>
              <option value="O_Positive">O Positive</option>
              <option value="O_Negative">O Negative</option>
            </select>
          </div>
        </div>

        <button type="submit" name="sub" class="btn btn-primary" style="width:100%; margin-top:10px;">
          <i class="fas fa-heart"></i> Register as Donor
        </button>
      </form>
    </div>
  </section>

  <footer>
    <h3><i class="fas fa-heartbeat"></i> BloodBank</h3>
    <p>© 2024 BloodBank. Built with ❤️ by Satish Reddy</p>
  </footer>

</body>
</html>
