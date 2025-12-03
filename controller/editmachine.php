<?php
require_once "../model/machine.php";
require_once "../model/dataAccess.php";

if (isset($_REQUEST["update"])) {
    
    $id = $_REQUEST["id"];
    $name = $_REQUEST["name"];
    $type = $_REQUEST["type"];
    $manufacturer = $_REQUEST["manufacturer"];
    $year = $_REQUEST["year"];
    $description = $_REQUEST["description"];

    $machine = new Machine();
    $machine->id = $id;
    $machine->name = $name;
    $machine->type = $type;
    $machine->manufacturer = $manufacturer;
    $machine->year = $year;
    $machine->description = $description;
    
    updateMachine($machine);
    
    $success = true;
}

if (isset($_REQUEST["id"])) {
    $machine_id = $_REQUEST["id"];
    $machine = getMachineById($machine_id);
} else {
    header("Location: machinelist.php");
    exit();
}

require_once "../view/editmachine_view.php";
?>