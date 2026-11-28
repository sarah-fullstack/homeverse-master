<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
</head>

<body>

<div style="margin: 60px 377px; ">

    <div style="text-align: center; margin-bottom: 30px;">
        <p style="color: #ff6a3d; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 5px;"></p>

        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Create Account
        </h2>
    </div>
<form action="register_process.php" method="POST" enctype="multipart/form-data">

  
    <div style="margin-bottom: 25px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
            Name
        </label>

        <input 
            type="text" 
            name="name" 
            placeholder="أدخل اسمك..."
            required
            style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
        >
    </div>


    
    <div style="margin-bottom: 25px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
            Email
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
            Password
        </label>

        <input 
            type="password" 
            name="password" 
            placeholder="أدخل كلمة المرور..."
            required
            style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
        >
    </div>


    <!-- حقل رفع الصورة الشخصية المتناسق مع التصميم -->
    <div style="margin-bottom: 25px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
            Profile Image
        </label>

        <input 
            type="file" 
            name="image" 
            accept="image/*"
            style="width: 90%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px; background-color: #fff;"
        >
    </div>


    <!-- خيار تحديد نوع الحساب (Role) -->
    <div style="margin-bottom: 25px;">
        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
            Account Type
        </label>

        <select 
            name="role" 
            required
            style="width: 93%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px; background-color: #fff;"
        >
            <option value="user">user</option>
            <option value="agent">agent</option>
        </select>
    </div>


    <button 
        type="submit"
        style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.3s;"
    >
        Create Account
    </button>

</form>
</div>

</body>
</html>