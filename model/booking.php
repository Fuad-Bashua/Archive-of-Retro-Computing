<?php
class Booking {
    private $id;
    private $machine_id;
    private $booking_date;
    private $customer_name;
    private $customer_email;
    
    function __get($name) {
        return $this->$name;
    }
    
    function __set($name, $value) {
        $this->$name = $value;
    }
}
?>