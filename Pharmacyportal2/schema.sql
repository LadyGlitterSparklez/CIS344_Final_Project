-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema pharmacy_portal_db
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema pharmacy_portal_db
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `pharmacy_portal_db` DEFAULT CHARACTER SET utf8 ;
USE `pharmacy_portal_db` ;

-- -----------------------------------------------------
-- Table `pharmacy_portal_db`.`Users`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pharmacy_portal_db`.`Users` (
  `userId` INT NOT NULL AUTO_INCREMENT,
  `userName` VARCHAR(50) NOT NULL,
  `contactInfo` VARCHAR(200) NULL,
  `userType` ENUM('patient', 'pharmacist') NOT NULL,
  PRIMARY KEY (`userId`),
  UNIQUE INDEX `userName_UNIQUE` (`userName` ASC) VISIBLE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pharmacy_portal_db`.`Medications`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pharmacy_portal_db`.`Medications` (
  `medicationId` INT NOT NULL AUTO_INCREMENT,
  `medicationName` VARCHAR(200) NULL,
  `dosage` VARCHAR(50) NULL,
  `manufacturer` VARCHAR(200) NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`medicationId`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pharmacy_portal_db`.`Prescriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pharmacy_portal_db`.`Prescriptions` (
  `prescriptionId` INT NOT NULL AUTO_INCREMENT,
  `userId` INT NOT NULL,
  `medicationId` INT NOT NULL,
  `prescribedDate` DATETIME NOT NULL,
  `dosageInstructions` VARCHAR(250) NULL,
  `quantity` INT NOT NULL,
  `refillCount` INT NOT NULL,
  PRIMARY KEY (`prescriptionId`),
  INDEX `abc_idx` (`userId` ASC) VISIBLE,
  INDEX `PMedicationsId_idx` (`medicationId` ASC) VISIBLE,
  CONSTRAINT `PUserId`
    FOREIGN KEY (`userId`)
    REFERENCES `pharmacy_portal_db`.`Users` (`userId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `PMedicationsId`
    FOREIGN KEY (`medicationId`)
    REFERENCES `pharmacy_portal_db`.`Medications` (`medicationId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pharmacy_portal_db`.`Inventory`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pharmacy_portal_db`.`Inventory` (
  `inventoryId` INT NOT NULL AUTO_INCREMENT,
  `medicationId` INT NOT NULL,
  `quantityAvailable` INT NOT NULL,
  `lastUpdated` TIMESTAMP NULL,
  PRIMARY KEY (`inventoryId`),
  UNIQUE INDEX `medicationId_UNIQUE` (`medicationId` ASC) VISIBLE,
  CONSTRAINT `InvMedicationsId`
    FOREIGN KEY (`medicationId`)
    REFERENCES `pharmacy_portal_db`.`Medications` (`medicationId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `pharmacy_portal_db`.`Sales`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pharmacy_portal_db`.`Sales` (
  `saleId` INT NOT NULL AUTO_INCREMENT,
  `prescriptionId` INT NOT NULL,
  `saleDate` DATETIME NOT NULL,
  `quantitySold` INT NOT NULL,
  `saleAmount` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`saleId`),
  INDEX `SalPrescriptionId_idx` (`prescriptionId` ASC) VISIBLE,
  CONSTRAINT `SalPrescriptionId`
    FOREIGN KEY (`prescriptionId`)
    REFERENCES `pharmacy_portal_db`.`Prescriptions` (`prescriptionId`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
