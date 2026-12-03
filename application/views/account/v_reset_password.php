<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style type="text/css">
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        form{
            font-family: "open sans";
            color: #fff;
        }
        section{
            position: relative;
            height: 100vh;
            width: 100%;
            background: url('<?php echo base_url('oneschool/images/cs.svg'); ?>');
            background-size: cover;
            background-position: center center;

        }
        .form-container{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(rgba(0,0,0,0.3),rgba(0,0,0,0.3));
            width: 380px;
            padding: 50px 30px;
            border-radius: 10px;
            box-shadow: 7px 7px 60px #000;
        }
        h3{
            text-transform: uppercase;
            font-size: 1em;
            text-align: center;
            margin-bottom: 2em;

        }
        .form-group input{
            width: 100%;
            display: block;
            padding: 10px;
            color: #222;
            border: none;
            outline: none;
            margin: 1em 0;

        }
        .form-group input[type="submit"]{
            display: block;
            width: 100%;
            height: 50px;
            border-radius: 25px;
            outline: none;
            border: none;
            background-image: linear-gradient(to right, black, orange, black);
            background-size: 200%;
            font-size: 1.2rem;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            margin: 1rem 0;
            cursor: pointer;
            transition: .5s;
        }
        .form-group input[type="submit"]:hover{
            opacity: 1;
        }
    </style>
</head>

<body>
    <section>
        <div class="form-container">
            <h3><font color="white">Reset Password</font></h3>
            <h3><font color="white">Hello <?php echo $nama_lengkap; ?>, Silakan isi password baru anda.</font></h3>
            <div role="form">
                <?php echo form_open('lupa_password/reset_password/token/' . $token); ?>
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control" value="<?php echo set_value('password'); ?>" />
                    <p> <?php echo form_error('password'); ?> </p>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="passconf" class="form-control" value="<?php echo set_value('passconf'); ?>" />
                    <p> <?php echo form_error('passconf'); ?> </p>
                </div>
                <div class="form-group">
                    <input type="submit" name="btnSubmit" value="Reset" />
                </div>
                <hr class="my-4">
				<div class="link">
					<a href="<?php echo base_url('auth/login'); ?>"><font color="white"><center>Kembali</center></font></a>
				</div>
            </div>
        </div>
    </section>
</body>

</html> 