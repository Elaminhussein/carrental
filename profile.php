<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0) { 
  header('location:index.php');
} else {

  if(isset($_POST['updateprofile'])) {
    $name=$_POST['fullname'];
    $mobileno=$_POST['mobilenumber'];
    $dob=$_POST['dob'];
    $adress=$_POST['address'];
    $city=$_POST['city'];
    $country=$_POST['country'];
    $email=$_SESSION['login'];

    // Handle file uploads
    $profilePath = '';
    $idPath = '';
    $licensePath = '';

    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Check if new files were uploaded
    if (isset($_FILES['profilephoto']) && $_FILES['profilephoto']['error'] == 0) {
        $profilePath = $targetDir . uniqid('profile_') . '_' . basename($_FILES['profilephoto']['name']);
        move_uploaded_file($_FILES['profilephoto']['tmp_name'], $profilePath);
    }

    if (isset($_FILES['idphoto']) && $_FILES['idphoto']['error'] == 0) {
        $idPath = $targetDir . uniqid('id_') . '_' . basename($_FILES['idphoto']['name']);
        move_uploaded_file($_FILES['idphoto']['tmp_name'], $idPath);
    }

    if (isset($_FILES['licensephoto']) && $_FILES['licensephoto']['error'] == 0) {
        $licensePath = $targetDir . uniqid('license_') . '_' . basename($_FILES['licensephoto']['name']);
        move_uploaded_file($_FILES['licensephoto']['tmp_name'], $licensePath);
    }

    // Build SQL query dynamically based on what files were uploaded
    $sql = "UPDATE tblusers SET FullName=:name, ContactNo=:mobileno, dob=:dob, Address=:adress, City=:city, Country=:country";
    
    if ($profilePath) $sql .= ", ProfilePhoto=:profilephoto";
    if ($idPath) $sql .= ", IDPhoto=:idphoto";
    if ($licensePath) $sql .= ", LicensePhoto=:licensephoto";
    
    $sql .= " WHERE EmailId=:email";

    $query = $dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
    $query->bindParam(':dob',$dob,PDO::PARAM_STR);
    $query->bindParam(':adress',$adress,PDO::PARAM_STR);
    $query->bindParam(':city',$city,PDO::PARAM_STR);
    $query->bindParam(':country',$country,PDO::PARAM_STR);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    
    if ($profilePath) $query->bindParam(':profilephoto',$profilePath,PDO::PARAM_STR);
    if ($idPath) $query->bindParam(':idphoto',$idPath,PDO::PARAM_STR);
    if ($licensePath) $query->bindParam(':licensephoto',$licensePath,PDO::PARAM_STR);
    
    $query->execute();

    $msg="Profile Updated Successfully";
  }

  ?>
<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Mufasa Car Rental | My Profile</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
  <link rel="stylesheet" href="assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="assets/css/font-awesome.min.css">
  <style>
    .errorWrap { padding: 10px; background: #fff; border-left: 4px solid #dd3d36; box-shadow: 0 1px 1px rgba(0,0,0,.1); }
    .succWrap { padding: 10px; background: #fff; border-left: 4px solid #5cb85c; box-shadow: 0 1px 1px rgba(0,0,0,.1); }
  </style>
</head>
<body>

<?php include('includes/colorswitcher.php');?>
<?php include('includes/header.php');?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading"><h1>Your Profile</h1></div>
      <ul class="coustom-breadcrumb"><li><a href="#">Home</a></li><li>Profile</li></ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<?php 
$useremail=$_SESSION['login'];
$sql = "SELECT * from tblusers where EmailId=:useremail";
$query = $dbh -> prepare($sql);
$query -> bindParam(':useremail',$useremail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0) {
  foreach($results as $result) {
?>
<section class="user_profile inner_pages">
  <div class="container">
    <div class="user_profile_info gray-bg padding_4x4_40">
      <div class="upload_user_logo">
        <?php if($result->ProfilePhoto): ?>
          <img src="<?php echo htmlentities($result->ProfilePhoto); ?>" alt="Profile Photo" style="width:100px;height:100px;object-fit:cover;">
        <?php else: ?>
          <img src="assets/images/dealer-logo.jpg" alt="Default Image">
        <?php endif; ?>
      </div>
      <div class="dealer_info">
        <h5><?php echo htmlentities($result->FullName);?></h5>
        <p><?php echo htmlentities($result->Address);?><br>
        <?php echo htmlentities($result->City);?> &nbsp; <?php echo htmlentities($result->Country);?></p>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 col-sm-3"><?php include('includes/sidebar.php');?></div>
      <div class="col-md-6 col-sm-8">
        <div class="profile_wrap">
          <h5 class="uppercase underline">General Settings</h5>
          <?php if($msg){ ?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?></div><?php }?>

          <form method="post" enctype="multipart/form-data">
            <div class="form-group"><label>Reg Date -</label><?php echo htmlentities($result->RegDate);?></div>
            <?php if($result->UpdationDate!=""){?>
            <div class="form-group"><label>Last Update at -</label><?php echo htmlentities($result->UpdationDate);?></div>
            <?php } ?>
            <div class="form-group">
              <label>Full Name</label>
              <input class="form-control white_bg" name="fullname" value="<?php echo htmlentities($result->FullName);?>" required>
            </div>
            <div class="form-group">
              <label>Email Address</label>
              <input class="form-control white_bg" value="<?php echo htmlentities($result->EmailId);?>" name="emailid" readonly>
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input class="form-control white_bg" name="mobilenumber" value="<?php echo htmlentities($result->ContactNo);?>" required>
            </div>
            <div class="form-group">
              <label>Date of Birth (dd/mm/yyyy)</label>
              <input class="form-control white_bg" name="dob" value="<?php echo htmlentities($result->dob);?>">
            </div>
            <div class="form-group">
              <label>Your Address</label>
              <textarea class="form-control white_bg" name="address" rows="4"><?php echo htmlentities($result->Address);?></textarea>
            </div>
            <div class="form-group">
              <label>Country</label>
              <input class="form-control white_bg" name="country" value="<?php echo htmlentities($result->Country);?>">
            </div>
            <div class="form-group">
              <label>City</label>
              <input class="form-control white_bg" name="city" value="<?php echo htmlentities($result->City);?>">
            </div>

            <!-- Current Photos Display -->
            <div class="form-group">
              <label>Current Photos</label>
              <div class="row">
                <div class="col-md-4">
                  <strong>Profile Photo:</strong><br>
                  <?php if($result->ProfilePhoto): ?>
                    <img src="<?php echo htmlentities($result->ProfilePhoto); ?>" style="width:80px;height:80px;object-fit:cover;" alt="Profile">
                  <?php else: ?>
                    <span>No photo uploaded</span>
                  <?php endif; ?>
                </div>
                <div class="col-md-4">
                  <strong>ID Photo:</strong><br>
                  <?php if($result->IDPhoto): ?>
                    <img src="<?php echo htmlentities($result->IDPhoto); ?>" style="width:80px;height:80px;object-fit:cover;" alt="ID">
                  <?php else: ?>
                    <span>No photo uploaded</span>
                  <?php endif; ?>
                </div>
                <div class="col-md-4">
                  <strong>License Photo:</strong><br>
                  <?php if($result->LicensePhoto): ?>
                    <img src="<?php echo htmlentities($result->LicensePhoto); ?>" style="width:80px;height:80px;object-fit:cover;" alt="License">
                  <?php else: ?>
                    <span>No photo uploaded</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Upload New Photos -->
            <div class="form-group">
              <label>Upload New Profile Photo (Optional)</label>
              <input class="form-control white_bg" type="file" name="profilephoto" accept="image/*">
            </div>
            <div class="form-group">
              <label>Upload New ID Photo (Optional)</label>
              <input class="form-control white_bg" type="file" name="idphoto" accept="image/*">
            </div>
            <div class="form-group">
              <label>Upload New Driver's License (Optional)</label>
              <input class="form-control white_bg" type="file" name="licensephoto" accept="image/*">
            </div>

            <div class="form-group">
              <button type="submit" name="updateprofile" class="btn">Save Changes <span class="angle_arrow"><i class="fa fa-angle-right"></i></span></button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>
<?php }} ?>
<?php include('includes/footer.php');?>
<div id="back-top" class="back-top"><a href="#top"><i class="fa fa-angle-up"></i></a></div>
<?php include('includes/login.php');?>
<?php include('includes/registration.php');?>
<?php include('includes/forgotpassword.php');?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
</body>
</html>
<?php } ?>