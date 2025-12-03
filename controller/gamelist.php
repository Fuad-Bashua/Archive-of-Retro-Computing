<?php
session_start();

require_once "../model/game.php";
require_once "../model/machine.php";
require_once "../model/dataAccess.php";

if (!isset($_SESSION["previousGameSearch"])) {
    $_SESSION["previousGameSearch"] = [];
}

if (!isset($_REQUEST["search"]) && !isset($_REQUEST["genre"]) && !isset($_REQUEST["machine"])) {

    $results = getAllGames();
} else {
    if (isset($_REQUEST["search"]) && !empty($_REQUEST["search"])) {
        $search = $_REQUEST["search"];
        $_SESSION["previousGameSearch"][] = $search;
        $results = getGamesByTitle($search);
    } elseif (isset($_REQUEST["genre"]) && !empty($_REQUEST["genre"])) {
        $genre = $_REQUEST["genre"];
        $results = getGamesByGenre($genre);
    } elseif (isset($_REQUEST["machine"]) && !empty($_REQUEST["machine"])) {
        $machine_id = $_REQUEST["machine"];
        $results = getGamesByMachine($machine_id);
    } else {
        $results = getAllGames();
    }
}

$allMachines = getAllMachines();

$allGenres = getAllGenres();

require_once "../view/gamelist_view.php";
?>