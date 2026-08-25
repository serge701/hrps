<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Log In - Penske HRS</title>
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,700">
    <link rel="stylesheet" href="system/css/vendor.min.css">
    <link rel="stylesheet" href="system/css/elephant.min.css">
    <link rel="stylesheet" href="system/css/login-3.min.css">
  </head>
  <body>
    <div class="login">
      <div class="login-body">
        <a class="login-brand" href="index.php">
          <img class="img-responsive" src="system/images/Penske_Logo_3.png" alt="Elephant">
        </a>
        <h3 class="login-heading">HR System - Site LIDC</h3>
		<h4 class="login-heading"><b>Sign in</b></h4>
		<center><b><font color="red"><span class="text-center p-t-2" id ="msj"></span></font></b></center>
        <div class="login-form">
          <form data-toggle="md-validator" method="POST">
            <div class="md-form-group md-label-floating">
              <input class="md-form-control" type="email" id="user" name="username" spellcheck="false" autocomplete="off" data-msg-required="Please enter your email address." required>
              <label class="md-control-label">SSO</label>
            </div>
            <div class="md-form-group md-label-floating">
              <input class="md-form-control" type="password" id="password" name="password" minlength="6" data-msg-minlength="Password must be 6 characters or more." data-msg-required="Please enter your password." required>
              <label class="md-control-label">Password</label>
            </div>
            <div class="md-form-group md-custom-controls">
              <label class="custom-control custom-control-primary custom-checkbox">
                <input class="custom-control-input" type="checkbox" checked="checked">
                <span class="custom-control-indicator"></span>
                <span class="custom-control-label">Keep me signed in</span>
              </label>
              <span aria-hidden="true"> · </span>
              <a href="reset_pass.php">Forgot password?</a>
            </div>
            <button class="btn btn-primary btn-block" type="submit" value="Login" id="login_button">Sign in</button>
          </form>
        </div>
      </div>
      <div class="login-footer">
        Don't have an account?, contact your supervisor.</a>
      </div>
    </div>
    <script src="system/js/vendor.min.js"></script>
    <script src="system/js/elephant.min.js"></script>
	<script src="main.js"></script>
	<script type="text/javascript" language="javascript" src="comprobar.js"></script>
	<script src="jquery-3.2.1.min.js"></script>
    <script>
      (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');
      ga('create', 'UA-83990101-1', 'auto');
      ga('send', 'pageview');
    </script>
  </body>
</html>