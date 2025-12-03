<!doctype html>
<html>
<head>
    <title>Edit Game - ARC@KU Admin</title>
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
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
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
        .machines-checkboxes {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 3px;
            max-height: 300px;
            overflow-y: auto;
            background-color: #f8f9fa;
        }
        .machine-checkbox {
            margin-bottom: 10px;
        }
        .machine-checkbox label {
            font-weight: normal;
            cursor: pointer;
        }
        .machine-checkbox input[type="checkbox"] {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <h1>ARC@KU - Edit Game</h1>
    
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
        <strong>Success!</strong> Game has been updated.
        <a href="gamelist.php">View all games</a>
    </div>
    <?php endif ?>

    <div class="form-section">
        <h2>Edit Game</h2>
        
        <form method="post" action="editgame.php">
            <input type="hidden" name="id" value="<?= $game->id ?>"/>
            
            <div class="form-group">
                <label for="title">Game Title:</label>
                <input type="text" id="title" name="title" value="<?= $game->title ?>" required/>
            </div>
            
            <div class="form-group">
                <label for="publisher">Publisher:</label>
                <input type="text" id="publisher" name="publisher" value="<?= $game->publisher ?>" required/>
            </div>
            
            <div class="form-group">
                <label for="genre">Genre:</label>
                <input type="text" id="genre" name="genre" value="<?= $game->genre ?>" required/>
            </div>
            
            <div class="form-group">
                <label>Compatible Machines:</label>
                <div class="machines-checkboxes">
                    <?php foreach ($allMachines as $machine): ?>
                    <?php
                    $isChecked = false;
                    foreach ($gameMachines as $gameMachine) {
                        if ($gameMachine->id == $machine->id) {
                            $isChecked = true;
                            break;
                        }
                    }
                    ?>
                    <div class="machine-checkbox">
                        <label>
                            <input type="checkbox" name="machines[]" value="<?= $machine->id ?>" 
                                <?php if ($isChecked): ?>checked<?php endif ?>/>
                            <?= $machine->name ?> (<?= ucfirst($machine->type) ?>)
                        </label>
                    </div>
                    <?php endforeach ?>
                </div>
            </div>
            
            <input type="submit" name="update" value="Update Game"/>
        </form>
        
        <div class="admin-links">
            <a href="gamelist.php">Cancel and return to game list</a>
        </div>
    </div>

</body>
</html>