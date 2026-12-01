<?php

namespace App\Models;

use App\Domain\RentCar;
use App\Core\Db;
use App\Exceptions\NotFoundException;
use PDO;

class RentCarModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\RentCar';

    public function getById(int $id)
    {
        $query = <<<SQL
            SELECT rc.id as id,rc.customer_id,rc.rent_start,rc.rent_end,c.id AS car_id FROM rent_car AS rc
            INNER JOIN car AS c ON rc.car_id=c.id
            WHERE rc.id= :id
        SQL;
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        if (empty($rentCars)) {
            throw new NotFoundException();
        }
        $row = $rentCars[0];
        $rentcar = new RentCar();
        $rentcar->setId($row['id']);
        $rentcar->setStart($row['rent_start']);
        $rentcar->setEnd($row['rent_end']);
        $carModel = new CarModel(Db::getInstance());
        $rentcar->setCar($carModel->getById($row['car_id']));
        $customerModel = new CustomerModel(Db::getInstance());
        $rentcar->setCustomer($customerModel->getById($row['customer_id']));
        $array[] = $rentcar;

        return $rentcar;
    }
    public function getByCustomerId(int $id)
    {
        $query = <<<SQL
            SELECT rc.id as id,rc.customer_id,rc.rent_start,rc.rent_end,c.id AS car_id FROM rent_car AS rc
            INNER JOIN car AS c ON rc.car_id=c.id
            WHERE rc.customer_id= :id
            ORDER BY rc.id DESC
        SQL;
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        $array = [];
        foreach ($rentCars as $row) {
            $rentcar = new RentCar();
            $rentcar->setId($row['id']);
            $rentcar->setStart($row['rent_start']);
            $rentcar->setEnd($row['rent_end']);
            $carModel = new CarModel(Db::getInstance());
            $rentcar->setCar($carModel->getById($row['car_id']));
            $customerModel = new CustomerModel(Db::getInstance());
            $rentcar->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $rentcar;
        }
        return $array;
    }
    public function getByCarId(int $id)
    {
        $query = <<<SQL
           SELECT rc.id as id,rc.customer_id,rc.rent_start,rc.rent_end,c.id AS car_id FROM rent_car AS rc
            INNER JOIN car AS c ON rc.car_id=c.id
            WHERE c.id= :id
        SQL;
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        $array = [];
        foreach ($rentCars as $row) {
            $rentcar = new RentCar();
            $rentcar->setId($row['id']);
            $rentcar->setStart($row['rent_start']);
            $rentcar->setEnd($row['rent_end']);
            $carModel = new CarModel(Db::getInstance());
            $rentcar->setCar($carModel->getById($row['car_id']));
            $customerModel = new CustomerModel(Db::getInstance());
            $rentcar->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $rentcar;
        }
        return $array;
    }

    public function getNumberOfRents()
    {
        $query = "SELECT COUNT(*) AS numberOfRents FROM rent_car ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $row = $statement->fetch();
        return $row['numberOfRents'];
    }
    public function getUnpaid()
    {
        $query = <<<SQL
           SELECT * FROM rent_car WHERE id NOT IN (SELECT rent_car_id FROM payment)
        SQL;
        $statement = $this->db->prepare($query);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        $array = [];
        foreach ($rentCars as $row) {
            $rentcar = new RentCar();
            $rentcar->setId($row['id']);
            $rentcar->setStart($row['rent_start']);
            $rentcar->setEnd($row['rent_end']);
            $carModel = new CarModel(Db::getInstance());
            $rentcar->setCar($carModel->getById($row['car_id']));
            $customerModel = new CustomerModel(Db::getInstance());
            $rentcar->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $rentcar;
        }
        return $array;
    }


    public function getAll()
    {
        $query = <<<SQL
           SELECT * FROM rent_car 
        SQL;
        $statement = $this->db->prepare($query);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        $array = [];
        foreach ($rentCars as $row) {
            $rentcar = new RentCar();
            $rentcar->setId($row['id']);
            $rentcar->setStart($row['rent_start']);
            $rentcar->setEnd($row['rent_end']);
            $carModel = new CarModel(Db::getInstance());
            $rentcar->setCar($carModel->getById($row['car_id']));
            $customerModel = new CustomerModel(Db::getInstance());
            $rentcar->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $rentcar;
        }
        return $array;
    }

    public function rentCar($customerId, $carId, $start, $end)
    {
        $query = "INSERT INTO `rent_car`( `customer_id`, `car_id`, `rent_start`, `rent_end`) 
                    VALUES (:customerId,:carId,:start,:end)";
        $statement = $this->db->prepare($query);
        $statement->bindValue("customerId", $customerId, PDO::PARAM_INT);
        $statement->bindValue("carId", $carId, PDO::PARAM_INT);
        $statement->bindValue("start", $start, PDO::PARAM_STR);
        $statement->bindValue("end", $end, PDO::PARAM_STR);
        $statement->execute();
    }

    public function getNumberOfRentsByDate($date)
    {
        $query = "SELECT COUNT(*) AS number
                FROM `rent_car` 
                WHERE :date >= rent_start AND :date <= rent_end";
        $statement = $this->db->prepare($query);
        $statement->bindValue("date", $date, PDO::PARAM_STR);
        $statement->execute();
        $row = $statement->fetch();
        return $row['number'];
    }

    public function getActiveByCustomerId(int $id)
    {
        $query = <<<SQL
            SELECT rc.id as id,rc.customer_id,rc.rent_start,rc.rent_end,c.id AS car_id FROM rent_car AS rc
            INNER JOIN car AS c ON rc.car_id=c.id
            WHERE rc.customer_id= :id AND rc.rent_end> NOW()
            ORDER BY rc.id DESC
        SQL;
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $rentCars = $statement->fetchAll();
        $array = [];

        foreach ($rentCars as $row) {
            $rentcar = new RentCar();
            $rentcar->setId($row['id']);
            $rentcar->setStart($row['rent_start']);
            $rentcar->setEnd($row['rent_end']);
            $carModel = new CarModel(Db::getInstance());
            $rentcar->setCar($carModel->getById($row['car_id']));
            $customerModel = new CustomerModel(Db::getInstance());
            $rentcar->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $rentcar;
        }
        return $array;
    }
}
