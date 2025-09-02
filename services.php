<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy! - Services</title>
    <link rel="stylesheet" href="common.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f0f0;
            color: #333;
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
        

        nav {
            background-color: #382e27;
            padding: 10px 50px;
            text-align: center;
            color: #fff;
            display: flex;
            margin-bottom: 20px;
            justify-content: space-between;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1.2em;
        }

        main {
            padding: 20px;
        }

    
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #f9f5f5;
        }
        h2,p {
            text-align: center;
            margin-bottom: 20px;
        }

        .service {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .service h2 {
            margin-bottom: 10px;
        }

        .service p {
            margin-bottom: 20px;
        }

        .service img {
            display: block;
            margin: 0 auto;
            border-radius: 8px;
            margin-bottom: 10px;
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
        .page-options {
            text-align: center;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #121111;
            border-radius: 10px;
        }

        .page-options a {
            color: #fbf9f9;
            text-decoration:double;
            margin: 0 10px;
            transition: color 0.3s ease;
            font-weight:bolder;
        }

        .page-options a:hover {
            color: #a07145;
        }

        nav .left-links,
        nav .right-links
        {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .container2 {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            box-sizing: border-box;
        }


    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Our Services</h1>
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
        <div class="container2">
            <div class="service">
                <h2>Adoption Services</h2>
                <img src="adp.jpg" alt="Adoption" width="300">
                <p>We provide assistance in adopting pets of various species including dogs, cats, birds, and small animals. Our adoption process ensures that each pet finds a loving and caring home, matching them with compatible families based on their needs and preferences.</p>
            </div>
            
            <div class="service">
                <h2>Pet Care Consultation</h2>
                <img src="con.jpg" alt="Consultation" width="300">
                <p>Our experts offer personalized pet care consultation to help you understand your pet's needs and provide the best care possible. Whether you need advice on nutrition, behavior, or general well-being, our consultations are tailored to address your specific concerns and ensure the health and happiness of your furry friend.</p>
            </div>

            
            <div class="service">
                <h2>Veterinary Care</h2>
                <img src="pc.jpg" alt="Veterinary" width="300">
                <p>We collaborate with trusted veterinarians to ensure your pets receive the medical attention they require. From routine check-ups to emergency care, our veterinary services prioritize the health and well-being of your pets, offering comprehensive medical treatments and preventive care measures to keep them healthy and happy.</p>
            </div>
            
            <div class="service">
                <h2>Training Programs</h2>
                <img src="t.jpg" alt="Training" width="300">
                <p>Enroll your pet in our training programs designed to enhance their behavior and obedience skills. Our certified trainers use positive reinforcement techniques to teach your pets basic commands, address behavioral issues, and promote positive interactions, fostering a strong bond between you and your furry companion.</p>
            </div>
        </div>
    </main>

    <footer>
        <p>Contact Us: contact@adoptafurrybuddy.com</p>
    </footer>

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
</body>
</html>
