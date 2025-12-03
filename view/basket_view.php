<!doctype html>
<html>
<head>
    <title>Booking Basket - ARC@KU</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        .nav-links {
            margin-bottom: 20px;
        }
        .nav-links a {
            margin-right: 15px;
            color: #007bff;
            text-decoration: none;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .basket-section {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-bottom: 20px;
        }
        th {
            background-color: #6c757d;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        input[type="submit"], button {
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 10px;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #c82333;
        }
        .checkout-btn {
            background-color: #28a745;
        }
        .checkout-btn:hover {
            background-color: #218838;
        }
        .clear-btn {
            background-color: #6c757d;
        }
        .clear-btn:hover {
            background-color: #5a6268;
        }
        .empty-basket {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .checkout-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .remove-btn {
            padding: 5px 10px;
            font-size: 12px;
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <h1>ARC@KU - Your Booking Basket</h1>
    
    <div class="nav-links">
        <a href="machinelist.php">Machines</a>
        <a href="gamelist.php">Games</a>
        <a href="basket.php">View Basket</a>
    </div>

    <?php if ($checkout_success): ?>
    <div class="success-message">
        <strong>Success!</strong> Your bookings have been confirmed. Thank you for using ARC@KU!
    </div>
    <?php endif ?>

    <div class="basket-section">
        <h2>Your Bookings</h2>
        
        <?php if (empty($_SESSION["basket"])): ?>
        <div class="empty-basket">
            <p><strong>Your basket is empty</strong></p>
            <p>Browse our <a href="machinelist.php">machines</a> and add some bookings!</p>
        </div>
        <?php else: ?>
        
        <table>
            <thead>
                <tr>
                    <th>Machine Name</th>
                    <th>Type</th>
                    <th>Manufacturer</th>
                    <th>Booking Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($basketWithDetails as $index => $item): ?>
                <tr>
                    <td><?= $item['machine']->name ?></td>
                    <td><?= ucfirst($item['machine']->type) ?></td>
                    <td><?= $item['machine']->manufacturer ?></td>
                    <td><?= $item['booking_date'] ?></td>
                    <td>
                        <form method="post" action="basket.php" style="display: inline;">
                            <input type="hidden" name="action" value="remove"/>
                            <input type="hidden" name="index" value="<?= $index ?>"/>
                            <input type="submit" value="Remove" class="remove-btn"/>
                        </form>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        
        <form method="post" action="basket.php" style="display: inline;">
            <input type="hidden" name="action" value="clear"/>
            <input type="submit" value="Clear Basket" class="clear-btn"/>
        </form>
        
        <div class="checkout-form">
            <h3>Complete Your Booking</h3>
            <form method="post" action="basket.php">
                <input type="hidden" name="action" value="checkout"/>
                
                <div class="form-group">
                    <label for="customer_name">Your Name:</label>
                    <input type="text" id="customer_name" name="customer_name" required/>
                </div>
                
                <div class="form-group">
                    <label for="customer_email">Your Email:</label>
                    <input type="email" id="customer_email" name="customer_email" required/>
                </div>
                
                <input type="submit" value="Complete Booking" class="checkout-btn"/>
            </form>
        </div>
        
        <?php endif ?>
    </div>

</body>
</html>