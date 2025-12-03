<?php
require_once "../model/game.php";
require_once "../model/machine.php";
require_once "../model/dataAccess.php";

if (isset($_REQUEST["submit"])) {

    $title = $_REQUEST["title"];
    $publisher = $_REQUEST["publisher"];
    $genre = $_REQUEST["genre"];
    $machines = isset($_REQUEST["machines"]) ? $_REQUEST["machines"] : [];

    $newGame = new Game();
    $newGame->title = $title;
    $newGame->publisher = $publisher;
    $newGame->genre = $genre;

    $game_id = addNewGame($newGame);
    

    foreach ($machines as $machine_id) {
        addGameMachineLink($game_id, $machine_id);
    }
    
    $success = true;
}

$allMachines = getAllMachines();

require_once "../view/addgame_view.php";
?>