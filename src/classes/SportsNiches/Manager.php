<?php

namespace SportsNiches;

abstract class Manager {
    protected $database;

    public function __construct() {
        $this->database = new Database();
    }
}
