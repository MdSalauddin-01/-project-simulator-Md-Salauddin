<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 5px; width: 300px; }
        input, select, button { width: 100%; margin-bottom: 10px; padding: 8px; }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>

    <form id="regForm" action="../controllers/AuthController.php" method="POST">
        <h2>Register</h2>
        
        <label>Username</label>
        <input type="text" name="username" id="username" required>
        
        <label>Email</label>
        <input type="email" name="email" id="email" required>
        
        <label>Password</label>
        <input type="password" name="password" id="password" required>
        
        <label>Role</label>
        <select name="role">
            <option value="freelancer">Freelancer</option>
            <option value="client">Client</option>
        </select>

        <button type="submit" name="register_btn">Sign Up</button>
        <p class="error" id="errorMsg"></p>
    </form>

    <script>
        document.getElementById("regForm").addEventListener("submit", function(event){
            let pass = document.getElementById("password").value;
            let errorMsg = document.getElementById("errorMsg");

            if(pass.length < 6) {
                errorMsg.innerText = "Password must be at least 6 characters!";
                event.preventDefault(); 
            }
        });
    </script>
</body>
</html>