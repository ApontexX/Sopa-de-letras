-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2025 at 07:16 AM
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
-- Database: `sopa`
--

-- --------------------------------------------------------

--
-- Table structure for table `palabras`
--

CREATE TABLE `palabras` (
  `id` int(11) NOT NULL,
  `palabra` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `palabras`
--

INSERT INTO `palabras` (`id`, `palabra`) VALUES
(1, 'OPTATIVA'),
(2, 'COMPUTADOR'),
(3, 'DESARROLLO'),
(4, 'VARIABLE'),
(5, 'FUNCION'),
(6, 'INTERNET'),
(7, 'PRUEBA'),
(8, 'SISTEMA'),
(9, 'APLICACION'),
(10, 'LENGUAJE'),
(11, 'SOFTWARE'),
(12, 'CONSOLA'),
(13, 'TECLADO'),
(14, 'VENTANAS'),
(15, 'PANTALLA'),
(16, 'CONECTOR'),
(17, 'ALGORITMO'),
(18, 'CIRCUITO'),
(19, 'DIGITAL'),
(20, 'BINARIOS'),
(21, 'PROGRAMA'),
(22, 'COMANDO'),
(23, 'SINTAXIS'),
(24, 'COMPILADOR'),
(25, 'INSTRUCCION'),
(26, 'Policia');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `id` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `nombre_jugador` varchar(100) NOT NULL,
  `tamano` varchar(10) NOT NULL,
  `palabra` varchar(50) NOT NULL,
  `tiempo_segundos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`id`, `fecha`, `nombre_jugador`, `tamano`, `palabra`, `tiempo_segundos`) VALUES
(1, '2025-05-28 00:06:40', 'Miguel', '9', 'PRUEBA', 10);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `palabras`
--
ALTER TABLE `palabras`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tamano_palabra` (`tamano`,`palabra`),
  ADD KEY `idx_tiempo` (`tiempo_segundos`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `palabras`
--
ALTER TABLE `palabras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
