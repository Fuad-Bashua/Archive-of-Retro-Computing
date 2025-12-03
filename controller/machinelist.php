<?php
session_start();

require_once "../model/machine.php";
require_once "../model/dataAccess.php";


if (!isset($_SESSION["previousMachineSearch"])) {
    $_SESSION["previousMachineSearch"] = [];
}

if (!isset($_REQUEST["search"]) && !isset($_REQUEST["type"]) && !isset($_REQUEST["manufacturer"]) && !isset($_REQUEST["year"])) {

    $results = getAllMachines();
} else {
    if (isset($_REQUEST["search"]) && !empty($_REQUEST["search"])) {
        $search = $_REQUEST["search"];
        $_SESSION["previousMachineSearch"][] = $search;
        $results = searchMachines($search);
    } elseif (isset($_REQUEST["type"]) && !empty($_REQUEST["type"])) {
        $type = $_REQUEST["type"];
        $results = getMachinesByType($type);
    } elseif (isset($_REQUEST["manufacturer"]) && !empty($_REQUEST["manufacturer"])) {
        $manufacturer = $_REQUEST["manufacturer"];
        $results = getMachinesByManufacturer($manufacturer);
    } elseif (isset($_REQUEST["year"]) && !empty($_REQUEST["year"])) {
        $year = $_REQUEST["year"];
        $results = getMachinesByYear($year);
    } else {
        $results = getAllMachines();
    }
}

$allManufacturers = getAllManufacturers();

$allYears = getAllYears();

require_once "../view/machinelist_view.php";
?>