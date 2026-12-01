<?php

namespace App\Controllers;


use App\Models\RatingModel;
use App\Exceptions\NotFoundException;

class RatingController extends AbstractController
{
    public function rate()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('rate.twig', $properties);
        }
        $params = $this->request->getParams();
        $rate = $params->getNumber('rate');
        $model = new RatingModel($this->db);
        try {
            $model->getByCustomerId($this->userId);
        } catch (NotFoundException $e) {
            $model->leaveRate($this->userId, $rate);
            $this->log->info("Customer (" . $this->userId . ") :Rate successfully created");
            header("location: /");
        }

        $model->updateRate($this->userId, $rate);
        $this->log->info("Customer (" . $this->userId . ") :Rate successfully updated");
        header("location: /");
    }
}
