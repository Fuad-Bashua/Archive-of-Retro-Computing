<?php
require_once "../model/game.php";
require_once "../model/machine.php";
require_once "../model/dataAccess.php";

if (isset($_REQUEST["update"])) {

    $id = $_REQUEST["id"];
    $title = $_REQUEST["title"];
    $publisher = $_REQUEST["publisher"];
    $genre = $_REQUEST["genre"];
    $machines = isset($_REQUEST["machines"]) ? $_REQUEST["machines"] : [];

    $game = new Game();
    $game->id = $id;
    $game->title = $title;
    $game->publisher = $publisher;
    $game->genre = $genre;
    
    updateGame($game);
    
    clearGameMachineLinks($id);
    foreach ($machines as $machine_id) {
        addGameMachineLink($id, $machine_id);
    }

    $success = true;
}


if (isset($_REQUEST["id"])) {

    $game_id = $_REQUEST["id"];
    $game = getGameById($game_id);
    $gameMachines = getMachinesForGame($game_id);

} else {

    header("Location: gamelist.php");
    exit();

}

$allMachines = getAllMachines();

require_once "../view/editgame_view.php";
?>