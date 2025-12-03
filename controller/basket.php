<?php
session_start();

require_once "../model/machine.php";
require_once "../model/booking.php";
require_once "../model/dataAccess.php";

if (!isset($_SESSION["basket"])) {
    $_SESSION["basket"] = [];
}

if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "add") {
    $machine_id = $_REQUEST["machine_id"];
    $booking_date = $_REQUEST["booking_date"];
    $basketItem = [
        'machine_id' => $machine_id,
        'booking_date' => $booking_date
    ];
    
    $_SESSION["basket"][] = $basketItem;
}

if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "remove") {
    $index = $_REQUEST["index"];
    if (isset($_SESSION["basket"][$index])) {
        array_splice($_SESSION["basket"], $index, 1);
    }
}

if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "clear") {
    $_SESSION["basket"] = [];
}

if (isset($_REQUEST["action"]) && $_REQUEST["action"] == "checkout") {
    $customer_name = $_REQUEST["customer_name"];
    $customer_email = $_REQUEST["customer_email"];
    
    foreach ($_SESSION["basket"] as $item) {
        $booking = new Booking();
        $booking->machine_id = $item['machine_id'];
        $booking->booking_date = $item['booking_date'];
        $booking->customer_name = $customer_name;
        $booking->customer_email = $customer_email;
        
        addNewBooking($booking);
    }
    
    $_SESSION["basket"] = [];
    $_SESSION["checkout_success"] = true;
}

$basketWithDetails = [];
foreach ($_SESSION["basket"] as $item) {
    $machine = getMachineById($item['machine_id']);
    $basketWithDetails[] = [
        'machine' => $machine,
        'booking_date' => $item['booking_date']
    ];
}

$checkout_success = false;
if (isset($_SESSION["checkout_success"])) {
    $checkout_success = true;
    unset($_SESSION["checkout_success"]);
}

require_once "../view/basket_view.php";
?>