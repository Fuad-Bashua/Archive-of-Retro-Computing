<?php
class Machine {
    private $id;
    private $name;
    private $type;
    private $manufacturer;
    private $year;
    private $description;
    private $games = [];
    
    function __get($name) {
        return $this->$name;
    }
    
    function __set($name, $value) {
        $this->$name = $value;
    }
    
    function addGame($game) {
        $this->games[] = $game;
    }
    
    function getGames() {
        return $this->games;
    }
}
?>