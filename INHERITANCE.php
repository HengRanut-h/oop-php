<?php 

// Parent/Base class
class Animal {
    protected $name;
    protected $age;
    
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    
    public function eat() {
        return $this->name . " is eating.";
    }
    
    public function sleep() {
        return $this->name . " is sleeping.";
    }
    
    // Final method - cannot be overridden
    final public function breathe() {
        return $this->name . " is breathing.";
    }
}

// Child/Derived class
class Dog extends Animal {
    private $breed;
    
    public function __construct($name, $age, $breed) {
        parent::__construct($name, $age); // Call parent constructor
        $this->breed = $breed;
    }
    
    // Method overriding - same name, different implementation
    public function eat() {
        return $this->name . " the " . $this->breed . " is eating dog food.";
    }
    
    // New method specific to Dog
    public function bark() {
        return $this->name . " says: Woof! Woof!";
    }
    
    public function getDetails() {
        return "Name: $this->name, Breed: $this->breed, Age: $this->age";
    }
}

// Another child class
class Cat extends Animal {


    public function meow() {
        return $this->name . " says: Meow!";
    }
    
    // Override sleep method
    public function sleep() {
        return $this->name . " is sleeping on the sofa.";
    }
}

// Usage
$dog = new Dog("Buddy", 3, "Golden Retriever");
$cat = new Cat("Whiskers", 2);

echo $dog->eat();        // Buddy the Golden Retriever is eating dog food.
echo'<br/>';
echo $dog->bark();       // Buddy says: Woof! Woof!
echo'<br/>';
echo $dog->breathe();    // Buddy is breathing. (from parent, cannot override)
echo'<br/>';
echo $dog->getDetails(); // Name: Buddy, Breed: Golden Retriever, Age: 3
echo'<br/>';
echo $cat->sleep();      // Whiskers is sleeping on the sofa.
echo'<br/>';
echo $cat->meow();       // Whiskers says: Meow!

?>