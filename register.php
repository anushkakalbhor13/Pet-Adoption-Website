<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy - Register</title>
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

.container {
    max-width: 2000px;
    margin: 10 auto;
    padding: 5px;
    border-radius:8px;
    box-sizing: border-box;
}

footer {
    background-color: #382e27;
    color: #fff;
    text-align: center;
    padding: 20px 0;
    margin-top: 20px;
    border-radius: 8px;
}

footer p {
    margin: 0;
}

nav .left-links,
nav .right-links {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

nav {
    background-color: #382e27;
    padding: 10px 50px;
    text-align: center;
    color: #fff;
    display: flex;
    justify-content: space-between;
}
nav a {
    color: #fff;
    text-decoration: none;
    margin: 0 15px;
    font-size: 1.2em;
}

.header, .top-section {
    text-align: center;
    margin-bottom: 20px;
    padding: 40px 40px;
    border-radius: 10px;
    background-color: #744f32;
}

.container1 {
    color: #fff;
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

h1 {
    font-size: 36px;
    font-weight: bold;
    color: #fff;
    margin-bottom: 10px;
}

.bottom-section {
    color: hsl(0, 0%, 4%);
    background-color: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.pet-images {
    display: flex;
    justify-content:space-evenly;
    margin-bottom: 20px;
}

.pet-image {
    width: 120px;
    height: auto;
}

fieldset {
    border: none;
    padding: 0;
    margin: 0;
    margin-bottom: 20px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"],
select {
    width: calc(100% - 20px);
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
    background-color: #f9f9f9;
}

button {
    background-color: #744f32;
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

.login-link {
    text-align: center;
    margin-top: 20px;
    color: #666;
}

</style>
</head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = test_input($_POST['username']);
    $email = test_input($_POST['email']);
    $pass = test_input($_POST['pass']); 
    $adr = test_input($_POST['adr']);
    $pincode = test_input($_POST['pincode']);
    $phone = intval(test_input($_POST['phone'])); 

    $servername = "localhost";
    $user_name = "Anu";
    $password = "Anushka@13";
    $dbname = "pet_care"; 

    // Create connection
    $conn = new mysqli($servername, $user_name, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";

    // Prepare SQL statement
    $sql = "INSERT INTO usr_tbl (username, email, pass, adr, pincode, phone) VALUES ('$username', '$email', '$pass', '$adr', '$pincode', '$phone')";

    // Execute SQL statement
    if ($conn->query($sql) === TRUE) { 
        echo "  "; 
        header("Location: login.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

function test_input($data)
{
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data;
}
?>
    <div class="container">
        <div class="header">
            <h1>Register Now!</h1>
        </div>

        <nav>
            <div class="left-links">
                <a href="index.php">Home</a>
                <a href="contact us.php">Contact Us</a>
                <a href="shop.php">Shop Items</a>
                <a href="search.php">Search for Pets</a>
                <a href="services.php">Our Services</a>
            </div>
            <div class="right-links">
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>
        </nav>

<main>
<div class="container1"> 
    <div class="bottom-section">
    <form action="register.php" method="POST">
        <div class="pet-images">
            <img src="c.png" alt="Cat" class="pet-image">
            <span><h2>Register Now</h2></span>
            <img src="d.png" alt="Dog" class="pet-image">
        </div>
        
            <fieldset>
                <label for="username">Name:</label>
                <input type="text" id="username" name="username" required placeholder="Enter your name">
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter your Email ID">

                <label for="password">Password:</label>
                <input type="password" id="pass" name="pass" required placeholder="Enter password" autocomplete="new-password">
                
                <label for="adr">Address:</label>
                <input type="text" id="adr" name="adr" required placeholder="Enter your address">
                
                <label for="pincode">Pincode:</label>
                <input type="text" id="pincode" name="pincode" required placeholder="Enter your pincode">
                
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                
                <label for="pets_owned">Number of Pets Owned:</label>
                <input type="number" id="pets_owned" name="pets_owned" min="0" required ><br><br>
                
                <label for="preferred_species">Preferred Pet Species:</label>
                <select id="preferred_species" name="preferred_species" required>
                    <option value="dog">Dog</option>
                    <option value="cat">Cat</option>
                    <option value="bird">Bird</option>
                    <option value="rabbit">Rabbit</option>
                    <option value="other">Other</option>
                </select>
                
                <button id="button" type="submit">Register</button>
            </fieldset>

            <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</main>



<script>
    //Username - onUserInput()
    var username = document.getElementById('username');
    var validUsername = false;
    username.addEventListener('input', onUsernameInput);

    function onUsernameInput(event) {
        validUsername = event.target.value.length > 5;
        username.style.borderColor = validUsername ? 'green': 'red';
    }

    //Password - onPassInput()
    var pass = document.getElementById('password');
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

<script>
    // Function to handle adding items to the cart
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const price = parseFloat(this.getAttribute('data-price'));
            addToCart(name, price);
            updateCartCount();
        });
    });

    // Function to add items to the cart
    function addToCart(name, price) {
        // Initialize or retrieve cart from localStorage
        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];

        // Add item to cart
        cart.push({ name, price });
        localStorage.setItem('cart', JSON.stringify(cart));
        alert(`"${name}" has been added to your cart!`);
    }


    function updateCartCount() {

        let cart = localStorage.getItem('cart');
        cart = cart ? JSON.parse(cart) : [];


        const cartCount = cart.length;
        document.getElementById('cart-count').innerText = cartCount;
    }


    updateCartCount();
</script>
<footer>
        <p>Contact Us: contact@adoptafurrybuddy.com</p>
    </footer>
</body>
</html>
