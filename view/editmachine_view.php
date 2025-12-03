<!doctype html>
<html>
<head>
    <title>Edit Machine - ARC@KU Admin</title>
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
        .form-section {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="number"], select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        input[type="submit"] {
            padding: 12px 30px;
            background-color: #ffc107;
            color: #333;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #e0a800;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .admin-links {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <h1>ARC@KU - Edit Machine</h1>
    
    <div class="nav-links">
        <a href="machinelist.php">Machines</a>
        <a href="gamelist.php">Games</a>
        <a href="basket.php">View Basket</a>
        <strong>Admin:</strong>
        <a href="addmachine.php">Add Machine</a>
        <a href="addgame.php">Add Game</a>
    </div>

    <?php if (isset($success) && $success): ?>
    <div class="success-message">
        <strong>Success!</strong> Machine has been updated.
        <a href="machinelist.php">View all machines</a>
    </div>
    <?php endif ?>

    <div class="form-section">
        <h2>Edit Machine</h2>
        
        <form method="post" action="editmachine.php">
            <input type="hidden" name="id" value="<?= $machine->id ?>"/>
            
            <div class="form-group">
                <label for="name">Machine Name:</label>
                <input type="text" id="name" name="name" value="<?= $machine->name ?>" required/>
            </div>
            
            <div class="form-group">
                <label for="type">Type:</label>
                <select id="type" name="type" required>
                    <option value="computer" <?php if ($machine->type == "computer"): ?>selected<?php endif ?>>Computer</option>
                    <option value="console" <?php if ($machine->type == "console"): ?>selected<?php endif ?>>Console</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="manufacturer">Manufacturer:</label>
                <input type="text" id="manufacturer" name="manufacturer" value="<?= $machine->manufacturer ?>" required/>
            </div>
            
            <div class="form-group">
                <label for="year">Year:</label>
                <input type="number" id="year" name="year" value="<?= $machine->year ?>" min="1970" max="2010" required/>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"><?= $machine->description ?></textarea>
            </div>
            
            <input type="submit" name="update" value="Update Machine"/>
        </form>
        
        <div class="admin-links">
            <a href="machinelist.php">Cancel and return to machine list</a>
        </div>
    </div>

</body>
</html>