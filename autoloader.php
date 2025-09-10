<?php
// autoloader.php

// Register the autoloader function
spl_autoload_register(function ($className) {
    // Assuming your classes are in the "classes" directory
    $classPath = __DIR__ . "/classes/{$className}.php";

    // Include the class file if it exists
    if (file_exists($classPath)) {
        include $classPath;
    }
});
