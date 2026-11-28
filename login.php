
<?php
session_start();
if((!isset($_SESSION['user_id']))||
(!isset($_SESSION['user_name']))){ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

<div style="margin: 60px 377px; ">

    <div style="text-align: center; margin-bottom: 30px;">
        <p style="color: #ff6a3d; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 5px;"></p>

        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Login
        </h2>
    </div>


    <form action="login_process.php" method="POST">

     
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                email
            </label>

            <input
                type="email"
                name="email"
                placeholder="أدخل البريد الإلكتروني..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


       
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                password
            </label>

            <input
                type="password"
                name="password"
                placeholder="أدخل كلمة المرور..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


       
        <button
            type="submit"
            style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.3s;"
        >
            Login
        </button>
<p style="text-align:center;  margin-top: 2px;margin-right: 180px;">
              Don't have an account?
    <a href="register.php" style="color: #ff6a3d; text-decoration: none;">
        Register
    </a>
</p>
    </form>

</div>
<?php  }?>
</body>
</html>