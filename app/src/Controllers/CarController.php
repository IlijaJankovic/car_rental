<?php

namespace App\Controllers;

use App\Exceptions\NotFoundException;
use App\Models\CarModel;

class CarController extends AbstractController
{
    public function getAll()
    {
        $properties = [];



        $page = 1;
        $pageLength = 6;


        if ($this->request->getParams()->has("myPage")) {
            $page = $this->request->getParams()->getNumber("myPage");
        }

        $start = ($page - 1) * $pageLength;


        $cars = null;
        if (!$this->request->isPost()) {
            $model = new CarModel($this->db);
            $cars = $model->getAll();
            if (count($cars) <= ($start + $pageLength)) {
                $properties += ["lastPage" => true];
            }
            $cars = array_slice($cars, $start, $pageLength);
            $properties += ['cars' => $cars];


            $properties += ["carBrand" => ""];
            $properties += ["carModel" => ""];
            $properties += ["engine_capacity" => 0];
            $properties += ["engine_capacity_criteria" => ">"];
            $properties += ["horsepower" => 0];
            $properties += ["horsepower_criteria" => ">"];
            $properties += ["mileage" => 0];
            $properties += ["mileage_criteria" => ">"];
            $properties += ["manifacture_year" => 0];
            $properties += ["manifacture_year_criteria" => ">"];
            $properties += ["transmision" => ""];
            $properties += ["fuel_type" => ""];
        } else {

            $params = $this->request->getParams();

            $carBrand = $params->getString("carBrand");
            $carModel = $params->getString("carModel");
            $engine_capacity = $params->getNumber("engineCapacity");
            $engine_capacity_criteria = $params->getString("engineCapacityCriteria");
            $horsepower = $params->getNumber("horsepower");
            $horsepower_criteria = $params->getString("horsepowerCriteria");
            $mileage = $params->getNumber("mileage");;
            $mileage_criteria = $params->getString("mileageCriteria");
            $manifacture_year = $params->getNumber("manifactureYear");
            $manifacture_year_criteria = $params->getString("manifactureYearCriteria");
            $transmision = $params->getString("transmision");
            $fuel_type = $params->getString("fuelType");
            $model = new CarModel($this->db);
            $cars = $model->search(
                $carBrand,
                $carModel,
                $engine_capacity,
                $engine_capacity_criteria,
                $horsepower,
                $horsepower_criteria,
                $mileage,
                $mileage_criteria,
                $manifacture_year,
                $manifacture_year_criteria,
                $transmision,
                $fuel_type
            );
            if (count($cars) <= $start + $pageLength) {
                $properties += ["lastPage" => true];
            }
            $cars = array_slice($cars, $start, $pageLength);
            $properties += ['cars' => $cars];

            $properties += ["carBrand" => $carBrand];
            $properties += ["carModel" => $carModel];
            $properties += ["engine_capacity" => $engine_capacity];
            $properties += ["engine_capacity_criteria" => $engine_capacity_criteria];
            $properties += ["horsepower" => $horsepower];
            $properties += ["horsepower_criteria" => $horsepower_criteria];
            $properties += ["mileage" => $mileage];
            $properties += ["mileage_criteria" => $mileage_criteria];
            $properties += ["manifacture_year" => $manifacture_year];
            $properties += ["manifacture_year_criteria" => $manifacture_year_criteria];
            $properties += ["transmision" => $transmision];
            $properties += ["fuel_type" => $fuel_type];
        }
        $properties += ["page" => $page];
        return $this->render('cars.twig', $properties);
    }
    public function get()
    {
        $properties = [];


        if (!$this->request->getParams()->has("id")) {
            header("Location: /cars");
        }
        $carId = $this->request->getParams()->getNumber("id");
        $model = new CarModel($this->db);
        try {
            $car = $model->getById($carId);
        } catch (NotFoundException $e) {
            $errorController = new ErrorController($this->request);
            return $errorController->notFound();
        }

        $properties += ['car' => $car];
        return $this->render('car.twig', $properties);
    }

