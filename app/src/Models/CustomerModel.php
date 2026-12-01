<?php

namespace App\Models;

use App\Exceptions\NotFoundException;
use Exception;
use PDO;

class CustomerModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Customer';


    public function getById(int $id)
    {
        $query = "SELECT * FROM customer WHERE id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $admins = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
        if (empty($admins)) {
            throw new NotFoundException();
        }
        return $admins[0];
    }

    public function getByUserId(int $id)
    {
        $query = "SELECT * FROM customer WHERE user_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $admins = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
        if (empty($admins)) {
            throw new NotFoundException();
        }
        return $admins[0];
    }

    public function getByName(string $name)
    {
        $query = "SELECT * FROM customer WHERE name= :name";
        $statement = $this->db->prepare($query);
        $statement->bindValue("name", $name, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }

    public function getBySurname(string $surname)
    {
        $query = "SELECT * FROM customer WHERE surname= :surname";
        $statement = $this->db->prepare($query);
        $statement->bindValue("surname", $surname, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }
    public function getAll()
    {
        $query = "SELECT * FROM customer ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }
    public function getNumberOfCustomers()
    {
        $query = "SELECT COUNT(*) AS numberOfCustomers FROM customer ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $row = $statement->fetch();
        return $row['numberOfCustomers'];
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
