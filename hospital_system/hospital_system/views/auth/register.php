<?php session_start(); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Doctor Registration</title>
  <link rel="stylesheet" href="../../public/css/style.css">
  <script src="../../public/js/validation.js"></script>
</head>
<body>
<div class="auth-page">
  <div class="container">
    <h2>Register as Doctor</h2>
    <div id="registerMessage"></div>

    <form id="registerForm" enctype="multipart/form-data">
      <label>Name</label>
      <input type="text" name="name" id="name">

      <label>Email</label>
      <input type="text" name="email" id="email_reg">

      <label>Phone</label>
      <input type="text" name="phone" id="phone">

      <label>Gender</label>
      <select name="gender" id="gender">
        <option value="">Select</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

        <label for="specialization">Specialization</label>
    <select name="specialization" id="specialization" required>
        <option value="">Select Specialization</option>
        <option value="Dermatologists">Dermatologists</option>
        <option value="Endocrinologists">Endocrinologists</option>
        <option value="Gastroenterologists">Gastroenterologists</option>
        <option value="Neurologists">Neurologists</option>
        <option value="Gynecologists">Gynecologists</option>
    </select>


      <label>Password</label>
      <input type="password" name="password" id="password_reg">

      <label>Confirm Password</label>
      <input type="password" name="confirm_password" id="confirm_password">

      <label>Profile Picture</label>
      <input type="file" name="profile_pic" id="profile_pic">

      <input type="submit" value="Register">
    </form>
  </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
  e.preventDefault();

  if (!validateRegister()) return false;

  var formData = new FormData(this);

  var xhttp = new XMLHttpRequest();
  xhttp.open("POST", "../../controllers/DoctorController.php?action=register", true);

  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var response = JSON.parse(this.responseText);
      var msgBox = document.getElementById("registerMessage");
      msgBox.innerHTML = response.message;
      msgBox.className = response.status;

      if (response.status === "success") {
        window.location.href = "login.php";
      }
    }
  };

  xhttp.send(formData);
});
</script>
</body>
</html>
