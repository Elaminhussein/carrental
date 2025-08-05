<?php
// Enable error reporting for debugging during development
// error_reporting(E_ALL); ini_set('display_errors', 1);

if (isset($_POST['signup'])) {
    $fname = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobile = $_POST['mobileno'];
    $password = md5($_POST['password']);

    // File names and temp paths
    $profilePhoto = $_FILES['profilephoto']['name'];
    $idPhoto = $_FILES['idphoto']['name'];
    $licensePhoto = $_FILES['licensephoto']['name'];

    $profileTmp = $_FILES['profilephoto']['tmp_name'];
    $idTmp = $_FILES['idphoto']['tmp_name'];
    $licenseTmp = $_FILES['licensephoto']['tmp_name'];

    // File destination directory
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true); // Create directory if it doesn't exist
    }

    // Generate unique names to avoid collisions
    $profilePath = $targetDir . uniqid('profile_') . '_' . basename($profilePhoto);
    $idPath = $targetDir . uniqid('id_') . '_' . basename($idPhoto);
    $licensePath = $targetDir . uniqid('license_') . '_' . basename($licensePhoto);

    // Move uploaded files to target directory
    $uploadSuccess = move_uploaded_file($profileTmp, $profilePath) &&
                     move_uploaded_file($idTmp, $idPath) &&
                     move_uploaded_file($licenseTmp, $licensePath);

    if ($uploadSuccess) {
        // Insert user with uploaded paths
        $sql = "INSERT INTO tblusers (FullName, EmailId, ContactNo, Password, ProfilePhoto, IDPhoto, LicensePhoto) 
                VALUES (:fname, :email, :mobile, :password, :profile, :idpic, :licensepic)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':profile', $profilePath, PDO::PARAM_STR);
        $query->bindParam(':idpic', $idPath, PDO::PARAM_STR);
        $query->bindParam(':licensepic', $licensePath, PDO::PARAM_STR);
        $query->execute();

        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            echo "<script>alert('Registration successful. You can now login.');</script>";
        } else {
            echo "<script>alert('Database error. Try again.');</script>";
        }
    } else {
        echo "<script>alert('File upload failed. Please try again.');</script>";
    }
}
?>
<div class="modal fade" id="signupform">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h3 class="modal-title">Sign Up</h3>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <form method="post" enctype="multipart/form-data">
          <div class="form-group">
            <input type="text" class="form-control" name="fullname" placeholder="Full Name" required>
          </div>

          <div class="form-group">
            <input type="text" class="form-control" name="mobileno" placeholder="Mobile Number" maxlength="10" required>
          </div>

          <div class="form-group">
            <input type="email" class="form-control" name="emailid" id="emailid" onBlur="checkAvailability()" placeholder="Email Address" required>
            <span id="user-availability-status" style="font-size:12px;"></span> 
          </div>

          <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
          </div>

          <!-- File Uploads -->
          <div class="form-group">
            <label>Profile Photo</label>
            <input type="file" name="profilephoto" class="form-control" accept="image/*" required>
          </div>

          <div class="form-group">
            <label>ID Photo</label>
            <input type="file" name="idphoto" class="form-control" accept="image/*" required>
          </div>

          <div class="form-group">
            <label>Driver's License</label>
            <input type="file" name="licensephoto" class="form-control" accept="image/*" required>
          </div>

          <div class="form-group checkbox">
            <input type="checkbox" id="terms_agree" required checked>
            <label for="terms_agree">I agree to <a href="#">Terms & Conditions</a></label>
          </div>

          <div class="form-group">
            <input type="submit" name="signup" class="btn btn-block" value="Sign Up">
          </div>
        </form>
      </div>

      <div class="modal-footer text-center">
        <p>Already registered? <a href="#loginform" data-toggle="modal" data-dismiss="modal">Login here</a></p>
      </div>

    </div>
  </div>
</div>
