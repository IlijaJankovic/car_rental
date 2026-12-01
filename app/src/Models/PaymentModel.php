<?php

namespace App\Models;

use App\Domain\Payment;
use App\Core\Db;
use PDO;
use Exception;

class PaymentModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Payment';

    public function getById(int $id)
    {
        $query = "SELECT * FROM payment WHERE id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();
        $row = $result[0];
        $payment = new Payment();
        $employeeModel = new EmployeeModel(Db::getInstance());
        $payment->setEmployee($employeeModel->getById($row['employee_id']));
        $rentCarModel = new RentCarModel(Db::getInstance());
        $payment->setRentCar($rentCarModel->getById($row['rent_car_id']));
        $payment->setTotalPrice($row['total_price']);
        return $payment;
    }
    public function getByEmployeeId(int $id)
    {
        $query = "SELECT * FROM payment WHERE employee_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();
        $array = [];
        foreach ($result as $row) {
            $payment = new Payment();
            $employeeModel = new EmployeeModel(Db::getInstance());
            $payment->setEmployee($employeeModel->getById($row['employee_id']));
            $rentCarModel = new RentCarModel(Db::getInstance());
            $payment->setRentCar($rentCarModel->getById($row['rent_car_id']));
            $payment->setTotalPrice($row['total_price']);
            $array[] = $payment;
        }
        return $array;
    }
    public function getByRentCarId(int $id)
    {
        $query = "SELECT * FROM payment WHERE rent_car_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();
        $array = [];
        foreach ($result as $row) {
            $payment = new Payment();
            $employeeModel = new EmployeeModel(Db::getInstance());
            $payment->setEmployee($employeeModel->getById($row['employee_id']));
            $rentCarModel = new RentCarModel(Db::getInstance());
            $payment->setRentCar($rentCarModel->getById($row['rent_car_id']));
            $payment->setTotalPrice($row['total_price']);
            $array[] = $payment;
        }
        return $array;
    }
    public function makePayment($totalPrice, $employeeId, $rentCarId, $points, $customerId)
    {

        $this->db->beginTransaction();
        try {
            $query =    "INSERT INTO `payment`( `total_price`, `employee_id`, `rent_car_id`) 
                    VALUES (:totalPrice,:employeeId,:rentCarId)";
            $statement = $this->db->prepare($query);

            $statement->bindParam("totalPrice", $totalPrice, PDO::PARAM_STR);
            $statement->bindValue("employeeId", $employeeId, PDO::PARAM_INT);
            $statement->bindValue("rentCarId", $rentCarId, PDO::PARAM_INT);

            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $query =    "UPDATE customer SET customer_points = customer_points + :points WHERE id=:id ";
            $statement = $this->db->prepare($query);

            $statement->bindParam("points", $points, PDO::PARAM_INT);
            $statement->bindValue("id", $customerId, PDO::PARAM_INT);

            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function register($email, $password, $name, $surname, $dateOfBirth)
    {
        $this->db->beginTransaction();
        try {
            $query = <<<SQL
                    INSERT INTO `user`( `email`, `password`, `type`) 
                    VALUES (:email,:password,'customer')
             SQL;
            $statement = $this->db->prepare($query);
            $statement->bindValue("email", $email, PDO::PARAM_STR);
            $statement->bindValue("password", $password, PDO::PARAM_STR);
            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $userId = $this->db->lastInsertId();

            $query = <<<SQL
                INSERT INTO `customer`( `name`, `surname`, `date_of_birth`, `customer_points`, `user_id`) 
                VALUES (:name,:surname,:dateOfBirth,0,:userId);
             SQL;
            $statement = $this->db->prepare($query);
            $statement->bindValue("name", $name, PDO::PARAM_STR);
            $statement->bindValue("surname", $surname, PDO::PARAM_STR);
            $statement->bindValue("dateOfBirth", $dateOfBirth, PDO::PARAM_STR);
            $statement->bindValue("userId", $userId, PDO::PARAM_STR);
            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
