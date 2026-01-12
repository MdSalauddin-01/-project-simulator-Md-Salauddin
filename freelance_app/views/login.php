<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 5px; width: 300px; }
        input, button { width: 100%; margin-bottom: 10px; padding: 8px; }
    </style>
</head>
<body>

    <form action="../controllers/AuthController.php" method="POST">
        <h2>Login</h2>
        
        <label>Email</label>
        <input type="email" name="email" required>
        
        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login_btn">Login</button>
        
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>

</body>
</html>