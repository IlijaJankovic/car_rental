<?php

namespace App\Models;

use App\Exceptions\NotFoundException;
use PDO;

class RatingModel extends AbstractModel
{
    const CLASSNAME = '\App\Domain\Rating';

    public function getByCustomerId($id)
    {
        $query = "SELECT rating FROM rating WHERE customer_id = :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam("id", $id, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetchAll();
        if (empty($row)) {
            throw new NotFoundException();
        }
        $result = $row[0];

        return $result['rating'];
    }

    public function getTotalRates()
    {
        $query = "SELECT COUNT(*) as total from rating";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $result = $statement->fetch();
        return $result['total'];
    }
    public function getAverageRating()
    {
        $query = "SELECT AVG(rating) as `avg` FROM rating;";
        $statement = $this->db->prepare($query);
        $statement->execute();
        $result = $statement->fetch();
        return $result['avg'];
    }
    public function leaveRate($customerId, $rating)
    {
        $query = "INSERT INTO `rating`(`customer_id`, `rating`) 
                VALUES (:customerId,:rating)";
        $statement = $this->db->prepare($query);
        $statement->bindParam("customerId", $customerId, PDO::PARAM_INT);
        $statement->bindParam("rating", $rating, PDO::PARAM_INT);
        $statement->execute();
    }

    public function updateRate($customerId, $rating)
    {
        $query =    "UPDATE rating
                    SET rating = :rating
                    WHERE customer_id=:customerId;";
        $statement = $this->db->prepare($query);
        $statement->bindParam("customerId", $customerId, PDO::PARAM_INT);
        $statement->bindParam("rating", $rating, PDO::PARAM_INT);
        $statement->execute();
    }
}
