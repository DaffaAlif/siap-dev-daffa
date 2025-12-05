-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.1.34-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win32
-- HeidiSQL Version:             12.0.0.6468
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table db_hki.tb_audit_for_furnace: ~0 rows (approximately)
DELETE FROM `tb_audit_for_furnace`;

-- Dumping data for table db_hki.tb_audit_for_furnace_mapping: ~85 rows (approximately)
DELETE FROM `tb_audit_for_furnace_mapping`;
INSERT INTO `tb_audit_for_furnace_mapping` (`name_cd`, `input_cd`, `satuan_cd`, `name`) VALUES
	('01', '01', '01', 'Ambient Temp'),
	('02', '01', '01', 'Nose Temp'),
	('03', '01', '01', 'APH In Temp'),
	('04', '01', '01', 'APH Out Temp'),
	('05', '01', '02', 'Fluegas Sp Heat'),
	('06', '02', '', 'Parameter of Furnace'),
	('07', '01', '03', 'Depth'),
	('08', '01', '03', 'Width'),
	('09', '01', '03', 'Height'),
	('10', '01', '04', 'Cross Section Area'),
	('11', '01', '05', 'Volume Gross'),
	('12', '01', '05', 'Volume Nett'),
	('13', '01', '04', 'Heat Surface Actual'),
	('14', '01', '04', 'EPRS Area'),
	('15', '01', '06', 'Radiant Wall Tube Thickness'),
	('16', '02', '', 'Coal Design'),
	('17', '02', '', 'Indirect Method'),
	('18', '03', '07', 'Sensible Heat Loss'),
	('19', '03', '08', 'Sensible Heat Loss'),
	('20', '03', '07', 'Moist Evap Heat Loss'),
	('21', '03', '08', 'Moist Evap Heat Loss'),
	('22', '03', '07', 'Hydrogen Evap Heat Loss'),
	('23', '03', '08', 'Hydrogen Evap Heat Loss'),
	('24', '04', '01', 'Furnace Temp'),
	('25', '05', '01', 'Furnace Temp Gap'),
	('26', '05', '08', 'Furnace Temp Gap'),
	('27', '01', '04', 'Openings Area'),
	('28', '05', '09', 'Openings Area'),
	('29', '05', '', 'Ratio Shape Opening'),
	('30', '01', '', 'Radiation Factor'),
	('31', '01', '10', 'Black Body Radiation'),
	('32', '01', '', 'Emissivity'),
	('33', '03', '07', 'Openings Heat Loss'),
	('34', '03', '08', 'Openings Heat Loss'),
	('35', '01', '01', 'External Wall Surface Temp'),
	('36', '01', '', 'Surface Sidewall Factor'),
	('37', '05', '10', 'Roof & Sidewall Radiation Loss'),
	('38', '05', '04', 'Heating Surface Area'),
	('39', '05', '12', 'Heat Loss'),
	('40', '05', '08', 'Heat Loss'),
	('41', '01', '01', 'External Wall Surface Temp'),
	('42', '01', '', 'Surface Sidewall Factor'),
	('43', '02', '11', 'Other Radiation Loss'),
	('44', '05', '04', 'Heating Surface Area'),
	('45', '05', '12', 'Heat Loss'),
	('46', '05', '08', 'Heat Loss'),
	('47', '03', '07', 'Radiation Skin Heat Loss'),
	('48', '03', '08', 'Radiation Skin Heat Loss'),
	('49', '06', '08', 'Unaccounted Heat Loss'),
	('50', '03', '07', 'Unaccounted Heat Loss'),
	('51', '03', '07', 'Total Heat Loss'),
	('52', '03', '08', 'Total Heat Loss'),
	('53', '03', '08', 'Furnace Efficiency'),
	('54', '03', '08', 'Furnace Efficiency Gap'),
	('55', '02', '', 'Direct Method'),
	('56', '04', '13', 'Fuel Input'),
	('57', '05', '14', 'Fuel Input'),
	('58', '04', '07', 'Calorific Value (HHV)'),
	('59', '05', '15', 'Calorific Value (HHV)'),
	('60', '03', '16', 'Heat Input Design'),
	('61', '03', '16', 'Heat Input'),
	('62', '03', '16', 'Heat Input Deviation'),
	('63', '04', '13', 'Main Steam Flow'),
	('64', '05', '14', 'Main Steam Flow'),
	('65', '04', '15', 'Enthalpy'),
	('66', '03', '16', 'Heat Output'),
	('67', '03', '16', 'Losses Design'),
	('68', '03', '16', 'Losses'),
	('69', '03', '08', 'Losses Design'),
	('70', '03', '08', 'Losses '),
	('71', '03', '08', 'Furnace Efficiency Design'),
	('72', '03', '08', 'Furnace Efficiency'),
	('73', '03', '08', 'Furnace Efficiency Gap'),
	('74', '07', '17', 'Thermal Load Volumetric Design'),
	('75', '07', '17', 'Thermal Load Volumetric'),
	('76', '07', '17', 'Thermal Load Volumetric Gap'),
	('77', '07', '08', 'Thermal Load Volumetric Gap'),
	('78', '07', '18', 'Thermal Load Cross Sect Design'),
	('79', '07', '18', 'Thermal Load Cross Sect'),
	('80', '07', '18', 'Thermal Load Cross Sect Gap'),
	('81', '07', '08', 'Thermal Load Cross Sect Gap'),
	('82', '07', '18', 'Thermal Load HR Area Design'),
	('83', '07', '18', 'Thermal Load HR Area'),
	('84', '07', '18', 'Thermal Load HR Area Gap'),
	('85', '07', '08', 'Thermal Load HR Area Gap');

