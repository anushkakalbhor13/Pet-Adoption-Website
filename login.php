<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy - Login</title>
    <link rel="stylesheet" href="common.css">
    <style>
                * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }


        main {
            padding: 20px;
            text-align: center;
        }

        h1 {
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 10px;
        }
        form {
            width: 300px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }


        fieldset {
            border: none;
            padding: 0;
            margin: 0;
            margin-bottom: 20px;
        }


        legend {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }


        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }


        input[type="text"],
        input[type="password"],
        {
            width: calc(100% - 10px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }


        input[type="checkbox"] {
            text-align: center;
            margin-left:20px;
            padding:12px 20px;
        }


        .remember-me {
            display: inline-block;
            vertical-align: middle;
        }


        button {
            background-color: #af784c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }


        button:hover {
            background-color: #a07145;
        }


        p {
            font-size: 0.9em;
        }


        a {
            color: #744f32;
            text-decoration: none;
        }

        footer {
            background-color: #382e27;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 100px;
            border-radius: 8px;
            width: 100%;
        }


        footer p {
            margin: 0;
        }

        nav {
            background-color:#382e27;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1.2em;
        }


        nav .left-links,
        nav .right-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }


        .container {
            max-width: 2000px;
            margin: 10 auto;
            padding: 5px;
            border-radius:8px;
            box-sizing: border-box;
        }

        .header, .top-section {
            text-align: center;
            margin-bottom: 20px;
            padding: 40px 40px;
            border-radius: 10px;
            background-color: #744f32;
        }
        

        .link-container {
            text-align: center;
            margin-top: 10px;
        }
        .link-container a {
            display: block;
            margin-bottom: 5px;
        }


        .cart-count {
            color: #fff;
            background-color: #ff0000;
            padding: 2px 5px;
            border-radius: 50%;
            font-size: 12px;
            margin-left: 5px;
        }


        .msg {
            color: red;
        }


        input[type="email"]:invalid,
        input[type="password"]:invalid {
            border-color: red;
        }


        .login-container {
            max-width: 360px;
            margin: 0 auto;
            padding: 40px 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }


        .login-container h1 {
            margin-bottom: 20px;
            color: #333;
        }


        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }


        .login-container button {
            background-color:#744f32;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }


        .login-container button:hover {
            background-color: #a07145;
        }


        .login-container .error-msg {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>
<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Database connection parameters
    $servername = "localhost";
    $username = "Anu";
    $password = "Anushka@13";
    $dbname = "pet_care";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get username/email and password from the form
    $username = $_POST['username'];
    $pass = $_POST['pass'];

    // Prepare SQL statement to fetch user from database
    $stmt = $conn->prepare("SELECT * FROM usr_tbl WHERE (username = ? OR email = ?)");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        // User found, check password
        $user = $result->fetch_assoc();
        if ($user['pass'] === $pass) {
            // Password is correct, set session variable to indicate login
            // Redirect to home page or any other page after successful login
            header("Location: index.php");
            exit();
        } else {
            // Invalid password, display error message
            echo '<script>alert("Invalid password!");</script>';
        }
    } else {
        // User not found, display error message
        echo '<script>alert("User not found!");</script>';
    }

    // Close prepared statement and database connection
    $stmt->close();
    $conn->close();
}
?>

<div class="container">
    <div class="header">
        <h1>Login</h1>
    </div>

    <div class="login-container">
    <fieldset>
        <form id="loginForm" action="index.php" method="post" onsubmit="return validateLoginForm()">
        <label for="username">Username:</label>
        <input type="email" id="username" name="username" placeholder="Email" required><br>
            <label for="password">Password:</label>
            <input type="password" id="pass" name="pass" placeholder="Password" required><br>


<button type="submit">Login</button>
</form>


<div style="display:inline-block; justify-content: space-between;">
    <label for="remember_me">Remember Me:</label>
    <input type="checkbox" id="remember_me" name="remember_me">
</div>
<div id="error-msg" class="error-msg"></div>


<p class="msg"></p>
</fieldset>
<div class="link-container">
<a href="forgot_password.php">Forgot your password?</a>
<a href="register.php">Don't have an account? Sign Up</a>
</div>
</div>
<br>
<script>
    //Username - onUserInput()
    var username = document.getElementById('username');
    var validUsername = false;
    username.addEventListener('input', onUsernameInput);

    function onUsernameInput(event) {
        validUsername = event.target.value.length > 5;
        username.style.borderColor = validUsername ? 'green': 'red';
    }

    var pass = document.getElementById('pass');
    var validPass = false;
    pass.addEventListener('input', onPassInput);

    function onPassInput(event) {
        validPass = /^(?=.[0-9])(?=.[!@#$%^&])[a-zA-Z0-9!@#$%^&]{6,16}$/.test(event.target.value);
        pass.style.borderColor = validPass ? 'green': 'red';
    }

    // Toggle Password
    var passwordInput = document.getElementById('password');
    var toggleButton = document.getElementById('toggle-password');

    toggleButton.addEventListener('click', function() {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text'; // Show password
            toggleButton.textContent = 'Hide Password';
        } else {
            passwordInput.type = 'password'; // Hide password
            toggleButton.textContent = 'Show Password';
        }
   });
</script>

<footer>
        <p>Contact Us: contact@adoptafurrybuddy.com</p>
</footer>

</body>
</html>
