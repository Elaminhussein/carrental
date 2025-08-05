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

    // Read images as binary
    $id_picture = file_get_contents($_FILES['id_picture']['tmp_name']);
    $drivers_license = file_get_contents($_FILES['drivers_license_picture']['tmp_name']);
    $passport_photo = file_get_contents($_FILES['passport_photo']['tmp_name']);

    $sql="UPDATE tblusers SET FullName=:name, ContactNo=:mobileno, dob=:dob, Address=:adress, City=:city, Country=:country,
          id_picture=:id_picture, drivers_license_picture=:drivers_license, passport_photo=:passport_photo
          WHERE EmailId=:email";

    $query = $dbh->prepare($sql);
    $query->bindParam(':name',$name,PDO::PARAM_STR);
    $query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
    $query->bindParam(':dob',$dob,PDO::PARAM_STR);
    $query->bindParam(':adress',$adress,PDO::PARAM_STR);
    $query->bindParam(':city',$city,PDO::PARAM_STR);
    $query->bindParam(':country',$country,PDO::PARAM_STR);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->bindParam(':id_picture',$id_picture,PDO::PARAM_LOB);
    $query->bindParam(':drivers_license',$drivers_license,PDO::PARAM_LOB);
    $query->bindParam(':passport_photo',$passport_photo,PDO::PARAM_LOB);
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
      <div class="upload_user_logo"><img src="assets/images/dealer-logo.jpg" alt="image"></div>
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

            <!-- Upload Fields -->
            <div class="form-group">
              <label>Upload ID Picture</label>
              <input class="form-control white_bg" type="file" name="id_picture" accept="image/*" required>
            </div>
            <div class="form-group">
              <label>Upload Driver's License</label>
              <input class="form-control white_bg" type="file" name="drivers_license_picture" accept="image/*" required>
            </div>
            <div class="form-group">
              <label>Upload Passport Photo</label>
              <input class="form-control white_bg" type="file" name="passport_photo" accept="image/*" required>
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
