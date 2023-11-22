<?php include("../conn.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/main.css">
</head>

<body>
    <div class="model">
        <div class="model_warp">
            <form class="login_form" method="POST">
                <h3>Login</h3>
                <label class="login_label" for="username">Username:</label>
                <input type="text" name="username" class="login_form_input login" id="username">
                <label class="login_label" for="password">Password:</label>
                <input type="password" name="password" class="login_form_input Password" id="password">
                <div class="login_form_btn_container">
                    <button type="submit" class="login_form_btn">Go</button>
                </div>
            </form>
            <?php check($conn) ?>
        </div>
    </div>
</body>

</html>