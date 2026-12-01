<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\CarModel;
use App\Models\RentCarModel;
use App\Models\UserModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use Mpdf\Mpdf;

class AdminController extends AbstractController
{
    public function get()
    {
        $properties = [];


        $model = new AdminModel($this->db);
        $admin = $model->getById($this->userId);
        $properties += ['admin' => $admin];


        return $this->render('admin.twig', $properties);
    }

    public function add()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('addAdmin.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('email') || $params->getString('email') == "") {
            $properties = ['errorMessage' => 'Enter  email.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No email entered while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        $userModel = new UserModel($this->db);
        if ($userModel->checkEmail($params->getString('email'))) {
            $properties += ['errorMessage' => 'Email already taken.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : Email already taken while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        if (!$params->has('password') || $params->getString('password') == "") {
            $properties += ['errorMessage' => 'Enter  password.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No pasword entered while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        if (!$params->has('retype') || $params->getString('password') != $params->getString('retype')) {
            $properties += ['errorMessage' => 'Retype pasword does not match.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : Retype assword does not match while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        if (!$params->has('dateOfBirth') || $params->getString('dateOfBirth') == "") {
            $properties += ['errorMessage' => 'Enter  date of birth.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No date of birth entered while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        if (!$params->has('name') || $params->getString('name') == "") {
            $properties += ['errorMessage' => 'Enter  name.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No name entered while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }
        if (!$params->has('surname') || $params->getString('surname') == "") {
            $properties += ['errorMessage' => 'Enter  surname.'];
            $this->log->warning("ADMIN (" . $this->userId . ") : No surname entered while creating admin");
            return $this->render('addAdmin.twig', $properties);
        }

        $email = $params->getString('email');
        $password = $params->getString('password');
        $dateOfBirth = $params->getString('dateOfBirth');
        $name = $params->getString('name');
        $surname = $params->getString('surname');
        $model = new AdminModel($this->db);
        try {
            $model->register($email, $password, $name, $surname, $dateOfBirth);
        } catch (\Exception $e) {
            $this->render("error.twig", ['errorMessage' => (string)$e]);
        }
        $this->log->info("ADMIN (" . $this->userId . ") : Admin succesfuly created");
        header("Location: /login");
    }


    public function reports()
    {
        $properties = [];
        if ($this->request->isPost()) {
            $params = $this->request->getParams();
            if ($params->has('report')) {
                $report = $params->getString('report');
                if ($report == "allCarsExcel") {

                    $data = [];

                    $fields = array('Brand', 'Model', 'Engine Capacity', 'horsepower', 'mileage', 'Manifacture Year', 'Transmision', 'Fuel Type', 'Points Required', 'Price Per Day');
                    $carModel = new CarModel($this->db);
                    $cars = $carModel->getAll();
                    foreach ($cars as $car) {
                        $data[] = array($car->getBrand(), $car->getModel(), $car->getEngineCapacity(), $car->getHorsepower(), $car->getMileage(), $car->getManifactureYear(), $car->getTransmision(), $car->getFuelType(), $car->getPointsRequired(), $car->getPricePerDay());
                    }

                    $spreadsheet = new Spreadsheet();
                    $sheet = $spreadsheet->getActiveSheet();
                    $sheet->fromArray($fields, NULL, 'A1')
                        ->fromArray($data, NULL, 'A2');

                    $fileName = "allCars_" . date("Y-m-d") . ".xlsx";
                    $writer = new Xlsx($spreadsheet);
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment; filename="' . $fileName . '"');
                    $writer->save("php://output");

                    exit();
                } else if ($report == "allCarsPDF") {

                    $carModel = new CarModel($this->db);

                    $cars = $carModel->getAll();



                    $mpdf = new Mpdf();
                    $mpdf->WriteHTML('<!DOCTYPE html>
                        <html>
                        <head>
                            <style>
                                table ,th,td{
                                        border-collapse: collapse;
                                         border: 1px solid;
                                        }

                            </style>
                        </head>
                        <body>
                        
                        <h1 style="text-align: center;">All Cars </h1>
                        
                        <table> 
                            <tr>
                            <td>
                                Brand
                            </td>
                            <td>
                                Model
                            </td>
                            <td>
                                Engine Capacity
                            </td>
                            <td>
                              Horsepower
                            </td>
                            <td>
                                Mileage
                            </td>
                            <td>
                                Manifactire Year
                            </td>
                            <td>
                               Transmision
                            </td>
                            <td>
                               Fuel Type
                            </td>
                            <td>
                               Points Required
                            </td>
                            <td>
                               Price Per Day
                            </td>
                            <td>
                               Amount
                            </td>
                        </tr>');
                    foreach ($cars as $car) {
                        $mpdf->WriteHTML('<tr>
                                <td>
                                    ' . $car->getBrand() . '
                                </td>
                                <td>
                                    ' . $car->getModel() . '
                                </td>
                                <td>
                                    ' . $car->getEngineCapacity() . '
                                </td>
                                <td>
                                    ' . $car->getHorsepower() . '
                                </td>
                                <td>
                                    ' . $car->getMileage() . '
                                </td>
                                <td>
                                    ' . $car->getManifactureYear() . '
                                </td>
                                <td>
                                    ' . $car->getTransmision() . '
                                </td>
                                 <td>
                                    ' . $car->getFuelType() . '
                                </td>
                                 <td>
                                    ' . $car->getPointsRequired() . '
                                </td>
                                 <td>
                                    ' . $car->getPricePerDay() . '
                                </td>
                                 <td>
                                    ' . $car->getAmount() . '
                                </td>
                            </tr>');
                    }

                    $mpdf->WriteHTML('</table>
                        </body>
                        </html>');
                    $fileName = "allCars_" . date("Y-m-d") . ".pdf";
                    $mpdf->Output($fileName, 'D');
                } else if ($report == "allRentsExcel") {

                    $data = [];

                    $fields = array('Car', 'Customer', 'Start of rent', 'End of rent');
                    $rentCarModel = new RentCarModel($this->db);
                    $rents = $rentCarModel->getAll();
                    foreach ($rents as $rent) {
                        $data[] = array($rent->getCar()->getBrand() . " " . $rent->getCar()->getModel(), $rent->getCustomer()->getName() . " " . $rent->getCustomer()->getSurname(), $rent->getStart(), $rent->getEnd());
                    }

                    $spreadsheet = new Spreadsheet();
                    $sheet = $spreadsheet->getActiveSheet();
                    $sheet->fromArray($fields, NULL, 'A1')
                        ->fromArray($data, NULL, 'A2');

                    $fileName = "allRents_" . date("Y-m-d") . ".xlsx";
                    $writer = new Xlsx($spreadsheet);
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment; filename="' . $fileName . '"');
                    $writer->save("php://output");

                    exit();
                } else if ($report == "allRentsPDF") {

                    $rentCarModel = new RentCarModel($this->db);

                    $rents = $rentCarModel->getAll();



                    $mpdf = new Mpdf();
                    $mpdf->WriteHTML('<!DOCTYPE html>
                        <html>
                        <head>
                            <style>
                                table ,th,td{
                                        border-collapse: collapse;
                                         border: 1px solid;
                                        }

                            </style>
                        </head>
                        <body>
                        
                        <h1 style="text-align: center;">All Cars </h1>
                        
                        <table> 
                            <tr>
                            <td>
                                Car
                            </td>
                            <td>
                                Customer
                            </td>
                            <td>
                                Start of rent
                            </td>
                            <td>
                              End of rent
                            </td>
                        </tr>');
                    foreach ($rents as $rent) {
                        $mpdf->WriteHTML('<tr>
                                <td>
                                    ' . $rent->getCar()->getBrand() . " " . $rent->getCar()->getModel() . '
                                </td>
                                <td>
                                    ' . $rent->getCustomer()->getName() . " " . $rent->getCustomer()->getSurname() . '
                                </td>
                                <td>
                                    ' . $rent->getStart() . '
                                </td>
                                <td>
                                    ' . $rent->getEnd() . '
                                </td>
                            </tr>');
                    }

                    $mpdf->WriteHTML('</table>
                        </body>
                        </html>');
                    $fileName = "allCars_" . date("Y-m-d") . ".pdf";
                    $mpdf->Output($fileName, 'D');
                }
            }
        }


        return $this->render('reports.twig', $properties);
    }
}
