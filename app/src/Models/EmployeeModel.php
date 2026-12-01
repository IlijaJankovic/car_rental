<?php

namespace App\Models;


use App\Exceptions\NotFoundException;
use PDO;
use Exception;

class EmployeeModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Employee';


    public function getById(int $id)
    {
        $query = "SELECT * FROM employee WHERE id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindValue("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $employee = $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
        if (empty($employee)) {
            throw new NotFoundException();
        }
        return $employee[0];
    }

    public function getByUserId(int $id)
    {
        $query = "SELECT * FROM employee WHERE user_id= :id";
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
        $query = "SELECT * FROM employee WHERE name= :name";
        $statement = $this->db->prepare($query);
        $statement->bindValue("name", $name, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }

    public function getBySurname(string $surname)
    {
        $query = "SELECT * FROM employee WHERE surname= :surname";
        $statement = $this->db->prepare($query);
        $statement->bindValue("surname", $surname, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }
    public function getAll()
    {
        $query = "SELECT * FROM employee ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }


    public function register($email, $password, $name, $surname, $dateOfBirth, $employedSince)
    {
        $this->db->beginTransaction();
        try {
            $query = <<<SQL
                    INSERT INTO `user`( `email`, `password`, `type`) 
                    VALUES (:email,:password,'employee')
             SQL;
            $statement = $this->db->prepare($query);
            $statement->bindValue("email", $email, PDO::PARAM_STR);
            $statement->bindValue("password", $password, PDO::PARAM_STR);
            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $userId = $this->db->lastInsertId();

            $query = <<<SQL
                INSERT INTO `employee`( `name`, `surname`, `date_of_birth`,`employed_since`, `user_id`) 
                VALUES (:name,:surname,:dateOfBirth,:employedSince,:userId);
             SQL;
            $statement = $this->db->prepare($query);
            $statement->bindValue("name", $name, PDO::PARAM_STR);
            $statement->bindValue("surname", $surname, PDO::PARAM_STR);
            $statement->bindValue("dateOfBirth", $dateOfBirth, PDO::PARAM_STR);
            $statement->bindValue("employedSince", $employedSince, PDO::PARAM_STR);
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
