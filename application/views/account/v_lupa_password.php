<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style type="text/css">
        .login {
            margin: 250px auto;
            width: 400px;
            padding: 10px;
            border: 1px solid #ccc;
            background: lightblue;
        }
        input[type=text]{
            margin: 5px auto;
            width: 94%;
            padding: 10px;
        }
        input[type=submit] {
            margin 5px auto;
            float: right;
            padding: 5px;
            width: 100px;
            height: 35px;
            border: 1px solid #fff;
            color: #fff;
            background: red;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- <style>
        body {
            background-image: url('<?php //echo base_url('oneschool/images/langit.jpg'); ?>');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100% 100%
        }
    </style> -->
    <div class="login">
        <h2>Lupa Password</h2>
        <p>silakan masukkan alamat email anda. </p>
        <?php echo form_open('lupa_password'); ?>
        <?php
        // Cetak session   
        if ($this->session->flashdata('sukses')) {
            echo '<p class="warning" style="margin: 10px 20px;">' . $this->session->flashdata('sukses') . '</p>';
        }
        ?>
        <label>Email</label>
        <input type="text" name="email" value="<?php echo set_value('email'); ?>" />
        <p> <?php echo form_error('email'); ?> </p>
        <p>
            <input type="submit" name="btnSubmit" value="Submit" />
        </p>
    </div>
</body>

</html>  