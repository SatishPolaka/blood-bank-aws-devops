<?php
include "config.php";

if(!isset($_SESSION['uname'])){
    header('Location: index.php');
}

if(isset($_POST['but_logout'])){
    session_destroy();
    header('Location: index.php');
}

$donors = [];
$searched = false;

if(isset($_POST['sub'])){
    $searched = true;
    $servername = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com";
    $username   = "admin";
    $password   = "admin123";
    $dbname     = "customers";
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli($servername, $username, $password, $dbname);

    $bloodgroup = mysqli_real_escape_string($conn, $_POST['select']);
    $sql = "SELECT fname, lname, mobileno, city, bfrom, bto, dob, bloodgroup FROM donors WHERE bloodgroup='$bloodgroup'";
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $donors[] = $row;
        }
    }
    $conn->close();
}

function getBadgeClass($bg){
    if(strpos($bg,'A_') === 0) return 'badge-a';
    if(strpos($bg,'B_') === 0) return 'badge-b';
    if(strpos($bg,'O_') === 0) return 'badge-o';
    return 'badge-ab';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Find Donor | BloodBank</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

  <nav class="navbar">
    <a href="index.html" class="logo"><i class="fas fa-heartbeat"></i> Blood<span>Bank</span></a>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="donate-blood.php">Donate Blood</a></li>
      <li><a href="find-donor.php" class="active">Find Donor</a></li>
      <li>
        <form method="post" style="display:inline;">
          <button type="submit" name="but_logout" class="btn btn-primary">Logout</button>
        </form>
      </li>
    </ul>
  </nav>

  <section class="hero" style="padding:50px 40px;">
    <h1><i class="fas fa-search"></i> Find a Donor</h1>
    <p>Search for available blood donors by blood group in your area.</p>
  </section>

  <section class="form-section">
    <div class="form-container">
      <h2><i class="fas fa-filter"></i> Search Donors</h2>
      <form method="post" action="">
        <div class="form-group">
          <label>Select Blood Group</label>
          <select name="select" required>
            <option value="">-- Select Blood Group --</option>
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
        <button type="submit" name="sub" class="btn btn-primary" style="width:100%;">
          <i class="fas fa-search"></i> Search Donors
        </button>
      </form>
    </div>
  </section>

  <?php if($searched): ?>
  <section class="table-section">
    <div class="table-container">
      <?php if(count($donors) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Mobile</th>
              <th>City</th>
              <th>Available From</th>
              <th>Available To</th>
              <th>DOB</th>
              <th>Blood Group</th>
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
              <td><?= $donor['dob'] ?></td>
              <td><span class="badge <?= getBadgeClass($donor['bloodgroup']) ?>"><?= str_replace('_',' ',$donor['bloodgroup']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div style="padding:40px; text-align:center; color:#666;">
          <i class="fas fa-info-circle" style="font-size:3rem; color:var(--primary); margin-bottom:15px;"></i>
          <p>No donors found for the selected blood group.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <footer>
    <h3><i class="fas fa-heartbeat"></i> BloodBank</h3>
    <p>© 2024 BloodBank. Built with ❤️ by Satish Reddy</p>
  </footer>

</body>
</html>
