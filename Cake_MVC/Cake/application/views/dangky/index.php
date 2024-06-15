<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link rel="stylesheet" type="text/css" href="../../MDB/css/mdb.min.css">
    <link rel="stylesheet" type="text/css" href="../../public/css/cliend/main.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/MDB/css/mdb.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/public/css/cliend/main.css">

</head>
<style>
    .container-wrap {
        max-width: 350px;
        background: #ff80ab;
        background: linear-gradient(0deg, rgb(255, 255, 255) 0%, rgb(244, 247, 251) 100%);
        border-radius: 40px;
        padding: 25px 35px;
        border: 5px solid rgb(255, 255, 255);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 30px 30px -20px;
        margin: 20px;
    }

    .heading {
        text-align: center;
        font-weight: 900;
        font-size: 30px;
        color: #ff80ab;
    }

    .form {
        margin-top: 20px;
    }

    .form .input {
        width: 100%;
        background: white;
        border: none;
        padding: 15px 20px;
        border-radius: 20px;
        margin-top: 15px;
        box-shadow: #cff0ff 0px 10px 10px -5px;
        border-inline: 2px solid transparent;
    }

    .form .input::-moz-placeholder {
        color: rgb(170, 170, 170);
    }

    .form .input::placeholder {
        color: rgb(170, 170, 170);
    }

    .form .input:focus {
        outline: none;
        border-inline: 2px solid #12B1D1;
    }

    .form .forgot-password {
        display: block;
        margin-top: 10px;
        margin-left: 10px;
    }

    .form .forgot-password a {
        font-size: 11px;
        color: #ff00a7;
        text-decoration: none;
    }

    .form .login-button {
        display: block;
        width: 100%;
        font-weight: bold;
        background: linear-gradient(45deg, #ff80ab 0%, #ff80ab 100%);
        color: white;
        padding-block: 15px;
        margin: 20px auto;
        border-radius: 20px;
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 20px 10px -15px;
        border: none;
        transition: all 0.2s ease-in-out;
    }

    .form .login-button:hover {
        transform: scale(1.03);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 23px 10px -20px;
    }

    .form .login-button:active {
        transform: scale(0.95);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 15px 10px -10px;
    }

    .social-account-container {
        margin-top: 25px;
        text-align: center;
        font-size: 17px;
    }

    .social-account-container .title {
        /* display: block; */
        text-align: center;
        font-size: 15px;
        color: rgb(66 33 45);
    }

    .social-account-container .social-accounts {
        width: 100%;
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 5px;
    }

    .social-account-container .social-accounts .social-button {
        background: linear-gradient(45deg, rgb(0, 0, 0) 0%, rgb(112, 112, 112) 100%);
        border: 5px solid white;
        padding: 5px;
        border-radius: 50%;
        width: 40px;
        aspect-ratio: 1;
        display: grid;
        place-content: center;
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 12px 10px -8px;
        transition: all 0.2s ease-in-out;
    }

    .social-account-container .social-accounts .social-button .svg {
        fill: white;
        margin: auto;
    }

    .social-account-container .social-accounts .social-button:hover {
        transform: scale(1.2);
    }

    .social-account-container .social-accounts .social-button:active {
        transform: scale(0.9);
    }

    .agreement {
        /* display: block; */
        text-align: center;
        margin-top: 15px;
        font-size: 14px;

    }

    .agreement a {
        text-decoration: none;
        color: #ff00a7;
        font-size: 14px;
    }
</style>
<section class="pb-4">
    <div class="border rounded-5">
        <?php
        if ($this->session->flashdata('message')) {
            ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('message') ?></div>
            <?php
        } elseif ($this->session->flashdata('error')) {
            ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error') ?></div>
            <?php
        }
        ?>
        <section>
            <div class="container-wrap mx-auto my-5">
                <div class="heading">Sign Up</div>
                <form class="form" action="<?php echo base_url('dangky-user') ?>" method="POST">
                    <input required="" class="input" type="text" name="username" id="email" placeholder="Username" value="<?php echo $this->session->flashdata('username_value') ?>">
                    <input required="" class="input" type="text" name="sdt" id="email" placeholder="Phone Numbers" value="<?php echo $this->session->flashdata('sdt_value') ?>">
                    <input required="" class="input" type="password" name="password" id="password"
                        placeholder="Password">
                        <input required="" class="input" type="password" name="password2" id="password"
                        placeholder="Re-password">
                    <!-- <span class="forgot-password"><a href="#">Forgot Password ?</a></span> -->
                    <input class="login-button" type="submit" value="Sign Up">

                </form>
                <div class="social-account-container">
                    <span class="title">Đã có tài khoản?</span><span class="agreement"><a href="/login">Sign In</a></span>
                   
                </div>
            </div>
        </section>