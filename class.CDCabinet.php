<?php
class CDCabinet extends product{
    private $capacity;
    private $model;

    function __construct($price, $discount, $capacity, $model){
    $this->price = $price + ($price * 0.15);
    $this->discount = $discount;
    $this->capacity = $capacity;
    $this->model = $model;
    }

    public function getCapacity()
    {
    return $this->capacity;
    }
    public function setCapacity($capacity)
    {
    $this->capacity = $capacity;
    }
    public function getModel()
    {
    return $this->model;
    }
    public function setModel($model)
    {
    $this->model = $model;
    }
    }
?>