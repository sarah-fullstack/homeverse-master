<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Agent</title>
</head>

<body>

<div style="margin: 60px 377px;">

    <div style="text-align: center; margin-bottom: 30px;">

        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Add Agent
        </h2>

    </div>


    <form action="add-agent-process.php" method="POST" enctype="multipart/form-data">

       
        <div style="margin-bottom: 25px;">

            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                name
            </label>

            <input
                type="text"
                name="agent_name"
                placeholder="أدخل اسم الوكيل..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >

        </div>


       
        <div style="margin-bottom: 25px;">

            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                phone
            </label>

            <input
                type="text"
                name="agent_phone"
                placeholder="أدخل رقم الهاتف..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >

        </div>


        
        <div style="margin-bottom: 25px;">

            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                email
            </label>

            <input
                type="email"
                name="agent_email"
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
                name="agent_password"
                placeholder="أدخل كلمة المرور..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >

        </div>




        <button
            type="submit"
            name="Submit_Agent"
            style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer;" >
            Add Agent
        </button>

    </form>

</div>

</body>

</html>