    public function add()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('addCar.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('brand') || $params->getString('brand') == "") {
            $properties += ['errorMessage' => 'Enter  brand.'];
            $this->log->warning("Employee (" . $this->userId . ") : Brand not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('model') || $params->getString('model') == "") {
            $properties += ['errorMessage' => 'Enter  model.'];
            $this->log->warning("Employee (" . $this->userId . ") : Model not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('engineCapacity') || $params->getString('engineCapacity') == "") {
            $properties += ['errorMessage' => 'Enter  engine capacity.'];
            $this->log->warning("Employee (" . $this->userId . ") : Engine capacity not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('horsepower') || $params->getString('horsepower') == "") {
            $properties += ['errorMessage' => 'Enter horsepower.'];
            $this->log->warning("Employee (" . $this->userId . ") : Horsepower not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('mileage') || $params->getString('mileage') == "") {
            $properties += ['errorMessage' => 'Enter mileage.'];
            $this->log->warning("Employee (" . $this->userId . ") : Mileage not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('manifactureYear') || $params->getString('manifactureYear') == "") {
            $properties += ['errorMessage' => 'Enter manifacture year.'];
            $this->log->warning("Employee (" . $this->userId . ") : Manifactue year not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('transmision') || $params->getString('transmision') == "") {
            $properties += ['errorMessage' => 'Select transmision.'];
            $this->log->warning("Employee (" . $this->userId . ") : Transmision not selected while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('fuelType') || $params->getString('fuelType') == "") {
            $properties += ['errorMessage' => 'Select fuel type.'];
            $this->log->warning("Employee (" . $this->userId . ") : Fuel type not selected while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('pointsRequired') || $params->getString('pointsRequired') == "") {
            $properties += ['errorMessage' => 'Enter points required.'];
            $this->log->warning("Employee (" . $this->userId . ") : Points required not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('pricePerDay') || $params->getString('pricePerDay') == "") {
            $properties += ['errorMessage' => 'Enter price per day.'];
            $this->log->warning("Employee (" . $this->userId . ") : Price per day not entered while adding car");
            return $this->render('register.twig', $properties);
        }
        if (!$params->has('amount') || $params->getString('amount') == "") {
            $properties += ['errorMessage' => 'Enter amount.'];
            $this->log->warning("Employee (" . $this->userId . ") : Amount not entered while adding car");
            return $this->render('register.twig', $properties);
        }

        $brand = $params->getString("brand");
        $model = $params->getString("model");
        $engine_capacity = $params->getNumber("engineCapacity");
        $horsepower = $params->getNumber("horsepower");
        $mileage = $params->getNumber("mileage");;
        $manifacture_year = $params->getNumber("manifactureYear");
        $transmision = $params->getString("transmision");
        $fuel_type = $params->getString("fuelType");
        $points_required = $params->getNumber("pointsRequired");
        $price_per_day = $params->getNumber("pricePerDay");
        $amount = $params->getNumber("amount");

        $carModel = new CarModel($this->db);
        $carModel->create(
            $brand,
            $model,
            $engine_capacity,
            $horsepower,
            $mileage,
            $manifacture_year,
            $transmision,
            $fuel_type,
            $points_required,
            $price_per_day,
            $amount
        );
        $this->log->info("Employee (" . $this->userId . ") : Car successfully added");
        $id = $this->db->lastInsertId();
        header("Location: /addImage?id=$id");
    }

    public function addImage()
    {
        $properties = [];


        if (!$this->request->getParams()->has("id")) {
            header("Location: /carsEdit");
        }

        $carId = $this->request->getParams()->getNumber("id");
        $model = new CarModel($this->db);
        try {
            $car = $model->getById($carId);
        } catch (NotFoundException $e) {
            $errorController = new ErrorController($this->request);
            return $errorController->notFound();
        }

        $properties += ['car' => $car];

        if (!$this->request->isPost()) {
            return $this->render('addImage.twig', $properties);
        }


        $numbeOfImages = $model->getNumberOfImages($carId);
        $targetDir = "src/Images/";
        $imageName = "" . $carId . '_' . $numbeOfImages . "." . pathinfo(basename($_FILES["car_image"]["name"]), PATHINFO_EXTENSION);
        $targetFile = $targetDir . $imageName;

        if (empty($_FILES['car_image']["tmp_name"])) {
            $properties += ['errorMessage' => 'File is not selected'];
            $this->log->warning("Employee (" . $this->userId . ") : Error uploading image - file is not selected");
            return $this->render('addImage.twig', $properties);
        }
        $check = getimagesize($_FILES["car_image"]["tmp_name"]);
        if ($check === false) {
            $properties += ['errorMessage' => 'File is not an image'];
            $this->log->warning("Employee (" . $this->userId . ") : Error uploading image - file is not an image");
            return $this->render('addImage.twig', $properties);
        }

        if ($_FILES["car_image"]["size"] > 500000) {
            $properties += ['errorMessage' => 'File is too large'];
            $this->log->warning("Employee (" . $this->userId . ") : Error uploading image - file is too large");
            return $this->render('addImage.twig', $properties);
        }
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if (
            $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif"
        ) {
            $properties += ['errorMessage' => 'Only JPG, JPEG, PNG & GIF files are allowed.'];
            $this->log->warning("Employee (" . $this->userId . ") : Error uploading image - wrong extension");
            return $this->render('addImage.twig', $properties);
        }



        if (!move_uploaded_file($_FILES['car_image']['tmp_name'], $targetFile)) {
            $properties += ['errorMessage' => 'Error uploading file'];
            $this->log->warning("Employee (" . $this->userId . ") : Error uploading image");
            return $this->render('addImage.twig', $properties);
        }
        $this->log->info("Employee (" . $this->userId . ") : Image successfuly added");
        $model->addImage($carId, $imageName);
        header("Location: /car?id=$carId");
    }
    public function addColor()
    {
        $properties = [];


        if (!$this->request->getParams()->has("id")) {
            header("Location: /carsEdit");
        }
        $carId = $this->request->getParams()->getNumber("id");
        $model = new CarModel($this->db);
        try {
            $car = $model->getById($carId);
        } catch (NotFoundException $e) {
            $errorController = new ErrorController($this->request);
            return $errorController->notFound();
        }
        $properties += ['car' => $car];

        if (!$this->request->isPost()) {
            return $this->render('addColor.twig', $properties);
        }
        $params = $this->request->getParams();

        if (!$params->has('color') || $params->getString('color') == "") {
            $properties += ['errorMessage' => 'Enter color.'];
            $this->log->warning("Employee (" . $this->userId . ") : No color entered while adding color to cars");
            return $this->render('addColor.twig', $properties);
        }

        $color = $params->getString("color");


        $model->addColor($carId, $color);
        $this->log->info("Employee (" . $this->userId . ") : Color successfully added");
        header("Location: /car?id=$carId");
    }


    public function increaseNumberOfCars()
    {
        $properties = [];

        if (!$this->request->getParams()->has("id")) {
            header("Location: /carsEdit");
        }
        $carId = $this->request->getParams()->getNumber("id");
        if (!$this->request->isPost()) {
            return $this->render('increaseNumberOfCars.twig', $properties);
        }
        $params = $this->request->getParams();
        $number = $params->getNumber('amount');
        $model = new CarModel($this->db);
        try {
            $car = $model->getById($carId);
        } catch (NotFoundException $e) {
            $errorController = new ErrorController($this->request);
            return $errorController->notFound();
        }
        $number += $car->getAmount();
        $model->setAmount($carId, $number);
        $this->log->info("Employee (" . $this->userId . ") : Number of cars successfully increased");
        header("location: /car?id=$carId");
    }
}
