<?php
class Game {
    private $id;
    private $title;
    private $publisher;
    private $genre;
    private $machines = [];
    
    function __get($name) {
        return $this->$name;
    }
    
    function __set($name, $value) {
        $this->$name = $value;
    }
    
    function addMachine($machine) {
        $this->machines[] = $machine;
    }
    
    function getMachines() {
        return $this->machines;
    }
}
?>