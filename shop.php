<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoptaFurryBuddy - Shop</title>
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

        h1 {
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 10px;
        }

        main {
            padding: 20px;
            text-align: center;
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

        .container {
            max-width: 2000px;
            margin: 10 auto;
            padding: 5px;
            border-radius:8px;
            box-sizing: border-box;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
            text-align: left;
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
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        a {
            color: #fdf4ed;
            text-decoration: none;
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

        .shop-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 45px;
            justify-items: center;
            padding: 43px;
        }
        .product-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .product {
            width: 100%;
            max-width: 250px;
            margin: 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
            background-color: #fff;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .product img {
            width: 100%;
            height: 200px; /* Adjust height as needed */
            object-fit: cover;
            border-radius: 5px;
        }

        .product:hover {
            transform: scale(1.05);
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .product h2 {
            margin: 10px 0;
            font-size: 18px;
        }

        .product p {
            margin: 5px 0;
            font-size: 14px;
        }

        .product button {
            width:100%;
            background-color: #af784c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
            position:static
        }

        .product button:hover {
            background-color: #a07145;
        }

        .header, .top-section {
            text-align: center;
            margin-bottom: 20px;
            padding: 40px 40px;
            border-radius: 10px;
            background-color: #744f32;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Shop items for your lovely pets!!</h1>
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
                <a href="login.php">Logout</a>
                <a href="register.php">Register</a>
                <a href="cart.php">Cart <span id="cart-count">0</span></a>
            </div>
        </nav>
    </div>

    <div class="shop-container">
        <div class="product-container">
            <div class="product">    
            <div id="cart-items"></div>
            <img src="th (1).jpeg" alt="Pedigree">
            <h2>Pedigree</h2>
            <p>Pedigree Pro Mother & Pup Starter Large Breed - Dry Dog Food</p>
            <br>
            <p><B>Price: $30</B> </p>
            <button class="add-to-cart" data-id="1" data-name="Pedigree" data-price="30">Add to Cart</button>
        </div>
        </div>
        <div class="product">
        <div id="cart-items"></div>
            <img src="th (2).jpeg" alt="Feeder">
            <h2>Opets Automatic Feeder</h2>
            <p>Qpets 6 Meals Automatic Cat Dog Feeder Auto Pet Feeder With Programmable Timer </p>
            <p><B>Price:$165</B> </p>
            <button class="add-to-cart" data-id="2" data-name="Opets Automatic Feeder" data-price="165">Add to Cart</button>
        </div>
        <div class="product">
        <div id="cart-items"></div>
            <img src="th (3).jpeg" alt="ombo">
            <h2>Pet Bowl + Hair Comb  </h2>
            <p>SS PET MART (Combo Of 2) Imported Pet Pet Bowl + Hair Comb Grooming Kit For Dogs,Cats,Hamster </p>
            <p><B>Price:$52</B> </p>
            <button class="add-to-cart" data-id="3" data-name="Pet Bowl + Hair Comb " data-price="52">Add to Cart</button>
        </div>
        <div class="product">
        <div id="cart-items"></div>
            <img src="th (4).jpeg" alt="Feeder">
            <h2> Combo Grooming Kit </h2>
            <p>D&C PAWS Pet Combo Grooming Kit 2 in 1 Pet Massage Brush/Double Side Hair Brush,Cleaning Brush</p>
            <p><B>Price: $110</B> </p>
            <button class="add-to-cart" data-id="4" data-name=" Combo Grooming Kit " data-price="110">Add to Cart</button>
        </div>
        <div class="product">
            <img src="th (5).jpeg" alt="Food 1">
            <h2>PAWS Grooming Kit </h2>
            <p>D&C PAWS Grooming Kit - Long/Short Hair Dog Brush, Soothing Washing Dog Gloves, Brush ,Comb</p>
            <p><B>Price: $99</B> </p>
            <button class="add-to-cart" data-id="5" data-name="PAWS Grooming Kit" data-price="99">Add to Cart</button>
        </div>
        <div class="product">
            <img src="belt.jpg" alt="Food 2">
            <h2>Dog Belt Collar</h2>
            <p>PETWALE Orange & Grey Colourblocked Reflective Dog Belt Collar</p>
            <p><B>Price: $45</B> </p>
            <button class="add-to-cart" data-id="6" data-name="Dog Belt Collar" data-price="45">Add to Cart</button>
        </div>
        <div class="product">
            <img src="belt2.jpg" alt="Accessory 1">
            <h2>Buraq Dog Harness </h2>
            <p>Buraq Dog Harness | No Pull Dog Belt | Reflective Dog Vest Oxford Dog Training Harness </p>
            <p><B>Price:$79</B> </p>
            <button class="add-to-cart" data-id="7" data-name="Buraq Dog Harness " data-price="79">Add to Cart</button>
        </div>
        <div class="product">
            <img src="bfood.jpg" alt="Accessory 2">
            <h2>Panchee Pick Bird Food </h2>
            <p>JiMMy Pet Products Cockatiel Food Panchee Pick Bird Food for Cockatiel 2.4 Kg -4 packets</p>
            <p><B>Price: $30</B> </p>
            <button class="add-to-cart" data-id="8" data-name="Panchee Pick Bird Food" data-price="30">Add to Cart</button>
        </div>
        <div class="product">
            <img src="bhomes.jpg" alt="Accessory 1">
            <h2>Birds Gift Pack</h2>
            <p>Jainsons Pet Products® Bird Swing Toys, Birds Chew Toys with Hanging Bird Cage Toys with Ladder Nest for Small Parakeets, Cockatiels, Conures, Finches, Budgie, Parrots, Love Birds</p>
            <p><B>Price: $399</B> </p>
            <button class="add-to-cart" data-id="9" data-name="Birds Gift Pack" data-price="399">Add to Cart</button>
        </div>
        <div class="product">
            <img src="budgies.jpg" alt="Accessory 2">
            <h2>Boltz Bird Food for Budgies - 1.2 kg </h2>
            <p>Boltz Bird Food for Budgies - 1.2 kg | Natural & Healthy Premium Mix Seeds, | Daily Bird Budgies Food Seeds| All Life Stages</p>
            <p><B>Price: $40</B> </p>
            <button class="add-to-cart" data-id="10" data-name="Boltz Bird Food for Budgies - 1.2 kg" data-price="40">Add to Cart</button>
        </div>
        
        <div class="product">
            <img src="cage.jpg" alt="Accessory 1">
            <h2>Metal Dog Cage</h2>
            <p>JAINSONS PET PRODUCTS Metal Dog Cage-30 Inch (Sky Blue)</p>
            <br><br><br>
            <p><B>Price: $199</B> </p>
            <button class="add-to-cart" data-id="11" data-name="Metal Dog Cage" data-price="199">Add to Cart</button>
        </div>
        <div class="product">
            <img src="clothes.jpg" alt="Accessory 2">
            <h2>Dog Clothes</h2>
            <p>Soft wareable clothes.Warm-dry clothes. Winter wear</p>
            <br><br><br>
            <p><B>Price: $100</B> </p>
            <button class="add-to-cart" data-id="12" data-name="Dog Clothes" data-price="100">Add to Cart</button>
        </div>
        <div class="product">
            <img src="sanitizer.jpg" alt="Accessory 1">
            <h2>Petterati Pet Sanitizer: Floral (250ml)</h2>
            <p>BKC & Alcohol Free, Safe for Dogs & Cats. Kills 99.9% Germs, Enriched with Aloe Vera & Vitamin E, Gentle on Fur & Paws</p>
            <p><B>Price: $10</B> </p>
            <button class="add-to-cart" data-id="13" data-name="Petterati Pet Sanitizer: Floral (250ml)" data-price="10">Add to Cart</button>
        </div>
        <div class="product">
            <img src="tent.jpeg" alt="Accessory 2">
            <h2>Pet Cat Dog Cute House Bed</h2>
            <p>Biaobiao Caojiaxiaopu Pet Cat Dog Cute House Bed Mat Warm Soft Removeable Kennel Nest Pet Basket Tyteps Funny Fruit Pumpkin House For Cat Dog House</p>
            <p><B>Price: $499</B> </p>
            <button class="add-to-cart" data-id="14" data-name="Pet Cat Dog Cute House Bed" data-price="499">Add to Cart</button>
        </div>
    </div>
    </div>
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
        document.getElementById('cart-count').innerText = `(${cartCount})`; // Add parentheses
    }


    updateCartCount();
</script>

</body>
</html>
