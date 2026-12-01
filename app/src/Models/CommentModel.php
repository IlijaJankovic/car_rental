<?php

namespace App\Models;

use App\Domain\Comment;
use App\Core\Db;
use App\Exceptions\NotFoundException;
use PDO;

class CommentModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Comment';

    public function getById($id)
    {
        $query = "SELECT * FROM comment WHERE id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();
        if (empty($result)) {
            throw new NotFoundException();
        }
        $row = $result[0];
        $comment = new Comment();
        $comment->setId($row['id']);
        $comment->setCreated($row['created']);
        $comment->setComent($row['comment']);
        $customerModel = new CustomerModel(Db::getInstance());
        $comment->setCustomer($customerModel->getById($row['customer_id']));
        return $comment;
    }
    public function getByCustomerId($id)
    {
        $query = "SELECT * FROM comment WHERE customer_id= :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();

        $result;
        $array = [];
        foreach ($result as $row) {
            $comment = new Comment();
            $comment->setId($row['id']);
            $comment->setCreated($row['created']);
            $comment->setComent($row['comment']);
            $customerModel = new CustomerModel(Db::getInstance());
            $comment->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $comment;
        }
        return $array;
    }
    public function getAll()
    {
        $query = "SELECT * FROM comment ORDER BY created DESC";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $result = $statement->fetchAll();
        $array = [];
        foreach ($result as $row) {
            $comment = new Comment();
            $comment->setId($row['id']);
            $comment->setCreated($row['created']);
            $comment->setComent($row['comment']);
            $customerModel = new CustomerModel(Db::getInstance());
            $comment->setCustomer($customerModel->getById($row['customer_id']));
            $array[] = $comment;
        }
        return $array;
    }

    public function makeComment($id, $comment)
    {
        $query = "INSERT INTO `comment`(`comment`, `customer_id`, `created`) VALUES (:comment ,:id,curdate())";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->bindParam("comment", $comment, PDO::PARAM_STR);
        $statement->execute();
        return;
    }
    public function delete($id)
    {
        $query = "DELETE FROM comment WHERE id=:id;";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        return;
    }
}
