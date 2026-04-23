<?php

namespace App\Models;

class Car
{
    public $brand;
    public $model;
    public $year;
    public $color;

    public function __construct($brand, $model, $year, $color)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->color = $color;
    }

    public static function create($brand, $model, $year, $color)
    {
        return new self($brand, $model, $year, $color);
    }
}