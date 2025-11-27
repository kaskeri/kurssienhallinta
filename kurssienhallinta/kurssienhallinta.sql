-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 12:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kurssienhallinta`
--

-- --------------------------------------------------------

--
-- Table structure for table `kurssikirjautumiset`
--

CREATE TABLE `kurssikirjautumiset` (
  `kirjautumistunnus` int(11) NOT NULL,
  `opiskelija_id` int(11) NOT NULL,
  `kurssi_id` int(11) NOT NULL,
  `kirjautumispaiva` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kurssikirjautumiset`
--

INSERT INTO `kurssikirjautumiset` (`kirjautumistunnus`, `opiskelija_id`, `kurssi_id`, `kirjautumispaiva`) VALUES
(1, 1, 1, '2025-09-24'),
(2, 3, 3, '2025-11-04'),
(3, 2, 1, '2025-11-28');

-- --------------------------------------------------------

--
-- Table structure for table `kurssit`
--

CREATE TABLE `kurssit` (
  `Tunnus` int(20) NOT NULL,
  `Nimi` varchar(20) NOT NULL,
  `Kuvaus` varchar(100) NOT NULL,
  `Alkupäivä` date NOT NULL,
  `Loppupäivä` date NOT NULL,
  `opettaja_id` int(11) NOT NULL,
  `tila_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kurssit`
--

INSERT INTO `kurssit` (`Tunnus`, `Nimi`, `Kuvaus`, `Alkupäivä`, `Loppupäivä`, `opettaja_id`, `tila_id`) VALUES
(1, 'MySQL ja PHP', 'PHPmyadminia hyödyntäen tietokannat, taulut, relaatiot ja niiden sisällöt. Näiden yhdistäminen php k', '2025-08-10', '2025-10-10', 1, 1),
(2, 'Näyttötehtävä', '3. Vuoden \"näyttö\" osoittamaan valmiuden viimeiseen työssäoppimiseen. Tässä kaikki \"Ohjelmistokehitt', '2025-08-10', '2025-10-10', 2, 2),
(3, 'Tietovarastot', 'MySQL, SQLite, ja pythonin käyttö. Tarkoituksena tehdä tietovarastoja, jossa voi mm. tarkastella, li', '2025-08-10', '2025-10-10', 3, 3),
(4, 'Matikka', 'Laskeminen', '2025-09-30', '2025-10-29', 1, 1),
(5, 'Kingkong', 'Kongstrong lipitys', '2025-11-06', '2025-11-29', 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `opettajat`
--

CREATE TABLE `opettajat` (
  `tunnusnumero` int(11) NOT NULL,
  `opettajan_etunimi` varchar(20) NOT NULL,
  `opettajan_sukunimi` varchar(20) NOT NULL,
  `Aine` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `opettajat`
--

INSERT INTO `opettajat` (`tunnusnumero`, `opettajan_etunimi`, `opettajan_sukunimi`, `Aine`) VALUES
(1, 'Make', 'Karke', 'PHPMSQL'),
(2, 'Bogdan', 'Udrescu', 'Näyttötehtävä'),
(3, 'Topi', 'Saavalainen', 'Tietovarastot'),
(5, 'Kasper', 'Haloo', 'ALLIGAATTORI');

-- --------------------------------------------------------

--
-- Table structure for table `opiskelijat`
--

CREATE TABLE `opiskelijat` (
  `opiskelijanumero` int(11) NOT NULL,
  `Opiskelijan_etunimi` varchar(20) NOT NULL,
  `Opiskelijan_sukunimi` varchar(20) NOT NULL,
  `Syntymäpäivä` date NOT NULL,
  `Vuosikurssi` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `opiskelijat`
--

INSERT INTO `opiskelijat` (`opiskelijanumero`, `Opiskelijan_etunimi`, `Opiskelijan_sukunimi`, `Syntymäpäivä`, `Vuosikurssi`) VALUES
(1, 'Masper', 'Mohlberg', '2025-10-28', 2),
(2, 'Elias', 'Kähkönen', '2015-08-06', 3),
(3, 'Milo', 'Nurmi', '2015-02-19', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tilat`
--

CREATE TABLE `tilat` (
  `Tunnus` int(11) NOT NULL,
  `nimi` varchar(20) NOT NULL,
  `kapasiteetti` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tilat`
--

INSERT INTO `tilat` (`Tunnus`, `nimi`, `kapasiteetti`) VALUES
(1, 'A209', 15),
(2, 'A301', 20),
(3, 'A245', 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kurssikirjautumiset`
--
ALTER TABLE `kurssikirjautumiset`
  ADD PRIMARY KEY (`kirjautumistunnus`),
  ADD KEY `opiskelija_id` (`opiskelija_id`),
  ADD KEY `kurssi_id` (`kurssi_id`);

--
-- Indexes for table `kurssit`
--
ALTER TABLE `kurssit`
  ADD PRIMARY KEY (`Tunnus`),
  ADD KEY `opettaja_id` (`opettaja_id`),
  ADD KEY `tila_id` (`tila_id`);

--
-- Indexes for table `opettajat`
--
ALTER TABLE `opettajat`
  ADD PRIMARY KEY (`tunnusnumero`);

--
-- Indexes for table `opiskelijat`
--
ALTER TABLE `opiskelijat`
  ADD PRIMARY KEY (`opiskelijanumero`);

--
-- Indexes for table `tilat`
--
ALTER TABLE `tilat`
  ADD PRIMARY KEY (`Tunnus`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kurssikirjautumiset`
--
ALTER TABLE `kurssikirjautumiset`
  MODIFY `kirjautumistunnus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kurssit`
--
ALTER TABLE `kurssit`
  MODIFY `Tunnus` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `opettajat`
--
ALTER TABLE `opettajat`
  MODIFY `tunnusnumero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `opiskelijat`
--
ALTER TABLE `opiskelijat`
  MODIFY `opiskelijanumero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tilat`
--
ALTER TABLE `tilat`
  MODIFY `Tunnus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kurssikirjautumiset`
--
ALTER TABLE `kurssikirjautumiset`
  ADD CONSTRAINT `kurssikirjautumiset_ibfk_1` FOREIGN KEY (`opiskelija_id`) REFERENCES `opiskelijat` (`opiskelijanumero`),
  ADD CONSTRAINT `kurssikirjautumiset_ibfk_2` FOREIGN KEY (`kurssi_id`) REFERENCES `kurssit` (`Tunnus`);

--
-- Constraints for table `kurssit`
--
ALTER TABLE `kurssit`
  ADD CONSTRAINT `kurssit_ibfk_1` FOREIGN KEY (`tila_id`) REFERENCES `tilat` (`Tunnus`),
  ADD CONSTRAINT `kurssit_ibfk_2` FOREIGN KEY (`opettaja_id`) REFERENCES `opettajat` (`tunnusnumero`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
