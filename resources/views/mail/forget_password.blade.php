<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="text-align: center; color: #333;">Forgot Password</h1>
        <p style="text-align: center; color: #666;">Click the link below to change your password:</p>
        <p style="text-align: center;">
            <a href="{{ url('forgot-password/' . $data['token']) }}" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px;">Change Password</a>
        </p>
        <p style="text-align: center; color: #999; font-size: 14px;">If you didn't request to change your password, you can ignore this email.</p>
    </div>

</body>
</html>
