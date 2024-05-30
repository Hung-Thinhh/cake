<head>
<<<<<<< HEAD
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link rel="stylesheet" type="text/css" href="../../MDB/css/mdb.min.css">
    <link rel="stylesheet" type="text/css" href="../../public/css/cliend/main.css">
=======
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
  <!-- MDB -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/MDB/css/mdb.min.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('/') ?>/public/css/cliend/main.css">
>>>>>>> b1f88a2656a1c374383c9cbee36f6bfbefc4fe46
</head>
<style>
    .remember {
        margin-top: 10px;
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
        <section class="w-100 p-4 d-flex justify-content-center pb-4">
            <form style="width: 22rem;" class="row g-3 " action="<?php echo base_url('login-user') ?>" method="POST">
                <!-- Email input -->

                <div class="row-md-4">
                    <div class="form-outline" data-mdb-input-init="" data-mdb-input-initialized="true">
                        <input type="text" name="username"
                            class="form-control <?php echo (form_error('username')) ? 'is-invalid' : ''; ?>"
                            id="validationCustom03" data-gtm-form-interact-field-id="1"
                            value="<?php echo $this->session->flashdata('username_value'); ?>">
                        <label for="validationCustom03" class="form-label" style="margin-left: 0px;">
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Tên đăng nhập</font>
                            </font>
                        </label>
                        <div class="invalid-feedback">
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Vui lòng cung cấp tên đăng nhập.</font>
                            </font>
                        </div>
                        <div class="form-notch">
                            <div class="form-notch-leading" style="width: 9px;"></div>
                            <div class="form-notch-middle" style="width: 68.8px;"></div>
                            <div class="form-notch-trailing"></div>
                        </div>
                    </div>
                </div>

                <!-- Password input -->
                <div class="row-md-4">
                    <div class="form-outline" data-mdb-input-init="" data-mdb-input-initialized="true">
                        <input type="password" name="password"
                            class="form-control <?php echo (form_error('password')) ? 'is-invalid' : ''; ?>"
                            id="validationCustom03" data-gtm-form-interact-field-id="1"
                            value="<?php echo $this->session->flashdata('password_value'); ?>">
                        <label for="validationCustom03" class="form-label" style="margin-left: 0px;">
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Mật khẩu</font>
                            </font>
                        </label>
                        <div class="invalid-feedback">
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Vui lòng nhập mật khẩu.</font>
                            </font>
                        </div>
                        <div class="form-notch">
                            <div class="form-notch-leading" style="width: 9px;"></div>
                            <div class="form-notch-middle" style="width: 68.8px;"></div>
                            <div class="form-notch-trailing"></div>
                        </div>
                    </div>
                </div>

                <!-- 2 column grid layout for inline styling -->
                <div class="row mb-4 remember">
                    <div class="col d-flex justify-content-center">
                        <!-- Checkbox -->
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="form2Example31" checked="">
                            <label class="form-check-label" for="form2Example31"> Remember me </label>
                        </div>
                    </div>

                    <div class="col">
                        <!-- Simple link -->
                        <a href="#!">Forgot password?</a>
                    </div>
                </div>

                <!-- Submit button -->
                <button type="submit" data-mdb-ripple-init="" class="btn btn-primary btn-block mb-4"
                    data-mdb-button-initialized="true">Sign in</button>

                <!-- Register buttons -->
                <div class="text-center">
                    <p>Not a member? <a href="#!">Register</a></p>
                    <p>or sign up with:</p>
                    <button type="button" data-mdb-button-init="" data-mdb-ripple-init=""
                        class="btn btn-link btn-floating mx-1" data-mdb-button-initialized="true">
                        <i class="fab fa-facebook-f"></i>
                    </button>

                    <button type="button" data-mdb-button-init="" data-mdb-ripple-init=""
                        class="btn btn-link btn-floating mx-1" data-mdb-button-initialized="true">
                        <i class="fab fa-google"></i>
                    </button>

                    <button type="button" data-mdb-button-init="" data-mdb-ripple-init=""
                        class="btn btn-link btn-floating mx-1" data-mdb-button-initialized="true">
                        <i class="fab fa-twitter"></i>
                    </button>

                    <button type="button" data-mdb-button-init="" data-mdb-ripple-init=""
                        class="btn btn-link btn-floating mx-1" data-mdb-button-initialized="true">
                        <i class="fab fa-github"></i>
                    </button>
                </div>
            </form>

        </section>
    </div>
</section>