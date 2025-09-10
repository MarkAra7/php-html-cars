<?php
// classes/CarCollection.php

class CarCollection
{
    private $cars = [];

    // Method to add a car to the collection
    public function addCar(Car $car)
    {
        $this->cars[] = $car;
    }

    // Method to generate an HTML list of cars
    public function generateCarList()
    {
        $html = "<ul class='car-list'>";
        foreach ($this->cars as $car) {
            $html .= "<li class='car-item'>{$car->model} ({$car->year})</li>";
        }
        $html .= "</ul>";
        return $html;
    }

    // Optional: Method to get the total number of cars in the collection
    public function getTotalCars()
    {
        return count($this->cars);
    }
}
