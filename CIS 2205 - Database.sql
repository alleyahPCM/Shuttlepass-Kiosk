-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 30, 2023 at 06:30 AM
-- Server version: 10.1.48-MariaDB-0ubuntu0.18.04.1
-- PHP Version: 7.2.24-0ubuntu0.18.04.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jamora`
--

-- --------------------------------------------------------

--
-- Table structure for table `Accounts`
--

CREATE TABLE `Accounts` (
  `accountID` varchar(40) NOT NULL,
  `firstName` varchar(500) NOT NULL,
  `lastName` varchar(500) NOT NULL,
  `email` varchar(300) NOT NULL,
  `accountType` enum('Admin','User','Driver') NOT NULL DEFAULT 'User',
  `isVerified` tinyint(1) NOT NULL DEFAULT '0',
  `deactivated` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Accounts`
--

INSERT INTO `Accounts` (`accountID`, `firstName`, `lastName`, `email`, `accountType`, `isVerified`, `deactivated`) VALUES
('0', 'NPz7su7z0TVazY9B2hjeqT9eIPJUNTKJzzueN4Wdy9k=', 'shrk5op2NKDMawvQrcYVM4JUvJM0UvMU/VsDBurnGoM=', 'yq9B5TWyzcODaJbKcUCvnkIVFO3VJrAV3HwiqwNNK1I=', 'Admin', 1, 0),
('04e6c308c24a4f9', '0a2QrObLkFopzGtIPrWX04dgP4rA1YcznWKk27dwLPU=', 'VAe9ZSSLZuZbSOlQ59eI/0jvkTEAWmiw+2lqfp4khGg=', '1F6FZIgs6Y2Tu8h1Jozil/wSyXyYd2Ep9068NY3yvdQ=', 'Driver', 1, 0),
('08f4ef9db6f145d', 'WM90Ugiz/iVqudGPTw7H/Gtse2CZu+a3EA3qCmC8mrE=', 'l7B4DU+Hr3Y7NOgornXMepab07BSQmuSNZuLlF9dGJs=', 'YeN2/4GNtBzmM8cOWKFBSg==', 'Driver', 0, 1),
('0a78c51d06d9423', '4JG9lewXQQLhgIjUrDqgD+N4ZfvbSxIw2hoSpPi7DZI=', '2VOq2MhKFcPWmHXC5+k2Zt9psmp0ID/mzxYbgFwpzVE=', 'PiRJ5MCvW21/C8EyzymMkoJre49HHGc6yCTLSzsHIk0=', 'Driver', 0, 0),
('37a46586659d462', 'j31yHVr3NWJ/df5H4bmpamFySodu17XK792cHs1tpiU=', '3rlV1UGtU3w5OebFvLG5rP0eILEJyx0Ze/vWZvVcvx8=', 'jZ0dFD0YQvsD5Sn9RDAZTQ==', 'User', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `Destinations`
--

CREATE TABLE `Destinations` (
  `tripCode` int(11) NOT NULL,
  `origin` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `via` varchar(100) DEFAULT NULL,
  `stops` varchar(500) NOT NULL,
  `fare` varchar(100) NOT NULL,
  `isActive` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Destinations`
--

INSERT INTO `Destinations` (`tripCode`, `origin`, `destination`, `via`, `stops`, `fare`, `isActive`) VALUES
(1, 'Opon Terminal', 'JMall', 'High way', 'UCLM;Intersection 1;Intersection 2;Jollibee;Jmall', '18;18;20;20;24', 1),
(54, 'O1', 'D1', 'R1', 'S ONE;S TWO', '1;2', 1),
(57, 'testOrigin', 'testDestination', 'testRoute', 'stopOne;stopTwo;stopThree', '40;45;50', 1),
(75, 'O3', 'D3', 'R3', 'stopOne;stopTwo', '50;60', 0);

-- --------------------------------------------------------

--
-- Table structure for table `DriverDetails`
--

CREATE TABLE `DriverDetails` (
  `accountID` varchar(40) NOT NULL,
  `licenseID` varchar(50) NOT NULL,
  `busCode` varchar(50) NOT NULL,
  `isVerified` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `DriverDetails`
--

INSERT INTO `DriverDetails` (`accountID`, `licenseID`, `busCode`, `isVerified`) VALUES
('04e6c308c24a4f9', 'CHdLnE6RVFCJE8U+hMJxsA==', '123', 1),
('0a78c51d06d9423', 'wLiMLQvKFkwa23NNM1RwlQ==', '345', 0);

-- --------------------------------------------------------

--
-- Table structure for table `Security`
--

CREATE TABLE `Security` (
  `accountID` varchar(40) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Security`
--

INSERT INTO `Security` (`accountID`, `password`) VALUES
('37a46586659d462', '$2y$10$PB7s8vxpKjdq/KdcxAUFLOrURvbhtOkfG5iZrj2ulDZ4NHp5jEqki'),
('04e6c308c24a4f9', '$2y$10$ez9wpX1KFzOGld//W77hQO9xtUTHDbNkyQ0luMyNO9wCbvMJswgG2'),
('08f4ef9db6f145d', '$2y$10$sHxwZ.V9r/zwhHE255gVXeBDXovpH3Td1Wg3upya70rTZydsgG/W6'),
('0', '$2y$10$56goZYSsfxWzHXSobjCzWuHoHsUmhxcndr.uSLbfX8y6NwxlEz7K2'),
('0a78c51d06d9423', '$2y$10$Z5Fd.EfzyobLPbdBMh9s0.Eo/mKm3MZAd25v0wA1ipgvki1E2mOmq');

-- --------------------------------------------------------

--
-- Table structure for table `Tickets`
--

CREATE TABLE `Tickets` (
  `ticketID` int(11) NOT NULL,
  `accountID` varchar(40) NOT NULL,
  `tripID` int(11) NOT NULL,
  `stop` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` varchar(500) NOT NULL,
  `dateOfPurchase` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Active','Used','Refunded') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Tickets`
--

INSERT INTO `Tickets` (`ticketID`, `accountID`, `tripID`, `stop`, `quantity`, `price`, `dateOfPurchase`, `status`) VALUES
(35, '37a46586659d462', 92, 'Jmall', 2, 'hcQLIrQIr3/Iypm4+3hEOlC/WL9Mv5XwdKecJ9BstTc=', '2023-05-28 18:08:07', 'Refunded'),
(36, '37a46586659d462', 92, 'Jollibee', 1, 'd6AyTTi6NErMfG+zyCy7QC7KFsv/HzM4SkIg0jeDdRU=', '2023-05-29 02:26:29', 'Refunded'),
(37, '37a46586659d462', 93, 'Jmall', 2, '/mYq0+KE6MfS2aSLZh9I8dh65vn/srdEUvHNqmO0fc8=', '2023-05-29 03:47:32', 'Used'),
(38, '37a46586659d462', 93, 'Intersection 2', 1, 'UzX9W8hhPTvpkKpJTwDbJlqGz/sYp+n4F7su1EWY5sM=', '2023-05-29 03:57:20', 'Used'),
(39, '37a46586659d462', 94, 'Jollibee', 2, 'FCxsowa51pTikdo1DRAkC9b9PhCF9OoaH4k19xTCk5g=', '2023-05-30 09:13:04', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `Transactions`
--

CREATE TABLE `Transactions` (
  `transactionID` varchar(30) NOT NULL,
  `accountID` varchar(40) NOT NULL,
  `referenceNum` varchar(50) NOT NULL,
  `transactionType` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `amount` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Transactions`
--

INSERT INTO `Transactions` (`transactionID`, `accountID`, `referenceNum`, `transactionType`, `description`, `date`, `amount`) VALUES
('64717076741d32186009', '04e6c308c24a4f9', 'SPCI-202305271052384420', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 02:52:38', 'E18T/cB/KSXw8ysFSP4XouNpy0Lr7mYLjwGEATWfwCU='),
('647170dc0b54f1209278', '04e6c308c24a4f9', 'SPTF-202305271054208875', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 02:54:20', 'W1NWh/rj8C4od7OjqNyvyJRsi/v6EKffws/oCinqoBw='),
('647171beac2b21090776', '04e6c308c24a4f9', 'SPCI-202305271058064507', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 02:58:06', 'LSowH5rhnc4ekmaUxKQ9h0IKpcFzg8UZom2wQ3SyL68='),
('647171eb545f35623010', '04e6c308c24a4f9', 'SPTF-202305271058511132', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 02:58:51', '/ypaAm61r9XBMTMYg3g/yueat8ht3VOoANNhgr2WMkc='),
('6471721702c1a7362419', '04e6c308c24a4f9', 'SPCI-202305271059359205', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 02:59:35', 'QR8Wv1/C1sYvCyHuSRVJXr/WY1J7Eec2CZnOIqZq35s='),
('6471772ab62bf8747056', '04e6c308c24a4f9', 'SPCI-202305271121149746', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 03:21:14', 'bn77iOgq5pEVNPJuGAt4SBdSy7q66ClgUZ/XFAtk3PY='),
('647177e91a9cd6801272', '04e6c308c24a4f9', 'SPTF-202305271124257036', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 03:24:25', 'Tn74FVxrCI0UZOCnZoEtuoqchpn/EA4zMhyPABMONvQ='),
('6471790ec32f10766848', '04e6c308c24a4f9', 'SPTF-202305271129182290', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 03:29:18', '6kozXoGVmaiPuC6YZWHznv09dK/YvfFO2t1AInS79h4='),
('6471799e4b3680151795', '04e6c308c24a4f9', 'SPTF-202305271131423166', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 03:31:42', 'qwlV087uEA0jzz8Ywecx5Be/BKhjouazlfHMJf5y+hE='),
('647179fb00c0d5980117', '04e6c308c24a4f9', 'SPTF-202305271133154488', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 03:33:15', '7hlTgqU6SZWHAIbuory7RM6ja9/eypKGYb+wRpqwmlg='),
('64717a5f0bd735093734', '04e6c308c24a4f9', 'SPTP-202305271134553600', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 03:34:55', 'V6Dmq0lbZq7LNTh7ZLHxVBzuxjBtGNuI5Ce3jLT/uoE='),
('64717a5f0d1e50160210', '37a46586659d462', 'SPPT-202305271134551678', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 03:34:55', 'BS3i1jbNJxaTrbQRW66QlsdCJdbIm9lx7Ow8SXmw3h8='),
('64717abe3c0171218564', '04e6c308c24a4f9', 'SPTP-202305271136302971', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 03:36:30', 'UXCGspz+tKByQmNYdSY+6CBXEBJkUCFdC2ZldNb6XXM='),
('64717abe3e28c5759953', '37a46586659d462', 'SPPT-202305271136303051', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 03:36:30', '/v1RLoLwBJF4ssgLvfU6CGig2AZCPAvG9ogV+0BsBCk='),
('64717ac6022e34710585', '04e6c308c24a4f9', 'SPTF-202305271136383263', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 03:36:38', 'HaIVYzYc2qCK2H7TcIuQczZU+oooWeBKA5lUsKjMfss='),
('64717ac602dee6965911', '37a46586659d462', 'SPTR-202305271136385632', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 03:36:38', 'OzDVOkHiLxlLySgLZbbBDdvwCrP7pJGC+k6MU0iG5Ao='),
('64717ac603dee5104087', '04e6c308c24a4f9', 'SPTF-202305271136388002', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 03:36:38', 'Pdr/+DdWNx9kIuPqpt4FpBvH5W/lJo+jeq63mJWevX8='),
('64717ac6043710175082', '37a46586659d462', 'SPTR-202305271136387590', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 03:36:38', 'uW/wYq3gdWPkvKEht5MRfx8BMhdlIzejpL6ZcW3vKxw='),
('64717b3de16c69440815', '04e6c308c24a4f9', 'SPTF-202305271138372796', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 03:38:37', '0LX4RJuknu909eIj/ejvKbj1/N3/IfAFlJ//L73Zsdg='),
('64717b5432d0b3701556', '04e6c308c24a4f9', 'SPTP-202305271139007711', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 03:39:00', 'xFq/zVQbPnnvdhLaNUEzdVz9nwS7D/X1/J3AE/wsH0M='),
('64717b54350cf6571269', '37a46586659d462', 'SPPT-202305271139006444', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 03:39:00', 'dIq/wp6CD+GIbe3Wntnf6l3+Pubh9tCaHe5fmQn6Ddo='),
('64717b72972690958374', '04e6c308c24a4f9', 'SPTP-202305271139307939', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 03:39:30', 'Egkqy32k/59eafPYPva7XWNJUl1F56PrSaw4l/V6Pfs='),
('64717b729a9421501161', '37a46586659d462', 'SPPT-202305271139305518', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 03:39:30', '8rFMieHdH25yX4hWvD9RzmcngZCu2IqkRuJIGjtiHnk='),
('64717b7e073589708326', '04e6c308c24a4f9', 'SPTF-202305271139428231', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 03:39:42', '8PqVP62cSIZrIOkNYIZVIM1GwjwdMb6DvhJDV8xb10Q='),
('64717b7e0810c3766939', '37a46586659d462', 'SPTR-202305271139422403', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 03:39:42', '/mdfkN9U4/0gwxVYErtlriWwcDnL39caWdIYwfZIip8='),
('64717b7e08c382331137', '04e6c308c24a4f9', 'SPTF-202305271139425522', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 03:39:42', 'wCyUiq7j8b7dUtnrQd1TIJ1Bvkr1k6DdjUsnhiYCUmk='),
('64717b7e09a7c1628310', '37a46586659d462', 'SPTR-202305271139428375', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 03:39:42', 'DNx31PKJ4QfIGso39KHlBDQAKYDMrfu/FjhdIFEUpAs='),
('64717ba9538884765392', '04e6c308c24a4f9', 'SPRF-202305271140257194', 'Received Transfer', 'Received a fund transfer', '2023-05-27 03:40:25', '7FQHusmVZ+Q1JtYk6Gdk/00irxDJjY09m+684g1nipA='),
('64717ba955c281334672', '37a46586659d462', 'SPSF-202305271140252425', 'Transfer Funds', 'You sent a fund transfer', '2023-05-27 03:40:25', 'HUVnQvmyBS7oXCHh0+BOg+WXe3QZg857wsxVAFIM6hk='),
('64717cb474fc00483686', '04e6c308c24a4f9', 'SPCI-202305271144522724', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 03:44:52', 'Zad5JEqc1W1C8O+AfQnD/F/YaTzwzhy9s7HyxcebVLQ='),
('6471e64e705994702642', '04e6c308c24a4f9', 'SPTF-202305271915267684', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 11:15:26', 'lHUVbzW/sNbGKtKbSq2oiQ0qmz4+VW0A1IK0xU0beFM='),
('6471e6d499b6a8323006', '04e6c308c24a4f9', 'SPTF-202305271917406582', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 11:17:40', 'EoA73oKaBLRnis4HioGgNmaIJqt38ZByHwBefXrMydY='),
('6471e8ac0aae74564991', '04e6c308c24a4f9', 'SPTF-202305271925327555', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 11:25:32', 'SEVIkvxpDdiURXMlXtDF9RVpuop47HnqYcVVgN4NIao='),
('64724921b9efa4045454', '04e6c308c24a4f9', 'SPTF-202305280217059517', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 18:17:05', 'LtBnirB081XYs78Vqrq9KQj8nS/bs5gNJEQIjmKjLmM='),
('64724a1da2a644214698', '04e6c308c24a4f9', 'SPTP-202305280221174439', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 18:21:17', '2drXOuA9UWTcYPow0rwD6LId8TZtRqSBkw8YFQ1UGms='),
('64724a1da4d125547251', '37a46586659d462', 'SPPT-202305280221178487', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 18:21:17', 'cnuxWi0HMMZrA7LGgYezJ5GbVdcvU7oCXaLaLXkLo3Y='),
('64724ca50a9fe9254658', '04e6c308c24a4f9', 'SPTF-202305280232053500', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 18:32:05', 'Dbzu4dt3qqvWwp0xafiRuWDlMGOydKoOFpqmeD64uLU='),
('64724ca50bb7b2052533', '37a46586659d462', 'SPTR-202305280232055898', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 18:32:05', '+LpuVSidhyjGA4WasplXoL5kO0haTOJ7FirBSYzeFRw='),
('64724cc6c73fa4620374', '04e6c308c24a4f9', 'SPCI-202305280232386891', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 18:32:38', 'v9afrRWpF2b5ObRm5ki2TCrSOd3/bl3ih8Tl13zwrg0='),
('64724d0a4b3af0084699', '04e6c308c24a4f9', 'SPCI-202305280233463255', 'Cash In', 'Cashed In via PayMongo', '2023-05-27 18:33:46', 'jjbzK0vIDN2YBSZB3BEPHRr6YNTJZdV7Lr47CNtqCE0='),
('64724d282a6277211514', '04e6c308c24a4f9', 'SPTF-202305280234165283', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 18:34:16', 'LdHEZye1dQ4SQ4HgT3qXUX4pESzokCTEnspA9ckQoxM='),
('64724dffd42475407755', '04e6c308c24a4f9', 'SPTF-202305280237518557', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-27 18:37:51', 'SX4t1/A+Gk0W0IESMvT83Bgf9wWrN0zF6wvw9eCoTxI='),
('64724e3d7bfbf1201851', '04e6c308c24a4f9', 'SPTP-202305280238532422', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-27 18:38:53', 'sW2+wkEDqnfmd4ZV7L7ae2E5InnVC7rHUZtNu7Y/vIM='),
('64724e3d7de519032546', '37a46586659d462', 'SPPT-202305280238533959', 'Purchased Ticket', 'Purchased a ticket', '2023-05-27 18:38:53', 'JpJjYEG8YweLoQNfW/Kipjv84jHAP72F8qVLVy4whow='),
('64724ea99ac2a8027194', '37a46586659d462', 'SPRF-202305280240414449', 'Received Transfer', 'Received a fund transfer', '2023-05-27 18:40:41', 'yoWFLS+ENBm/1ecfYIXTH36j6izVQILDDPkqf9MXva0='),
('64724ea99cae95794388', '04e6c308c24a4f9', 'SPSF-202305280240419260', 'Transfer Funds', 'You sent a fund transfer', '2023-05-27 18:40:41', '2trhxMcJZBozXuNuVOu7o3CqXeM5Y43VVnrbdrjCTkM='),
('64724ef7a96df3578001', '04e6c308c24a4f9', 'SPRF-202305280241595006', 'Received Transfer', 'Received a fund transfer', '2023-05-27 18:41:59', 'i2UdXyFGkm6VDLJLy3PPaLEaJKXzbhiAfaXDeYokJj4='),
('64724ef7ab9da0929343', '37a46586659d462', 'SPSF-202305280241594357', 'Transfer Funds', 'You sent a fund transfer', '2023-05-27 18:41:59', 'aHnHdYcQLACkW4AMOxE9OSlz7SCXoedaQz4cpapTKtM='),
('64724f155d8b97573242', '04e6c308c24a4f9', 'SPRF-202305280242295049', 'Received Transfer', 'Received a fund transfer', '2023-05-27 18:42:29', 'UAGihj1l5u14FQ1/jH9nNwmkj6PCkpvfmbo+JMZT43s='),
('64724f155f72a5665870', '37a46586659d462', 'SPSF-202305280242293644', 'Transfer Funds', 'You sent a fund transfer', '2023-05-27 18:42:29', 'OkDQo3IGUJX5kjBRugAU+pmHDdD08meIbKISKtBHpR0='),
('64724fb3746445211831', '04e6c308c24a4f9', 'SPTF-202305280245071790', 'Customer Refund', 'Refunded a customer ticket', '2023-05-27 18:45:07', '25jrBftuzOKa1vDCxc+RP15JKllhP4gebTX7zXu1gCg='),
('64724fb3767ab4741316', '37a46586659d462', 'SPTR-202305280245075653', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-27 18:45:07', 'tB6lRM/VYZApT/pMx4MkeDi7T6VVlFOnAvHcD+x1QU4='),
('64731a3368e0c5759339', '04e6c308c24a4f9', 'SPTF-202305281709076780', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-28 09:09:07', 'nLCGit2MQTgtwYKxVVJca12rKAn8paAmZch7hJJ+sNw='),
('64731a6097c9b7952961', '04e6c308c24a4f9', 'SPTP-202305281709524642', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-28 09:09:52', 'PUw614Z1t73cCvih5e9qB8F0RH5PWfnnr3G4a4/YXBQ='),
('64731b8c9ad5e8114783', '04e6c308c24a4f9', 'SPRF-202305281714523065', 'Received Transfer', 'Received a fund transfer', '2023-05-28 09:14:52', '+4Ro5MYxj/stHQw9K36cseqzbL4oJaPzVpyTZqxBPpQ='),
('64735439c60ed8460929', '04e6c308c24a4f9', 'SPTF-202305282116417129', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-28 13:16:41', 'nSRWvLnIdCaJMAZ4hJ8wG4jFVa01kF1gIkx26bZbQcw='),
('64738705399a95711130', '04e6c308c24a4f9', 'SPTF-202305290053254555', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-28 16:53:25', 'Oyl370g4Ax1SvgBG+VcliwB4AAPEby6OA1mHzgX8k2Y='),
('647397ce664b34719494', '04e6c308c24a4f9', 'SPTF-202305290205024073', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-28 18:05:02', '4nayW2E7V3vah+90DKTPClDagpkw5N6KENHikuhYQO4='),
('64739887177369117074', '04e6c308c24a4f9', 'SPTP-202305290208071991', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-28 18:08:07', '4FlBp2uKfmU28wxVaG6U2/gl4rtJDS1WPmLgc16PJOA='),
('647398871ad583544069', '37a46586659d462', 'SPPT-202305290208079707', 'Purchased Ticket', 'Purchased a ticket', '2023-05-28 18:08:07', 'zOdbe7RA/nX5Pu29PxYbPzKH3L5MM2kMTSgXxb9wX+Q='),
('64740d5571d723886043', '04e6c308c24a4f9', 'SPTP-202305291026291914', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-29 02:26:29', 'JYn8PXCamhrmaO46TvJPfoL1kNseEOiAL0bG9Moz0uk='),
('64740d5573d201229900', '37a46586659d462', 'SPPT-202305291026296394', 'Purchased Ticket', 'Purchased a ticket', '2023-05-29 02:26:29', 'Jxgsh9nP51+sCgPS1ioMgpI0Lke5eyWy1UNsGjL5BaQ='),
('64741f4f432161251015', '04e6c308c24a4f9', 'SPTF-202305291143119345', 'Customer Refund', 'Refunded a customer ticket', '2023-05-29 03:43:11', 'O0jLCExeyYAliVNE02KpBG6tkgTVoMN1XLFLf4FtoKY='),
('64741f4f446914670419', '37a46586659d462', 'SPTR-202305291143112273', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-29 03:43:11', 'hySQsUN90DkprnCs3kwFVQwiioGG+JY9Z0AeFFQsLCE='),
('64741f4f453816180734', '04e6c308c24a4f9', 'SPTF-202305291143111062', 'Customer Refund', 'Refunded a customer ticket', '2023-05-29 03:43:11', 'NVcP/eAbZnvVZ6A8eHQIR7eeeNEvVjTxHaUyUW5a0vM='),
('64741f4f45a2d3855745', '37a46586659d462', 'SPTR-202305291143112512', 'Ticket Refund', 'Driver cancelled his trip', '2023-05-29 03:43:11', 'r5OGdE+msaST5mQFIaQ2JJESFGRis3AQN++0//NphCw='),
('64741f7a4c7786914187', '04e6c308c24a4f9', 'SPTF-202305291143549519', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-29 03:43:54', 'KEzWNE0gPyjiLY2v5awz2j67EsgL4s3G5f634oCCISw='),
('647420543a80d1403185', '04e6c308c24a4f9', 'SPTP-202305291147325419', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-29 03:47:32', 'IMc5oLw4JajafLReGs9yyKDTADxk3lfAHMd3kcHMcoc='),
('647420543caae3668053', '37a46586659d462', 'SPPT-202305291147321741', 'Purchased Ticket', 'Purchased a ticket', '2023-05-29 03:47:32', 'pDK7JfcifmfB6HrFU6iuwfoK9l9f6GeKSDRlST7DCrY='),
('647422a01092c2333292', '04e6c308c24a4f9', 'SPTP-202305291157202531', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-29 03:57:20', '0o7GHT8ppBhdjQfNMi+No3F0I00LIVNQH9+IRVqOYsU='),
('647422a011a1b1544812', '37a46586659d462', 'SPPT-202305291157202698', 'Purchased Ticket', 'Purchased a ticket', '2023-05-29 03:57:20', 'xkwSjlut0q6ce0SIdQCqCfKTiaW6AMNMtzmDT2ZOvco='),
('6475bd012c6b56241752', '04e6c308c24a4f9', 'SPCI-202305301708173244', 'Cash In', 'Cashed In via PayMongo', '2023-05-30 09:08:17', '/qtDwJqkYJqoMKxhEo+mUuLcXAqlz1ooSCrVuJQ2gcg='),
('6475bd7e6378e7624153', '04e6c308c24a4f9', 'SPTF-202305301710227741', 'Terminal Fee', 'Payed Terminal Fee', '2023-05-30 09:10:22', 'P8OQzirIkBk/EIHChr9Omx1KdkJbwwZRQtoDcdYwLoM='),
('6475bd88d3e470274417', '04e6c308c24a4f9', 'SPRF-202305301710328365', 'Received Transfer', 'Received a fund transfer', '2023-05-30 09:10:32', 'U7ccHJPOho7X6DreuvJgqpIe1tOhGVQKdn0v4rniO+4='),
('6475bd88d5d583507887', '37a46586659d462', 'SPSF-202305301710326122', 'Transfer Funds', 'You sent a fund transfer', '2023-05-30 09:10:32', 'v7c+dVqkvn35f9e40TRwuaRyVSwrjK4nZeGZbnyiqPU='),
('6475be2061a010962123', '04e6c308c24a4f9', 'SPTP-202305301713043763', 'Ticket Payment', 'Customer purchased a ticket', '2023-05-30 09:13:04', 'QW6zcfvyC5X0yskFfjQYEiv2YMz6jctsm4GRa67Sj3Q='),
('6475be20650f56634173', '37a46586659d462', 'SPPT-202305301713046245', 'Purchased Ticket', 'Purchased a ticket', '2023-05-30 09:13:04', 'Jsi468qaNrj2/d7+ERvTPoc38jboK6pPg9tjM2VOZJY='),
('6475bf70b561d1769574', '04e6c308c24a4f9', 'SPRF-202305301718408801', 'Received Transfer', 'Received a fund transfer', '2023-05-30 09:18:40', 'PifilgfPMd5HLmztLY3Lr4cF6bJtjoOQT6PwHUOdQJ4='),
('6475bf70b75119825711', '37a46586659d462', 'SPSF-202305301718401131', 'Transfer Funds', 'You sent a fund transfer', '2023-05-30 09:18:40', 'guNmJJ2CodoEkD4FK6FD3AKgWOL8YeQCey2sxRnBwrk='),
('6475c4733b65b4277509', '37a46586659d462', 'SPRF-202305301740032215', 'Received Transfer', 'Received a fund transfer', '2023-05-30 09:40:03', 'RP5wLiQgMJeN1OQXp4GJtKoIsBmZtLABNlSi6EhfH5M='),
('6475c4733cbc17961823', '04e6c308c24a4f9', 'SPSF-202305301740033322', 'Transfer Funds', 'You sent a fund transfer', '2023-05-30 09:40:03', 'SPb4R9l/lbSHJr+VcdlW1C4CqXQTLjmSzOWKetnsWig='),
('6475c47907c569780693', '37a46586659d462', 'SPRF-202305301740094049', 'Received Transfer', 'Received a fund transfer', '2023-05-30 09:40:09', '6rmMlMmCbNdgFEANCMXGYXUdYb9OvOkvULd2W1FiSVw='),
('6475c479085c78148300', '04e6c308c24a4f9', 'SPSF-202305301740099849', 'Transfer Funds', 'You sent a fund transfer', '2023-05-30 09:40:09', '7b34dB9Lq8jFJbL0dkA+F0JTni1DDOD/hXGZqCWbRaQ='),
('6475c4add2b742487662', '04e6c308c24a4f9', 'SPRF-202305301741014113', 'Received Transfer', 'Received a fund transfer', '2023-05-30 09:41:01', 'tL1V8GxZ0Vb2493q80ELp8BNjSdwD/PeG1M263tRK0Y='),
('6475c4add4cc76363535', '37a46586659d462', 'SPSF-202305301741013921', 'Transfer Funds', 'You sent a fund transfer', '2023-05-30 09:41:01', 'DLk77nrVkpUKx4VzIRl11wCsRmu6jaxcMZeiNpo1NJM=');

-- --------------------------------------------------------

--
-- Table structure for table `TripHistory`
--

CREATE TABLE `TripHistory` (
  `tripID` int(11) NOT NULL,
  `accountID` varchar(50) NOT NULL,
  `tripCode` int(11) NOT NULL,
  `busCode` varchar(50) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `capacity` int(11) NOT NULL,
  `availableSeats` int(11) NOT NULL DEFAULT '0',
  `departureTime` varchar(15) NOT NULL,
  `status` enum('Available','Departed','Canceled','') NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `TripHistory`
--

INSERT INTO `TripHistory` (`tripID`, `accountID`, `tripCode`, `busCode`, `timestamp`, `capacity`, `availableSeats`, `departureTime`, `status`) VALUES
(91, '04e6c308c24a4f9', 1, '123', '2023-05-28 16:53:25', 90, 0, '1:23 AM', 'Canceled'),
(92, '04e6c308c24a4f9', 1, '123', '2023-05-28 18:05:02', 90, 3, '3:04 AM', 'Canceled'),
(93, '04e6c308c24a4f9', 1, '123', '2023-05-29 03:43:54', 50, 3, '12:43 PM', 'Departed'),
(94, '04e6c308c24a4f9', 1, '123', '2023-05-30 09:10:22', 50, 2, '6:10 PM', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `Wallet`
--

CREATE TABLE `Wallet` (
  `walletID` varchar(50) NOT NULL,
  `accountID` varchar(40) NOT NULL,
  `balance` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `Wallet`
--

INSERT INTO `Wallet` (`walletID`, `accountID`, `balance`) VALUES
('647056c55efde', '37a46586659d462', '/PHuhwnJIY9MPoUDy618Cgipz+6yay4gq2dIPHk73lQ='),
('64705751ec73e', '04e6c308c24a4f9', 'izasm+p3QtVGkmcO406K1THThYzUi4akVzrzOc9yo/c='),
('647354944d0ea', '08f4ef9db6f145d', 'rDI6g0trhwPTCeR6QTJ34VImST0o+A5YP7PWPxI7cNA='),
('6475bc715b45a', '0a78c51d06d9423', 'tT8ukvnQyMIjkUljj1EzZkkOIoKuHyp0RgjkypA75l0=');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Accounts`
--
ALTER TABLE `Accounts`
  ADD PRIMARY KEY (`accountID`);

--
-- Indexes for table `Destinations`
--
ALTER TABLE `Destinations`
  ADD PRIMARY KEY (`tripCode`);

--
-- Indexes for table `DriverDetails`
--
ALTER TABLE `DriverDetails`
  ADD UNIQUE KEY `licenceID` (`licenseID`),
  ADD UNIQUE KEY `busCode` (`busCode`),
  ADD KEY `accNum5` (`accountID`);

--
-- Indexes for table `Security`
--
ALTER TABLE `Security`
  ADD KEY `accNum1` (`accountID`);

--
-- Indexes for table `Tickets`
--
ALTER TABLE `Tickets`
  ADD PRIMARY KEY (`ticketID`),
  ADD KEY `accNum7` (`accountID`),
  ADD KEY `tripID1` (`tripID`);

--
-- Indexes for table `Transactions`
--
ALTER TABLE `Transactions`
  ADD PRIMARY KEY (`transactionID`),
  ADD UNIQUE KEY `referenceNum` (`referenceNum`),
  ADD KEY `accNum2` (`accountID`);

--
-- Indexes for table `TripHistory`
--
ALTER TABLE `TripHistory`
  ADD PRIMARY KEY (`tripID`),
  ADD KEY `accNum6` (`accountID`),
  ADD KEY `tripCode` (`tripCode`);

--
-- Indexes for table `Wallet`
--
ALTER TABLE `Wallet`
  ADD PRIMARY KEY (`walletID`),
  ADD KEY `accNum3` (`accountID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Destinations`
--
ALTER TABLE `Destinations`
  MODIFY `tripCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `Tickets`
--
ALTER TABLE `Tickets`
  MODIFY `ticketID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `TripHistory`
--
ALTER TABLE `TripHistory`
  MODIFY `tripID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `DriverDetails`
--
ALTER TABLE `DriverDetails`
  ADD CONSTRAINT `accNum5` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `Security`
--
ALTER TABLE `Security`
  ADD CONSTRAINT `accNum1` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `Tickets`
--
ALTER TABLE `Tickets`
  ADD CONSTRAINT `accNum7` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tripID1` FOREIGN KEY (`tripID`) REFERENCES `TripHistory` (`tripID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `Transactions`
--
ALTER TABLE `Transactions`
  ADD CONSTRAINT `accNum2` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `TripHistory`
--
ALTER TABLE `TripHistory`
  ADD CONSTRAINT `accNum6` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tripCode` FOREIGN KEY (`tripCode`) REFERENCES `Destinations` (`tripCode`) ON UPDATE CASCADE;

--
-- Constraints for table `Wallet`
--
ALTER TABLE `Wallet`
  ADD CONSTRAINT `accNum3` FOREIGN KEY (`accountID`) REFERENCES `Accounts` (`accountID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
