<!doctype html>
<html>
<head>
    <title>Machine List - ARC@KU</title>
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
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th {
            background-color: #007bff;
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
        .booking-form {
            display: inline-block;
        }
        .booking-form input[type="date"] {
            padding: 5px;
            margin-right: 5px;
        }
        .booking-form input[type="submit"] {
            padding: 5px 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <h1>ARC@KU - Retro Computing Machines</h1>
    
    <div class="nav-links">
        <a href="machinelist.php">Machines</a>
        <a href="gamelist.php">Games</a>
        <a href="basket.php">View Basket</a>
    </div>

    <div class="search-section">
        <h2>Search & Filter Machines</h2>
        
        <form method="post" action="machinelist.php" class="search-form">
            <input type="text" name="search" placeholder="Search by name or manufacturer"/>
            <input type="submit" value="Search"/>
        </form>
        
        <form method="post" action="machinelist.php" class="search-form">
            <select name="type">
                <option value="">Filter by type...</option>
                <option value="computer">Computer</option>
                <option value="console">Console</option>
            </select>
            <input type="submit" value="Filter"/>
        </form>
        
        <form method="post" action="machinelist.php" class="search-form">
            <select name="manufacturer">
                <option value="">Filter by manufacturer...</option>
                <?php foreach ($allManufacturers as $manufacturer): ?>
                <option value="<?= $manufacturer ?>"><?= $manufacturer ?></option>
                <?php endforeach ?>
            </select>
            <input type="submit" value="Filter"/>
        </form>
        
        <form method="post" action="machinelist.php" class="search-form">
            <select name="year">
                <option value="">Filter by year...</option>
                <?php foreach ($allYears as $year): ?>
                <option value="<?= $year ?>"><?= $year ?></option>
                <?php endforeach ?>
            </select>
            <input type="submit" value="Filter"/>
        </form>
        
        <form method="post" action="machinelist.php" class="search-form">
            <input type="submit" value="Show All"/>
        </form>
        
        <?php if (!empty($_SESSION["previousMachineSearch"])): ?>
        <div class="previous-searches">
            <strong>Previous searches:</strong>
            <?php foreach ($_SESSION["previousMachineSearch"] as $search): ?>
            <a href="machinelist.php?search=<?= urlencode($search) ?>"><?= $search ?></a>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Machine Name</th>
                <th>Type</th>
                <th>Manufacturer</th>
                <th>Year</th>
                <th>Book It</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $machine): ?>
            <tr>
                <td><?= $machine->name ?></td>
                <td><?= ucfirst($machine->type) ?></td>
                <td><?= $machine->manufacturer ?></td>
                <td><?= $machine->year ?></td>
                <td>
                    <form method="post" action="basket.php" class="booking-form">
                        <input type="hidden" name="action" value="add"/>
                        <input type="hidden" name="machine_id" value="<?= $machine->id ?>"/>
                        <input type="date" name="booking_date" required/>
                        <input type="submit" value="Add to Basket"/>
                    </form>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>