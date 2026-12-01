<?php

namespace App\Models;


use App\Exceptions\NotFoundException;
use PDO;

class CarModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Car';

    public function getById(int $id)
    {    //geting car
        $query = "SELECT * FROM car WHERE id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $cars = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
        if (empty($cars)) {
            throw new NotFoundException();
        }
        $car = $cars[0];
        $carId = $car->getId();
        //geting car colors
        $query = "SELECT * FROM car_color WHERE car_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam('id', $carId, PDO::PARAM_INT);
        $statement->execute();
        $colors = $statement->fetchAll();
        $map = [];
        $map = [];
        foreach ($colors as  $c) {
            $map[] = $c['color'];
        }
        $car->setColors($map);

        //geting cars images
        $query = "SELECT * FROM car_image WHERE car_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam('id', $carId, PDO::PARAM_INT);
        $statement->execute();
        $images = $statement->fetchAll();
        $map = [];
        foreach ($images as  $i) {
            $map[] = $i['src'];
        }
        $car->setImages($map);
        return $car;
    }
    public function search(
        $brand,
        $model,
        $engine_capacity,
        $engine_capacity_criteria,
        $horsepower,
        $horsepower_criteria,
        $mileage,
        $mileage_criteria,
        $manifacture_year,
        $manifacture_year_criteria,
        $transmision,
        $fuel_type
    ) {
        $query = <<<SQL
            SELECT * FROM car WHERE
            brand LIKE :brand AND
            model LIKE :model AND 
            engine_capacity  $engine_capacity_criteria= :engine_capacity AND
            horsepower $horsepower_criteria= :horsepower AND
            mileage $mileage_criteria= :mileage AND
            manifacture_year $manifacture_year_criteria= :manifacture_year AND
            transmision LIKE :transmision AND
            fuel_type LIKE :fuel_type 
        SQL;

        $statement = $this->db->prepare($query);
        $statement->bindValue('brand', "%$brand%");
        $statement->bindValue('model', "%$model%");
        $statement->bindParam('engine_capacity', $engine_capacity, PDO::PARAM_INT);
        $statement->bindParam('horsepower', $horsepower, PDO::PARAM_INT);
        $statement->bindParam('mileage', $mileage, PDO::PARAM_INT);
        $statement->bindParam('manifacture_year', $manifacture_year, PDO::PARAM_STR);
        $statement->bindValue('transmision', "%$transmision%");
        $statement->bindValue('fuel_type', "%$fuel_type%");
        $statement->execute();

        $cars = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);

        $queryCarColors = "SELECT * FROM car_color WHERE car_id= :id";
        $statementCarColors = $this->db->prepare($queryCarColors);

        $queryCarImages = "SELECT * FROM car_image WHERE car_id= :id";
        $statementCarImages = $this->db->prepare($queryCarImages);
        foreach ($cars as $car) {
            $carId = $car->getId();
            //geting cars colors
            $statementCarColors->bindParam('id', $carId, PDO::PARAM_INT);
            $statementCarColors->execute();
            $colors = $statementCarColors->fetchAll();
            $map = [];
            foreach ($colors as  $c) {
                $map[] = $c['color'];
            }
            $car->setColors($map);
            //geting cars images
            $statementCarImages->bindParam('id', $carId, PDO::PARAM_INT);
            $statementCarImages->execute();
            $images = $statementCarImages->fetchAll();
            $map = [];
            foreach ($images as  $i) {
                $map[] = $i['src'];
            }
            $car->setImages($map);
        }
        return $cars;
    }


    public function getAll()
    {
        $query = <<<SQL
            SELECT * FROM car
        SQL;
        $statement = $this->db->prepare($query);
        $statement->execute();



        $cars = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);

        $queryCarColors = "SELECT * FROM car_color WHERE car_id= :id";
        $statementCarColors = $this->db->prepare($queryCarColors);

        $queryCarImages = "SELECT * FROM car_image WHERE car_id= :id";
        $statementCarImages = $this->db->prepare($queryCarImages);
        foreach ($cars as $car) {
            $carId = $car->getId();
            //geting cars colors
            $statementCarColors->bindParam('id', $carId, PDO::PARAM_INT);
            $statementCarColors->execute();
            $colors = $statementCarColors->fetchAll();
            $map = [];
            foreach ($colors as  $c) {
                $map[] = $c['color'];
            }
            $car->setColors($map);
            //geting cars images
            $statementCarImages->bindParam('id', $carId, PDO::PARAM_INT);
            $statementCarImages->execute();
            $images = $statementCarImages->fetchAll();
            $map = [];
            foreach ($images as  $i) {
                $map[] = $i['src'];
            }
            $car->setImages($map);
        }
        return $cars;
    }

    public function getNumberOfModels()
    {
        $query = "SELECT COUNT(*) AS numberOfModels FROM car ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $row = $statement->fetch();
        return $row['numberOfModels'];
    }
    public function getNumberOfAvailableCars()
    {
        $query = "SELECT SUM(amount) AS numberOfAvailableCars FROM car ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $row = $statement->fetch();
        return $row['numberOfAvailableCars'];
    }

    public function create(
        $brand,
        $model,
        $engine_capacity,
        $horsepower,
        $mileage,
        $manifacture_year,
        $transmision,
        $fuel_type,
        $points_required,
        $price_per_day,
        $amount
    ) {
        $query = <<<SQL
           INSERT INTO `car`(
                `brand`,
                `model`,
                `engine_capacity`,
                `horsepower`,
                `mileage`,
                `manifacture_year`,
                `transmision`,
                `fuel_type`,
                `points_required`,
                `price_per_day`,
                `amount`
                ) 
            VALUES (
                :brand,
                :model,
                :engine_capacity,
                :horsepower,
                :mileage,
                :manifacture_year,
                :transmision,
                :fuel_type,
                :points_required,
                :price_per_day,
                :amount)
        SQL;
        $statement = $this->db->prepare($query);
        $statement->bindValue("brand", $brand, PDO::PARAM_STR);
        $statement->bindValue("model", $model, PDO::PARAM_STR);
        $statement->bindValue("engine_capacity", $engine_capacity, PDO::PARAM_INT);
        $statement->bindValue("horsepower", $horsepower, PDO::PARAM_INT);
        $statement->bindValue("mileage", $mileage, PDO::PARAM_INT);
        $statement->bindValue("manifacture_year", $manifacture_year, PDO::PARAM_INT);
        $statement->bindValue("fuel_type", $fuel_type, PDO::PARAM_STR);
        $statement->bindValue("transmision", $transmision, PDO::PARAM_STR);
        $statement->bindValue("points_required", $points_required, PDO::PARAM_INT);
        $statement->bindValue("price_per_day", $price_per_day, PDO::PARAM_INT);
        $statement->bindValue("amount", $amount, PDO::PARAM_INT);
        $statement->execute();
    }

    public function getNumberOfImages($carId)
    {
        $query = "SELECT COUNT(*) AS number FROM car_image WHERE car_id=:id";
        $statement = $this->db->prepare($query);

        $statement->bindValue("id", $carId, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();
        return $row['number'];
    }
    public function addImage($carId, $src)
    {
        $query =    "INSERT INTO `car_image`(`src`, `car_id`) 
                    VALUES (:src,:id)";
        $statement = $this->db->prepare($query);

        $statement->bindValue("id", $carId, PDO::PARAM_INT);
        $statement->bindValue("src", $src, PDO::PARAM_STR);
        $statement->execute();
    }
    public function addColor($carId, $color)
    {
        $query =    "INSERT INTO `car_color`(`color`, `car_id`) 
                    VALUES (:color,:id)";
        $statement = $this->db->prepare($query);

        $statement->bindValue("id", $carId, PDO::PARAM_INT);
        $statement->bindValue("color", $color, PDO::PARAM_STR);
        $statement->execute();
    }
    public function setAmount($carId, $number)
    {
        $query =    "UPDATE car
                    SET amount = :number
                    WHERE id=:carId;";
        $statement = $this->db->prepare($query);
        $statement->bindParam("number", $number, PDO::PARAM_INT);
        $statement->bindParam("carId", $carId, PDO::PARAM_INT);
        $statement->execute();
    }
}
