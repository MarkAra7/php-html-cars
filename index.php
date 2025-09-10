<!-- Header -->
<header>
    <h1>Car List OOP and CarCollection And Extra Classes</h1>
</header>

<?php
// index.php

// Include the autoloader
require_once 'autoloader.php';

// Create a new CarCollection object
$carCollection = new CarCollection();

// Create new Car objects and add them to the collection
$carCollection->addCar(new Car("Toyota Camry", 2020));
$carCollection->addCar(new Car("Honda Accord", 2021));
$carCollection->addCar(new Car("Ford Mustang", 2022));
$carCollection->addCar(new Car("Chevrolet Malibu", 2019));
$carCollection->addCar(new Car("BMW 3 Series", 2021));

// Display the car list
echo $carCollection->generateCarList();
?>


<!-- CSS Styling -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    /* Header styles */
    header {
        background-color: #333;
        color: white;
        padding: 20px 0;
        text-align: center;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 100;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    header h1 {
        font-size: 36px;
        margin: 0;
    }

    /* Add padding to the top of the body to prevent the content from being hidden under the fixed header */
    body {
        padding-top: 80px;
    }

    /* Car list styles */
    .car-list {
        list-style-type: none;
        padding: 0;
        max-width: 600px;
        margin: 20px auto;
    }

    .car-item {
        background-color: #fff;
        padding: 10px;
        margin: 5px 0;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-size: 18px;
        color: #555;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .car-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .car-item:odd {
        background-color: #e9e9e9;
    }
</style>