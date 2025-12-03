<!doctype html>
<html>
<head>
    <title>Game List - ARC@KU</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        .search-section {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .search-form {
            display: inline-block;
            margin-right: 20px;
            margin-bottom: 10px;
        }
        input[type="text"], select {
            padding: 8px;
            margin-right: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        input[type="submit"], button {
            padding: 8px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th {
            background-color: #28a745;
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
        .previous-searches {
            margin-top: 15px;
        }
        .previous-searches a {
            display: inline-block;
            margin-right: 10px;
            padding: 5px 10px;
            background-color: #e9ecef;
            color: #333;
            text-decoration: none;
            border-radius: 3px;
            margin-bottom: 5px;
        }
        .previous-searches a:hover {
            background-color: #dee2e6;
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
    </style>
</head>
<body>
    <h1>ARC@KU - Retro Games Library</h1>
    
    <div class="nav-links">
        <a href="machinelist.php">Machines</a>
        <a href="gamelist.php">Games</a>
        <a href="basket.php">View Basket</a>
    </div>

    <div class="search-section">
        <h2>Search & Filter Games</h2>
        
        <form method="post" action="gamelist.php" class="search-form">
            <input type="text" name="search" placeholder="Search by title"/>
            <input type="submit" value="Search"/>
        </form>
        
        <form method="post" action="gamelist.php" class="search-form">
            <select name="genre">
                <option value="">Filter by genre...</option>
                <?php foreach ($allGenres as $genre): ?>
                <option value="<?= $genre ?>"><?= $genre ?></option>
                <?php endforeach ?>
            </select>
            <input type="submit" value="Filter"/>
        </form>
        
        <form method="post" action="gamelist.php" class="search-form">
            <select name="machine">
                <option value="">Filter by machine...</option>
                <?php foreach ($allMachines as $machine): ?>
                <option value="<?= $machine->id ?>"><?= $machine->name ?></option>
                <?php endforeach ?>
            </select>
            <input type="submit" value="Filter"/>
        </form>
        
        <form method="post" action="gamelist.php" class="search-form">
            <input type="submit" value="Show All"/>
        </form>
        
        <?php if (!empty($_SESSION["previousGameSearch"])): ?>
        <div class="previous-searches">
            <strong>Previous searches:</strong>
            <?php foreach ($_SESSION["previousGameSearch"] as $search): ?>
            <a href="gamelist.php?search=<?= urlencode($search) ?>"><?= $search ?></a>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Game Title</th>
                <th>Publisher</th>
                <th>Genre</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $game): ?>
            <tr>
                <td><?= $game->title ?></td>
                <td><?= $game->publisher ?></td>
                <td><?= $game->genre ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>