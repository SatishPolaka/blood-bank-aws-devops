<?php
include "config.php";

if(!isset($_SESSION['uname'])){
    header('Location: indexadmin.php');
}

if(isset($_POST['but_logout'])){
    session_destroy();
    header('Location: indexadmin.php');
}

$message = "";
$servername = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com";
$username   = "admin";
$password   = "admin123";
$dbname     = "customers";
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($servername, $username, $password, $dbname);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['sub']) && !empty($_POST['mobilenumber'])){
    $mobileno = mysqli_real_escape_string($conn, $_POST['mobilenumber']);
    $sql = "DELETE FROM donors WHERE mobileno='$mobileno'";
    if($conn->query($sql)){
        $message = "success";
    } else {
        $message = "error";
    }
}

// Fetch all donors
$donors = [];
$result = $conn->query("SELECT * FROM donors");
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $donors[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel | BloodBank</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

  <nav class="navbar">
    <a href="index.html" class="logo"><i class="fas fa-heartbeat"></i> Blood<span>Bank</span></a>
    <ul class="nav-links">
      <li><a href="deletedata.php" class="active">Admin Panel</a></li>
      <li>
        <form method="post" style="display:inline;">
          <button type="submit" name="but_logout" class="btn btn-primary">Logout</button>
        </form>
      </li>
    </ul>
  </nav>

  <section class="hero" style="padding:40px;">
    <h1><i class="fas fa-user-shield"></i> Admin Panel</h1>
    <p>Manage blood donors — delete inactive records.</p>
  </section>

  <section class="form-section">
    <div class="form-container">
      <h2><i class="fas fa-trash-alt"></i> Delete Donor</h2>

      <?php if($message === "success"): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Donor deleted successfully.</div>
      <?php elseif($message === "error"): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Delete failed. Check mobile number.</div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="form-group">
          <label>Mobile Number to Delete</label>
          <input type="number" name="mobilenumber" placeholder="Enter donor mobile number" required/>
        </div>
        <button type="submit" name="sub" class="btn btn-primary" style="width:100%; background:#dc3545;">
          <i class="fas fa-trash"></i> Delete Donor
        </button>
      </form>
    </div>
  </section>

  <section class="table-section">
    <h2 style="margin-bottom:20px; color:var(--secondary);">All Donors</h2>
    <div class="table-container">
      <?php if(count($donors) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Name</th><th>Mobile</th><th>City</th>
            <th>Available From</th><th>Available To</th><th>Blood Group</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($donors as $donor): ?>
          <tr>
            <td><?= urldecode($donor['fname']).' '.urldecode($donor['lname']) ?></td>
            <td><?= urldecode($donor['mobileno']) ?></td>
            <td><?= urldecode($donor['city']) ?></td>
            <td><?= $donor['bfrom'] ?></td>
            <td><?= $donor['bto'] ?></td>
            <td><?= str_replace('_',' ',$donor['bloodgroup']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div style="padding:40px; text-align:center; color:#666;">No donors found.</div>
      <?php endif; ?>
    </div>
  </section>

  <footer>
    <h3><i class="fas fa-heartbeat"></i> BloodBank</h3>
    <p>© 2024 BloodBank. Built with ❤️ by Satish Reddy</p>
  </footer>

</body>
</html>
