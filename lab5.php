
<?php

// Базовий клас Крапка
class Point {
    protected $x;
    protected $y;

    // Конструктор
    public function __construct($x = 0, $y = 0) {
        $this->x = $x;
        $this->y = $y;
        echo "Створено крапку<br>";
    }

    // Деструктор
    public function __destruct() {
        echo "Видалено крапку<br>";
    }

    public function display() {
        echo "Координати крапки: X = {$this->x}, Y = {$this->y}<br>";
    }

    // Перепризначення
    public function setCoordinates($x, $y) {
        $this->x = $x;
        $this->y = $y;
    }
}

// Похідний клас Кольорова крапка
class ColoredPoint extends Point {
    private $color;

    // Конструктор
    public function __construct($x = 0, $y = 0, $color = "червоний") {
        parent::__construct($x, $y);
        $this->color = $color;
        echo "Створено кольорову крапку<br>";
    }

    // Деструктор
    public function __destruct() {
        echo "Видалено кольорову крапку<br>";
        parent::__destruct();
    }

    // Перевизначена функція виведення
    public function display() {
        echo "Кольорова крапка: X = {$this->x}, Y = {$this->y}, колір = {$this->color}<br>";
    }

    // Перепризначення кольору
    public function setColor($color) {
        $this->color = $color;
    }

    // Виведення крапки на екран
    public function show() {
        $this->display();
    }
}

// Створення об'єктів
echo "<h3>Результат</h3>";

// Звичайна крапка
$point1 = new Point();
$point1->display();

$point2 = new Point(10, 20);
$point2->display();

// Кольорова крапка
$point3 = new ColoredPoint();
$point3->show();

$point4 = new ColoredPoint(5, 15, "синій");
$point4->show();

// Зміна координат і кольору
echo "<br><b>Після зміни параметрів:</b><br>";

$point4->setCoordinates(30, 40);
$point4->setColor("зелений");
$point4->show();

?>
