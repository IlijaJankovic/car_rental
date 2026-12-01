<?php

namespace App\Models;


use App\Exceptions\NotFoundException;
use PDO;
use Exception;

class AdminModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Admin';


    public function getById(int $id)
    {
        $query = "SELECT * FROM admin WHERE id= :id";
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
        $query = "SELECT * FROM admin WHERE user_id= :id";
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
        $query = "SELECT * FROM admin WHERE name= :name";
        $statement = $this->db->prepare($query);
        $statement->bindValue("name", $name, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }

    public function getBySurname(string $surname)
    {
        $query = "SELECT * FROM admin WHERE surname= :surname";
        $statement = $this->db->prepare($query);
        $statement->bindValue("surname", $surname, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }
    public function getAll()
    {
        $query = "SELECT * FROM admin ";
        $statement = $this->db->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, self::CLASSNAME);
    }


    public function register($email, $password, $name, $surname, $dateOfBirth)
    {
        $this->db->beginTransaction();
        try {
            $query = <<<SQL
                    INSERT INTO `user`( `email`, `password`, `type`) 
                    VALUES (:email,:password,'admin')
             SQL;
            $statement = $this->db->prepare($query);
            $statement->bindValue("email", $email, PDO::PARAM_STR);
            $statement->bindValue("password", $password, PDO::PARAM_STR);
            if (!$statement->execute()) {
                throw new Exception((string)$statement->errorInfo()[2]);
            }
            $userId = $this->db->lastInsertId();

            $query = <<<SQL
                INSERT INTO `admin`( `name`, `surname`, `date_of_birth`, `user_id`) 
                VALUES (:name,:surname,:dateOfBirth,:userId);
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
