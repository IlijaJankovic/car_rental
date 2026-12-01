<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;

class EmployeeController extends AbstractController
{
    public function get()
    {
        $properties = [];


        $model = new EmployeeModel($this->db);
        $employee = $model->getById($this->userId);
        $properties += ['employee' => $employee];
        return $this->render('employee.twig', $properties);
    }

    public function add()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('addEmployee.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('email') || $params->getString('email') == "") {
            $properties = ['errorMessage' => 'Enter  email.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No email entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        $userModel = new UserModel($this->db);
        if ($userModel->checkEmail($params->getString('email'))) {
            $properties += ['errorMessage' => 'Email already taken.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : Email already taken while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('password') || $params->getString('password') == "") {
            $properties += ['errorMessage' => 'Enter  password.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No password entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('retype') || $params->getString('password') != $params->getString('retype')) {
            $properties += ['errorMessage' => 'Retype pasword does not match.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : Retype password does not match while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('dateOfBirth') || $params->getString('dateOfBirth') == "") {
            $properties += ['errorMessage' => 'Enter  date of birth.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No date of birth entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('employedSince') || $params->getString('employedSince') == "") {
            $properties += ['errorMessage' => 'Enter date of employment.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No  date of employment entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('name') || $params->getString('name') == "") {
            $properties += ['errorMessage' => 'Enter  name.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No name entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }
        if (!$params->has('surname') || $params->getString('surname') == "") {
            $properties += ['errorMessage' => 'Enter  surname.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No surname entered while creating employee");
            return $this->render('addEmployee.twig', $properties);
        }

        $email = $params->getString('email');
        $password = $params->getString('password');
        $dateOfBirth = $params->getString('dateOfBirth');
        $employedSince = $params->getString('employedSince');
        $name = $params->getString('name');
        $surname = $params->getString('surname');
        $model = new EmployeeModel($this->db);
        try {
            $model->register($email, $password, $name, $surname, $dateOfBirth, $employedSince);
        } catch (\Exception $e) {
            $this->render("error.twig", ['errorMessage' => (string)$e]);
        }
        $this->log->info("ADMIN (" . $this->userId . ") : Employee successfully created");
        header("Location: /login");
    }
}
