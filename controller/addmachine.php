<?php
require_once "../model/machine.php";
require_once "../model/dataAccess.php";


if (isset($_REQUEST["submit"])) {

    $name = $_REQUEST["name"];
    $type = $_REQUEST["type"];
    $manufacturer = $_REQUEST["manufacturer"];
    $year = $_REQUEST["year"];
    $description = $_REQUEST["description"];
    
    $newMachine = new Machine();
    $newMachine->name = $name;
    $newMachine->type = $type;
    $newMachine->manufacturer = $manufacturer;
    $newMachine->year = $year;
    $newMachine->description = $description;
    
    addNewMachine($newMachine);

    $success = true;
}

require_once "../view/addmachine_view.php";
?>