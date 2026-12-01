<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CustomerModel;
use App\Models\EmployeeModel;
use App\Models\AdminModel;
use App\Exceptions\NotFoundException;

class UserController extends AbstractController
{
    public function login(): string
    {
        if ($this->request->getCookies()->has('userType')) {
            switch ($this->request->getCookies()->getString('userType')) {
                case 'customer':
                    header("Location: /customer");
                    break;
                case 'employee':
                    header("Location: /employee");
                    break;
                case 'admin':
                    header("Location: /admin");
                    break;
                default:

                    break;
            }
        }


        $properties = [];



        if (!$this->request->isPost()) {
            return $this->render('login.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('email')) {
            $properties += ['errorMessage' => 'Enter your email.'];
            $this->log->warning("No email entered while loging in");
            return $this->render('login.twig', $properties);
        }
        $email = $params->getString('email');
        $userModel = new UserModel($this->db);
        $user = null;
        try {
            $user = $userModel->getByEmail($email);
        } catch (NotFoundException $e) {
            $this->log->warning('Customer email not found: ' . $email);
            $properties += ['errorMessage' => 'Wrong email.'];
            $this->log->warning("Email already taken while loging in");
            return $this->render('login.twig', $properties);
        }

        if (!$params->has('password')) {
            $properties += ['errorMessage' => 'Enter your password.'];
            $this->log->warning("No password entered while loging in");
            return $this->render('login.twig', $properties);
        }
        $password = $params->getString('password');
        if ($password !== $user->getPassword()) {
            $properties += ['errorMessage' => 'Wrong password.'];
            $this->log->warning("Wrong password entered while loging in");
            return $this->render('login.twig', $properties);
        }

        setcookie('userType', $user->getType());

        $this->log->info("User " . $user->getType() . " successfully loged in");


        switch ($user->getType()) {
            case 'customer':
                $model = new CustomerModel($this->db);
                $customer = $model->getByUserId($user->getId());
                setcookie('userId', $customer->getId());
                header("Location: /customer");
                break;
            case 'employee':
                $model = new EmployeeModel($this->db);
                $employee = $model->getByUserId($user->getId());
                setcookie('userId', $employee->getId());
                header("Location: /employee");
                break;
            case 'admin':
                $model = new AdminModel($this->db);
                $admin = $model->getByUserId($user->getId());
                setcookie('userId', $admin->getId());
                header("Location: /admin");
                break;
            default:
                return
                    $this->render('login.twig', $properties);
                break;
        }
    }
    public function logout()
    {
        if (isset($_COOKIE['userId']) &&  isset($_COOKIE['userType'])) {
            unset($_COOKIE['userId']);
            setcookie('userId', '', time() - 3600, '/');
            unset($_COOKIE['userType']);
            setcookie('userType', '', time() - 3600, '/');
        }
        $this->log->info("User  successfully loged out");
        header("Location: /");
    }

    public function deleteUsers()
    {

        $properties = [];


        $model = new UserModel($this->db);
        if ($this->request->isPost()) {
            $params = $this->request->getParams();
            $userId = $params->getString('userId');
            $model->delete($userId);
        }

        $users = $model->getALL();
        $properties += ['users' => $users];

        $this->log->info("Admin (" . $this->userId . ") :User successfully deleted");
        return $this->render('deleteUsers.twig', $properties);
    }
}
