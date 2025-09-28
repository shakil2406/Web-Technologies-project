<?php session_start(); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Doctor Login</title>
  <link rel="stylesheet" href="../../public/css/style.css">
  <script src="../../public/js/validation.js"></script>
</head>
<body>
<div class="auth-page">
  <div class="container">
    <h2>Doctor Login</h2>
    <div id="loginMessage"></div>

    <form id="loginForm">
      <label>Email</label>
      <input type="text" name="email" id="email">

      <label>Password</label>
      <input type="password" name="password" id="password">

      <input type="submit" value="Login">
    </form>

    <p>
      <a href="register.php">Register as Doctor</a> | 
      <a href="../doctor/forget_password.php">Forgot Password?</a>
    </p>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();

  if (!validateLogin()) return false;

  var email = document.getElementById('email').value.trim();
  var password = document.getElementById('password').value.trim();

  var xhttp = new XMLHttpRequest();
  xhttp.open("POST", "../../controllers/DoctorController.php?action=login", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var response = JSON.parse(this.responseText);
      var msgBox = document.getElementById("loginMessage");
      msgBox.innerHTML = response.message;
      msgBox.className = response.status;

      if (response.status === "success") {
        window.location.href = "../doctor/dashboard.php"; // redirect
      }
    }
  };

  xhttp.send("email=" + encodeURIComponent(email) + "&password=" + encodeURIComponent(password));
});
</script>
</body>
</html>
