
<?php

// Абстрактний базовий клас
abstract class Figure {

    // Абстрактний метод обчислення площі поверхні
    abstract public function surfaceArea();
}

// Клас Куб
class Cube extends Figure {
    private $a;

    public function __construct($a) {
        $this->a = $a;
    }

    public function surfaceArea() {
        return 6 * $this->a * $this->a;
    }
}

// Клас Паралелепіпед
class Parallelepiped extends Figure {
    private $x;
    private $y;

    public function __construct($x, $y) {
        $this->x = $x;
        $this->y = $y;
    }

    public function surfaceArea() {
        return 6 * $this->x * $this->y;
    }
}

// Клас Тетраедр
class Tetrahedron extends Figure {
    private $a;

    public function __construct($a) {
        $this->a = $a;
    }

    public function surfaceArea() {
        return pow($this->a, 2) * sqrt(3);
    }
}

// Клас Куля
class Sphere extends Figure {
    private $r;

    public function __construct($r) {
        $this->r = $r;
    }

    public function surfaceArea() {
        return 4 * pi() * pow($this->r, 2);
    }
}

// Створення масиву об'єктів абстрактного класу
$figures = [
    new Cube(5),
    new Parallelepiped(3, 4),
    new Tetrahedron(6),
    new Sphere(7)
];

// Виведення результатів
echo "<h2>Обчислення площі поверхні геометричних фігур</h2>";

$names = [
    "Куб",
    "Паралелепіпед",
    "Тетраедр",
    "Куля"
];

foreach ($figures as $index => $figure) {
    echo $names[$index] . ": ";
    echo "Площа поверхні = ";
    echo round($figure->surfaceArea(), 2);
    echo "<br>";
}

?>
