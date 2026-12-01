CREATE DATABASE IF NOT EXISTS `rent_car`;
USE `rent_car`;
CREATE TABLE IF NOT EXISTS `user` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(45) NOT NULL,
    `password` VARCHAR(45) NOT NULL,
    `type` ENUM("admin", "employee", "customer") NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE INDEX `email_UNIQUE` (`email` ASC)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `admin` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(45) NOT NULL,
    `surname` VARCHAR(45) NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `user_id` INT ,
    PRIMARY KEY (`id`),
    INDEX `fk_admin_user1_idx` (`user_id` ASC),
    CONSTRAINT `fk_admin_user1` 
		FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) 
		ON DELETE SET NULL
		ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `employee` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(45) NOT NULL,
    `surname` VARCHAR(45) NOT NULL,
    `employed_since` DATE NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `user_id` INT ,
    PRIMARY KEY (`id`),
    INDEX `fk_employee_user_idx` (`user_id` ASC) ,
    UNIQUE INDEX `user_id_UNIQUE` (`user_id` ASC) ,
    CONSTRAINT `fk_employee_user1` 
		FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) 
		ON DELETE SET NULL
		ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `customer` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(45) NOT NULL,
  `surname` VARCHAR(45) NOT NULL,
  `date_of_birth` DATE NOT NULL,
  `customer_points` INT UNSIGNED NOT NULL,
  `user_id` INT,
  PRIMARY KEY (`id`),
  INDEX `fk_customer_user1_idx` (`user_id` ASC) ,
  CONSTRAINT `fk_customer_user1`
    FOREIGN KEY (`user_id`)
    REFERENCES `user` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `car` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `brand` VARCHAR(45) NOT NULL,
  `model` VARCHAR(45) NOT NULL,
  `engine_capacity` INT UNSIGNED NOT NULL,
  `horsepower` INT UNSIGNED NOT NULL,
  `mileage` INT NOT NULL,
  `manifacture_year` INT NOT NULL,
  `transmision` ENUM("automatic", "manual") NOT NULL,
  `fuel_type` ENUM("diesel", "gasoline") NOT NULL,
  `points_required` INT NOT NULL,
  `price_per_day` DECIMAL(10,2) NOT NULL,
  `amount` INT NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `car_image` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `src` VARCHAR(45) NOT NULL,
  `car_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_image_car1_idx` (`car_id` ASC),
  UNIQUE INDEX `src_UNIQUE` (`src` ASC),
  CONSTRAINT `fk_image_car1`
    FOREIGN KEY (`car_id`)
    REFERENCES `car` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `car_color` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `color` VARCHAR(45) NOT NULL,
  `car_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_car_color_car1_idx` (`car_id` ASC),
  CONSTRAINT `fk_car_color_car1`
    FOREIGN KEY (`car_id`)
    REFERENCES `car` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `rent_car` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `customer_id` INT NOT NULL,
  `car_id` INT NOT NULL,
  `rent_start` DATE NOT NULL,
  `rent_end` DATE NOT NULL,
   PRIMARY KEY (`id`),
  INDEX `fk_customer_has_car_customer1_idx` (`customer_id` ASC) ,
  INDEX `fk_rent_car_car1_idx` (`car_id` ASC) ,
  CONSTRAINT `fk_customer_has_car_customer1`
    FOREIGN KEY (`customer_id`)
    REFERENCES `customer` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_rent_car_car1`
    FOREIGN KEY (`car_id`)
    REFERENCES `car` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `payment` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `total_price` DECIMAL(10,2) NOT NULL,
  `employee_id` INT NOT NULL,
  `rent_car_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `rent_car_id_UNIQUE` (`rent_car_id` ASC),
  INDEX `fk_made_payment_employee1_idx` (`employee_id` ASC),
  INDEX `fk_made_payment_rent_car1_idx` (`rent_car_id` ASC),
  CONSTRAINT `fk_made_payment_employee1`
    FOREIGN KEY (`employee_id`)
    REFERENCES `employee` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_made_payment_rent_car1`
    FOREIGN KEY (`rent_car_id`)
    REFERENCES `rent_car` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `comment` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `comment` TEXT(1000) NOT NULL,
  `customer_id` INT NOT NULL,
  `created` DATE NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_comment_customer1_idx` (`customer_id` ASC) ,
  CONSTRAINT `fk_comment_customer1`
    FOREIGN KEY (`customer_id`)
    REFERENCES `customer` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `rating` (
  `customer_id` INT NOT NULL,
  `rating` INT NOT NULL,
  PRIMARY KEY (`customer_id`),
  CONSTRAINT `fk_rating_customer1`
    FOREIGN KEY (`customer_id`)
    REFERENCES `customer` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB;


INSERT INTO `user`( `email`, `password`, `type`) VALUES 
('petrovic@email.com','sifra','customer'),
('nikolic@email.com','sifra','customer'),
('jovanovic@email.com','sifra','customer'),
('stankovic@email.com','sifra','employee'),
('marjanovic@email.com','sifra','employee'),
('jankovic@email.com','sifra','admin');


INSERT INTO `customer`( `name`, `surname`, `date_of_birth`, `customer_points`, `user_id`) VALUES 
('Petar','Petrovic','1977-02-02','0','1'),
('Nikola','Nikolic','1985-04-01','5','2'),
('Jovan','Jovanovic','1991-10-11','12','3');

INSERT INTO `employee`(`name`, `surname`, `employed_since`, `date_of_birth`, `user_id`) VALUES 
('Stanko','Stankovic','2018-11-02','1987-01-12','4'),
('Marjan','Marjanovic','2019-04-08','1990-05-11','5');

INSERT INTO `admin`( `name`, `surname`, `date_of_birth`, `user_id`) VALUES 
('Janko','Jankovic','1979-01-09','6');


INSERT INTO `car`( `brand`, `model`, `engine_capacity`, `horsepower`, `mileage`, `manifacture_year`, `transmision`, `fuel_type`, `points_required`, `price_per_day`, `amount`) VALUES 
('Fiat','Punto classic','1200','60','78049','2011','manual','gasoline','0','10','3'),
('Volkswagen','Golf 7','2000','184','247490','2017','automatic','diesel','10','20','2'),
('Peugeot','207','1400','88','175366','2008','manual','gasoline','0','8','3'),
('Audi','A3','1600','116','127000','2017','automatic','diesel','20','30','1'),
('Volkswagen','Passat CC','2000','139','215000','2011','manual','diesel','5','20','2'),
('Peugeot','407','2000','136','219233','2009','manual','diesel','0','12','2'),
('Mercedes','Benz C 220','2150','170','330000','2016','automatic','diesel','15','20','1'),
('Volkswagen','Passat B8','2000','150','114500','2017','manual','diesel','15','15','3'),
('Mercedes','Benz E 220 Cdi','2000','194','117000','2017','automatic','diesel','30','30','2'),
('Nissan','Qashqai','1600','131','66000','2018','automatic','diesel','20','28','1'),
('Fiat','500 L','1300','95','173141','2017','manual','diesel','5','15','3'),
('BMW','X6','3000','211','240000','2011','automatic','diesel','20','28','2');

INSERT INTO `car_image`( `src`, `car_id`) VALUES
('1_0.jpg','1'),
('1_1.jpg','1'),
('2_0.jpg','2'),
('2_1.jpg','2'),
('3_0.jpg','3'),
('3_1.jpg','3'),
('4_0.jpg','4'),
('4_1.jpg','4'),
('5_0.jpg','5'),
('5_1.jpg','5'),
('6_0.jpg','6'),
('6_1.jpg','6'),
('7_0.jpg','7'),
('7_1.jpg','7'),
('8_0.jpg','8'),
('8_1.jpg','8'),
('9_0.jpg','9'),
('9_1.jpg','9'),
('10_0.jpg','10'),
('10_1.jpg','10'),
('11_0.jpg','11'),
('11_1.jpg','11'),
('12_0.jpg','12'),
('12_1.jpg','12');


INSERT INTO `car_color`( `color`, `car_id`) VALUES
('red','1'),
('blue','1'),
('red','2'),
('blue','2'),
('red','3'),
('blue','3'),
('red','4'),
('blue','4'),
('red','5'),
('blue','5'),
('red','6'),
('blue','6'),
('red','7'),
('blue','7'),
('red','8'),
('blue','8'),
('red','9'),
('blue','9'),
('red','10'),
('blue','10'),
('red','11'),
('blue','11'),
('red','12'),
('blue','12');

INSERT INTO `comment`( `comment`, `customer_id`, `created`) VALUES 
('Very cheap','1','2019-02-01'),
('I hade amazing time','1','2020-03-04'),
('Very pleasant staf','2','2019-04-05'),
('U have many nice cars','2','2018-02-01'),
('U should buy new BMW','3','2021-07-11'),
('BMW X6 is my favourite','3','2020-12-09');

INSERT INTO `rating`(`customer_id`, `rating`) VALUES 
('1','4'),
('2','5'),
('3','5');

INSERT INTO `rent_car`( `customer_id`, `car_id`, `rent_start`, `rent_end`) VALUES
('1','3','2019-02-01','2019-02-10'),
('3','5','2020-03-10','2020-03-15'),
('1','1','2021-11-11','2021-11-11'),
('2','9','2020-03-30','2020-04-05'),
('3','10','2019-01-09','2019-01-11'),
('2','3','2021-03-03','2021-03-20'),
('1','11','2019-08-01','2019-08-12'),
('3','3','2020-12-20','2021-01-05'),
('1','2','2019-11-05','2019-11-14');

INSERT INTO `payment`( `total_price`, `employee_id`, `rent_car_id`) VALUES
('20.1','1','1'),
('21','2','2'),
('35,5','2','3'),
('14','1','4'),
('12.3','1','5'),
('11','2','6'),
('24.3','1','7'),
('32.5','2','8'),
('16.8','2','9');







