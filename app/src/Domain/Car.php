<?php

namespace App\Domain;

class Car
{
    private $id;
    private $brand;
    private $model;
    private $engine_capacity;
    private $horsepower;
    private $mileage;
    private $manifacture_year;
    private $transmision;
    private $fuel_type;
    private $points_required;
    private $price_per_day;
    private $amount;
    private $colors; //list of colors
    private $images; // list of img sources

    public function getId(): int
    {
        return $this->id;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getEngineCapacity(): float
    {
        return $this->engine_capacity;
    }

    public function getHorsepower(): float
    {
        return $this->horsepower;
    }

    public function getMileage(): float
    {
        return $this->mileage;
    }

    public function getManifactureYear(): int
    {
        return $this->manifacture_year;
    }

    public function getTransmision(): string
    {
        return $this->transmision;
    }

    public function getFuelType(): string
    {
        return $this->fuel_type;
    }

    public function getPointsRequired(): int
    {
        return $this->points_required;
    }

    public function getPricePerDay(): float
    {
        return $this->price_per_day;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function setColors($colors)
    {
        $this->colors = $colors;
    }

    public function getColors(): array
    {
        return $this->colors;
    }

    public function getImages()
    {
        return $this->images;
    }
    public function setImages($images)
    {
        $this->images = $images;
    }
}
