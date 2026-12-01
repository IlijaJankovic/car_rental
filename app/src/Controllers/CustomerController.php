<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\RentCarModel;
use App\Models\UserModel;

class CustomerController extends AbstractController
{
    public function get()
    {
        $properties = [];


        $model = new CustomerModel($this->db);
        $customer = $model->getById($this->userId);
        $properties += ['customer' => $customer];

        $model = new RentCarModel($this->db);
        $activeRents = $model->getActiveByCustomerId($this->userId);
        $properties += ['rents' => $activeRents];
        return $this->render('customer.twig', $properties);
    }

    public function register()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('register.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('email') || $params->getString('email') == "") {
            $properties = ['errorMessage' => 'Enter  email.'];
            $this->log->warning(" No email entered while registering customer");
            return $this->render('register.twig', $properties);
        }
        $userModel = new UserModel($this->db);
        if ($userModel->checkEmail($params->getString('email'))) {
            $properties += ['errorMessage' => 'Email already taken.'];
            $this->log->warning(" Email  already taken while registering customer");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('password') || $params->getString('password') == "") {
            $properties += ['errorMessage' => 'Enter  password.'];
            $this->log->warning(" No pasword entered while registering customer");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('retype') || $params->getString('password') != $params->getString('retype')) {
            $properties += ['errorMessage' => 'Retype pasword does not match.'];
            $this->log->warning("Retype password ddoes nor match while registering customer");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('dateOfBirth') || $params->getString('dateOfBirth') == "") {
            $properties += ['errorMessage' => 'Enter your date of birth.'];
            $this->log->warning(" No date of birth entered while registering customer");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('name') || $params->getString('name') == "") {
            $properties += ['errorMessage' => 'Enter your name.'];
            $this->log->warning(" No name entered while registering customer");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('surname') || $params->getString('surname') == "") {
            $properties += ['errorMessage' => 'Enter your surname.'];
            $this->log->warning(" No surname entered while registering customer");
            return $this->render('register.twig', $properties);
        }

        $email = $params->getString('email');
        $password = $params->getString('password');
        $dateOfBirth = $params->getString('dateOfBirth');
        $name = $params->getString('name');
        $surname = $params->getString('surname');
        $model = new CustomerModel($this->db);
        try {
            $model->register($email, $password, $name, $surname, $dateOfBirth);
        } catch (\Exception $e) {
            $this->render("error.twig", ['errorMessage' => (string)$e]);
        }
        $this->log->info("Customer successfully registered");
        header("Location: /login");
    }
}
