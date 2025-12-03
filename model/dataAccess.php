<?php
$pdo = new PDO("mysql:host=localhost;dbname=db_k2028673",
               "k2028673",
               "eejeesin",
               [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

function getAllMachines() {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM machines ORDER BY name");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function getMachineById($id) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM machines WHERE id = ?");
    $statement->execute([$id]);
    $statement->setFetchMode(PDO::FETCH_CLASS, "Machine");
    $result = $statement->fetch();
    return $result;
}

function getMachinesByType($type) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM machines WHERE type = ? ORDER BY name");
    $statement->execute([$type]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function getMachinesByManufacturer($manufacturer) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM machines WHERE manufacturer = ? ORDER BY name");
    $statement->execute([$manufacturer]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function getMachinesByYear($year) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM machines WHERE year = ? ORDER BY name");
    $statement->execute([$year]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function searchMachines($searchTerm) {
    global $pdo;
    $searchPattern = "%$searchTerm%";
    $statement = $pdo->prepare("SELECT * FROM machines WHERE name LIKE ? OR manufacturer LIKE ? ORDER BY name");
    $statement->execute([$searchPattern, $searchPattern]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function addNewMachine($machine) {
    global $pdo;
    $statement = $pdo->prepare("INSERT INTO machines (name, type, manufacturer, year, description) VALUES (?, ?, ?, ?, ?)");
    $statement->execute([$machine->name, $machine->type, $machine->manufacturer, $machine->year, $machine->description]);
}

function updateMachine($machine) {
    global $pdo;
    $statement = $pdo->prepare("UPDATE machines SET name = ?, type = ?, manufacturer = ?, year = ?, description = ? WHERE id = ?");
    $statement->execute([$machine->name, $machine->type, $machine->manufacturer, $machine->year, $machine->description, $machine->id]);
}

function getAllManufacturers() {
    global $pdo;
    $statement = $pdo->prepare("SELECT DISTINCT manufacturer FROM machines WHERE manufacturer IS NOT NULL ORDER BY manufacturer");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_COLUMN);
    return $results;
}

function getAllYears() {
    global $pdo;
    $statement = $pdo->prepare("SELECT DISTINCT year FROM machines WHERE year IS NOT NULL ORDER BY year DESC");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_COLUMN);
    return $results;
}

function getAllGames() {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM games ORDER BY title");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Game");
    return $results;
}

function getGameById($id) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM games WHERE id = ?");
    $statement->execute([$id]);
    $statement->setFetchMode(PDO::FETCH_CLASS, "Game");
    $result = $statement->fetch();
    return $result;
}

function getGamesByTitle($title) {
    global $pdo;
    $searchPattern = "%$title%";
    $statement = $pdo->prepare("SELECT * FROM games WHERE title LIKE ? ORDER BY title");
    $statement->execute([$searchPattern]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Game");
    return $results;
}

function getGamesByGenre($genre) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM games WHERE genre = ? ORDER BY title");
    $statement->execute([$genre]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Game");
    return $results;
}

function getGamesByPublisher($publisher) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM games WHERE publisher = ? ORDER BY title");
    $statement->execute([$publisher]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Game");
    return $results;
}

function getGamesByMachine($machine_id) {
    global $pdo;
    $statement = $pdo->prepare("
        SELECT g.* FROM games g
        INNER JOIN games_machines gm ON g.id = gm.game_id
        WHERE gm.machine_id = ?
        ORDER BY g.title
    ");
    $statement->execute([$machine_id]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Game");
    return $results;
}

function addNewGame($game) {
    global $pdo;
    $statement = $pdo->prepare("INSERT INTO games (title, publisher, genre) VALUES (?, ?, ?)");
    $statement->execute([$game->title, $game->publisher, $game->genre]);
    return $pdo->lastInsertId();
}

function updateGame($game) {
    global $pdo;
    $statement = $pdo->prepare("UPDATE games SET title = ?, publisher = ?, genre = ? WHERE id = ?");
    $statement->execute([$game->title, $game->publisher, $game->genre, $game->id]);
}

function getAllGenres() {
    global $pdo;
    $statement = $pdo->prepare("SELECT DISTINCT genre FROM games WHERE genre IS NOT NULL ORDER BY genre");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_COLUMN);
    return $results;
}

function getAllPublishers() {
    global $pdo;
    $statement = $pdo->prepare("SELECT DISTINCT publisher FROM games WHERE publisher IS NOT NULL ORDER BY publisher");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_COLUMN);
    return $results;
}

function getMachinesForGame($game_id) {
    global $pdo;
    $statement = $pdo->prepare("
        SELECT m.* FROM machines m
        INNER JOIN games_machines gm ON m.id = gm.machine_id
        WHERE gm.game_id = ?
        ORDER BY m.name
    ");
    $statement->execute([$game_id]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Machine");
    return $results;
}

function addGameMachineLink($game_id, $machine_id) {
    global $pdo;
    $statement = $pdo->prepare("INSERT INTO games_machines (game_id, machine_id) VALUES (?, ?)");
    $statement->execute([$game_id, $machine_id]);
}

function removeGameMachineLink($game_id, $machine_id) {
    global $pdo;
    $statement = $pdo->prepare("DELETE FROM games_machines WHERE game_id = ? AND machine_id = ?");
    $statement->execute([$game_id, $machine_id]);
}

function clearGameMachineLinks($game_id) {
    global $pdo;
    $statement = $pdo->prepare("DELETE FROM games_machines WHERE game_id = ?");
    $statement->execute([$game_id]);
}

function getAllBookings() {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM bookings ORDER BY booking_date DESC");
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Booking");
    return $results;
}

function getBookingById($id) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $statement->execute([$id]);
    $statement->setFetchMode(PDO::FETCH_CLASS, "Booking");
    $result = $statement->fetch();
    return $result;
}

function getBookingsByEmail($email) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM bookings WHERE customer_email = ? ORDER BY booking_date DESC");
    $statement->execute([$email]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Booking");
    return $results;
}

function getBookingsByMachine($machine_id) {
    global $pdo;
    $statement = $pdo->prepare("SELECT * FROM bookings WHERE machine_id = ? ORDER BY booking_date");
    $statement->execute([$machine_id]);
    $results = $statement->fetchAll(PDO::FETCH_CLASS, "Booking");
    return $results;
}

function addNewBooking($booking) {
    global $pdo;
    $statement = $pdo->prepare("INSERT INTO bookings (machine_id, booking_date, customer_name, customer_email) VALUES (?, ?, ?, ?)");
    $statement->execute([$booking->machine_id, $booking->booking_date, $booking->customer_name, $booking->customer_email]);
}

function checkMachineAvailability($machine_id, $date) {
    global $pdo;
    $statement = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE machine_id = ? AND booking_date = ?");
    $statement->execute([$machine_id, $date]);
    $count = $statement->fetchColumn();
    return $count == 0; // Returns true if available (no bookings found)
}

?>