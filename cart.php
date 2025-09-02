<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy - Cart</title>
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

        .header, .top-section {
            text-align: center;
            margin-bottom: 20px;
            padding: 40px 40px;
            border-radius: 10px;
            background-color: #744f32;
        }
        
        h1 {
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 10px;
        }

        nav {
            background-color: #382e27;
            padding: 10px 50px;
            text-align: center;
            color: #fff;
            display: flex;
            justify-content: space-between;
        }

        nav .left-links,
        nav .right-links {
            display: flex;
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
            text-align: center;
        }

        footer {
            background-color: #382e27;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 500px;
            border-radius: 8px;
        }

        footer p {
            margin: 0;
        }
        
        .cart-container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .cart-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .cart-item p {
            margin: 0;
        }

        #clear-cart {
            background-color: #af784c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        #clear-cart:hover {
            background-color:rgb(239, 235, 230);
        }

        .cart-item span {
            font-weight: bold;
        }

        .cart-item button {
            background-color: #af784c;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .cart-item button:hover {
            background-color: #744f32;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Shopping Cart</h1>
    </div>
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
        <a href="cart.php">Cart <span id="cart-count">0</span></a>
    </div>
</nav>
<main>
    <div class="cart-container">
            <div id="cart-items"></div>
            <p>Total: $<span id="cart-total">0</span></p>
            <button id="clear-cart">Clear Cart</button>
        </div>
</main>

<footer>
        <p>Contact Us: contact@adoptafurrybuddy.com</p>
    </footer>
<script>
        function updateCartUI() {
            const cartItemsList = document.getElementById('cart-items');
            const cartTotal = document.getElementById('cart-total');
            cartItemsList.innerHTML = '';
            let total = 0;

            let cart = localStorage.getItem('cart');
            cart = cart ? JSON.parse(cart) : [];
            let previousName = '';

            cart.forEach((item, index) => {
                // Create a container for each item
                const itemContainer = document.createElement('div');
                itemContainer.classList.add('cart-item');
                itemContainer.style.border = '1px solid #ccc';
                itemContainer.style.borderRadius = '5px';
                itemContainer.style.padding = '10px';
                itemContainer.style.marginBottom = '10px';

                // Check if the current name is the same as the previous one
                const nameToDisplay = (item.name === previousName) ? '' : item.name + ' - ';
                previousName = item.name;

                const productName = document.createElement('span');
                productName.textContent = nameToDisplay + `$${item.price.toFixed(2)}`;

                const deleteButton = document.createElement('button');
                deleteButton.textContent = 'Delete';
                deleteButton.addEventListener('click', () => {
                    deleteItem(index);
                });

                itemContainer.appendChild(productName);
                itemContainer.appendChild(deleteButton);
                cartItemsList.appendChild(itemContainer); 
                total += item.price;
            });

            cartTotal.textContent = total.toFixed(2);
        }

        function deleteItem(index) {
            let cart = localStorage.getItem('cart');
            cart = cart ? JSON.parse(cart) : [];
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI(); // Update cart UI after deleting an item
            updateCartCount(); // Update cart count after deleting an item
        }

        document.getElementById('clear-cart').addEventListener('click', () => {
            localStorage.removeItem('cart');
            updateCartUI(); // Update cart UI after clearing the cart
            updateCartCount(); // Update cart count after clearing the cart
        });

        function updateCartCount() {
            let cart = localStorage.getItem('cart');
            cart = cart ? JSON.parse(cart) : [];
            const cartCount = cart.length;
            document.getElementById('cart-count').innerText = cartCount;
        }

        updateCartUI();
        updateCartCount();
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
        document.getElementById('cart-count').innerText = `(${cartCount})`; // Add parentheses
    }


    updateCartCount();
</script>
</body>
</html>