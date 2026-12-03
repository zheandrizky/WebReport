<!DOCTYPE html>
<html>
<head>
  <title><?php echo $pageTitle ?></title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('oneschool/css/login.css'); ?>">
  <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <img class="wave" src="<?php echo base_url('oneschool/images/waves.png'); ?>">
  <div class="container">
    <div class="img">
      <img src="<?php echo base_url('oneschool/images/work.svg'); ?>">
    </div>
    <div class="login-content">
      <form method="post">
        <?php if(validation_errors()): ?>
          <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
        <?php endif; ?>
        <?php if($message = $this->session->flashdata('message')): ?>
          <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
        <?php endif; ?>
        <img src="<?php echo base_url('oneschool/images/user.svg') ?>">
        <h2 class="title">Welcome</h2>
        <div class="input-div one">
          <div class="i">
            <i class="fas fa-user"></i>
          </div>
          <div class="div">
            <input id="username" name="username" type="text" class="form-control" placeholder="Username">
          </div>
        </div>
        <div class="input-div pass">
          <div class="i"> 
            <i class="fas fa-lock"></i>
          </div>
          <div class="div">
            <input id="password" type="password" name="password" class="form-control" placeholder="Password">
          </div>
        </div>
        <a href="<?php  echo base_url('Lupa_password'); ?>" style="text-align: left;">Reset Password</a>
        <input type="submit" name="login" class="btn btn-primary" value="Sign In">
        <a href="<?php echo base_url('');?>" >Back To Beranda</a>
      </form>
    </div>
  </div>
  <script type="text/javascript" src="<?php echo base_url('oneschool/js/main.js') ?>"></script>
</body>
</html>