-- Dumping data for table db_hki.tb_fuel_specs_mapping: ~57 rows (approximately)
DELETE FROM `tb_fuel_specs_mapping`;
INSERT INTO `tb_fuel_specs_mapping` (`name_cd`, `input_cd`, `name`) VALUES
	('01', '02', 'Proximate (%)'),
	('02', '04', 'TM'),
	('03', '04', 'FC'),
	('04', '04', 'VM'),
	('05', '04', 'Ash'),
	('06', '03', 'proximate'),
	('07', '02', 'Ultimate (%)'),
	('08', '04', 'C'),
	('09', '04', 'H2'),
	('10', '04', 'N2'),
	('11', '04', 'S'),
	('12', '04', 'Ash'),
	('13', '04', 'TM'),
	('14', '03', 'ulttotal'),
	('15', '05', 'O2'),
	('16', '03', 'ultimate'),
	('17', '02', 'Fuel Ratio'),
	('18', '05', 'Fuel Ratio'),
	('19', '05', 'Pore Resistance No.'),
	('20', '02', 'GCV'),
	('21', '05', 'GCV (kcal/kg)'),
	('22', '05', 'GCV (btu/lbm)'),
	('23', '05', 'GCV (MJ/kg)'),
	('24', '05', 'Dulong (kcal/kg)'),
	('25', '05', 'Calc GCV (kcal/kg)'),
	('26', '05', 'Calc GCV (btu/lbm)'),
	('27', '05', 'Calc GCV (MJ/kg)'),
	('28', '05', 'Gap GCV (kcal/kg)'),
	('29', '05', 'Gap GCV (btu/lbm)'),
	('30', '05', 'Gap GCV (MJ/kg)'),
	('31', '05', 'Gap % GCV (kcal/kg)'),
	('32', '05', 'Gap % GCV (btu/lbm)'),
	('33', '05', 'Gap %  GCV (MJ/kg)'),
	('34', '02', 'NCV'),
	('35', '05', 'NCV (kcal/kg)'),
	('36', '05', 'NCV (btu/lbm)'),
	('37', '05', 'NCV (MJ/kg)'),
	('38', '05', 'Dulong (kcal/kg)'),
	('39', '05', 'Calc NCV (kcal/kg)'),
	('40', '05', 'Calc NCV (btu/lbm)'),
	('41', '05', 'Clac NCV (MJ/kg)'),
	('42', '02', 'Fuel Spec'),
	('43', '05', 'Target Load (MWe)'),
	('44', '05', 'O2 Outlet Eco (%)'),
	('45', '05', 'Stoich Air Ratio'),
	('46', '05', 'Total Air Ratio'),
	('47', '05', 'EA (%)'),
	('48', '05', 'TAF Ratio'),
	('49', '05', 'HeatIn (kJ/s)'),
	('50', '05', 'HeatIn (kcal/s)'),
	('51', '05', 'TCF (kg/s)'),
	('52', '05', 'Stoich AF (TPH)'),
	('53', '05', 'TAF (TPH)'),
	('54', '05', 'EA Flow (TPH)'),
	('55', '05', 'PA Flow (TPH)'),
	('56', '05', 'SA Flow (TPH)'),
	('57', '05', 'TCF (TPH)');

-- Dumping data for table db_hki.tb_mapping_input: ~7 rows (approximately)
DELETE FROM `tb_mapping_input`;
INSERT INTO `tb_mapping_input` (`input_cd`, `name`) VALUES
	('01', 'Sub Parameter Input Design'),
	('02', 'Header Parameter Kosong'),
	('03', 'Header Parameter isi Hasil rumus'),
	('04', 'Sub Parameter Input Design & Actual'),
	('05', 'Sub Parameter Hasil Rumus'),
	('06', 'Header Input Design'),
	('07', 'Header Parameter isi Hasil Rumus di sebelah kanan');

-- Dumping data for table db_hki.tb_satuan: ~18 rows (approximately)
DELETE FROM `tb_satuan`;
INSERT INTO `tb_satuan` (`satuan_cd`, `satuan_nm`) VALUES
	('01', '°C'),
	('02', 'kcal/kg/°C'),
	('03', 'm'),
	('04', 'm²'),
	('05', 'm³'),
	('06', 'cm'),
	('07', 'kcal/kg'),
	('08', '%'),
	('09', 'cm²'),
	('10', 'kcal/cm²/hr'),
	('11', 'kcal/m²/hr'),
	('12', 'kcal/hr'),
	('13', 'tph'),
	('14', 'kg/sec'),
	('15', 'kJ/kg'),
	('16', 'kJ/sec'),
	('17', 'kW/m³'),
	('18', 'kW/m²');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
