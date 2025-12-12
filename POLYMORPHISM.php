<?php 

class Shape {
    public function area() {
        return 0;
    }
    
    public function perimeter() {
        return 0;
    }
}

class Circle extends Shape {
    private $radius;
    
    public function __construct($radius) {
        $this->radius = $radius;
    }
    
    // Override parent method
    public function area() {
        return pi() * $this->radius * $this->radius;
    }
    
    public function perimeter() {
        return 2 * pi() * $this->radius;
    }
}

class Rectangle extends Shape {
    private $width, $height;
   
    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }
    
    // Different implementation
    public function area() {
        return $this->width * $this->height;
    }
    
    public function perimeter() {
        return 2 * ($this->width + $this->height);
    }
}

// Polymorphic behavior
$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Circle(3),
    new Rectangle(5, 5)
];

foreach ($shapes as $shape) {
    // Same method call, different implementations
    echo "Area: ". $shape->area()."<br/>" . " Perimeter: " . $shape->perimeter()."<br/>". "\n";
}


?>