<?php

namespace App\Domain;

class Rating
{
    private $rating;
    private $numberOfRates;
    private $myRating;
    private $Custmer;

    public function getRating()
    {
        return $this->rating;
    }

    public function setRating($rating)
    {
        $this->rating = $rating;
    }

    public function getNumberOfRates()
    {
        return $this->numberOfRates;
    }

    public function setNumberOfRates($numberOfRates)
    {
        $this->numberOfRates = $numberOfRates;
    }

    public function getMyRating()
    {
        return $this->myRating;
    }

    public function setMyRating($myRating)
    {
        $this->myRating = $myRating;
    }

    public function getCustmer()
    {
        return $this->Custmer;
    }

    public function setCustmer($Custmer)
    {
        $this->Custmer = $Custmer;
    }
}
