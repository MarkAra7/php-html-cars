<?php
// classes/Car.php

class Car
{
    public $model;
    public $year;

    // Constructor to initialize car data
    public function __construct($model, $year)
    {
        $this->model = $model;
        $this->year = $year;
    }
}
