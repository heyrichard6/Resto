-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 10:26 AM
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
-- Database: `db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `AdminID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `LastLogin` datetime DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`AdminID`, `Username`, `Password`, `Name`, `Email`, `LastLogin`, `CreatedAt`) VALUES
(1, 'admin', '$2y$10$8tPkytAYSGRvQREV/1UgwOw.mYwCrXCJR7qOdtLvS8GYIHekY7BGi', 'Administrator', NULL, NULL, '2025-11-04 13:07:17'),
(2, 'admin1', '$2y$10$T1So1Cw0ynJBWdvsKvL6iOI7NFtlDi9FOigMFpopokBqbx9LoolBa', '', NULL, '2025-11-04 16:55:31', '2025-11-04 13:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `CategoryID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`CategoryID`, `Name`, `Description`) VALUES
(7, 'Appetizers / Starters', 'Small dishes served before the main meal'),
(8, 'Main Course', 'Main dishes (rice meals, pasta, meat, etc.)'),
(9, 'Desserts', 'Cakes, ice cream, pastries, sweets'),
(10, 'Beverages', 'Drinks (juices, sodas, coffee, tea)'),
(11, 'Snacks / Sides', 'Fries, chips, garlic bread, etc.'),
(12, 'Breakfast', 'Morning meals like pancakes, silog meals');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `CustomerID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Contact` varchar(50) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`CustomerID`, `Name`, `Contact`, `Email`) VALUES
(1, 'RIchard', '09623184272', 'johnrichard.javier2@gmail.com'),
(2, 'Riri', '09876536221', 'Admin@gmail.com'),
(4, 'henry', '09565321565', 'henry@gmail.com'),
(5, 'Micheal', '09785674734', 'wkfgba@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `EmployeeID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Role` varchar(50) DEFAULT NULL,
  `Contact` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`EmployeeID`, `Name`, `Role`, `Contact`) VALUES
(1, 'John', 'Manager', '09613212351'),
(2, 'Dude', 'Chief', '09182497812'),
(3, 'nicole', 'Cashier', '09454512178'),
(4, 'zaldy', 'Waiter', '09655124548'),
(5, 'Tino', 'Guard', '09784512157');

-- --------------------------------------------------------

--
-- Table structure for table `menuitems`
--

CREATE TABLE `menuitems` (
  `ItemID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `CategoryID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuitems`
--

INSERT INTO `menuitems` (`ItemID`, `Name`, `Description`, `Price`, `CategoryID`) VALUES
(1, 'Garlic Bread', 'Toasted bread topped with garlic butter and herbs.', 90.00, 7),
(2, 'Chicken Adobo', 'Classic Filipino dish of chicken braised in soy sauce, vinegar, garlic, and spices.', 150.00, 8),
(3, 'Leche Flan', 'Smooth caramel custard dessert made with eggs and milk.', 120.00, 9),
(4, 'Mango Shake', 'Blended fresh mango with ice and milk.', 50.00, 10),
(5, 'Coffee', 'Hot brewed coffee, perfect for mornings or after meals.', 90.00, 10),
(6, 'Grilled Pork Chop', 'Seasoned pork chop grilled to perfection, served with rice or sides.', 150.00, 8),
(7, 'Seafood Platter', 'Assorted seafood like fish, shrimp, and squid served with dips.', 350.00, 8),
(8, 'Calamaris', 'Fried squid rings served with tartar or marinara sauce.', 180.00, 7),
(9, 'Pancakes', 'Fluffy pancakes served with syrup and butter.', 110.00, 12),
(10, 'French Fries', 'Crispy fried potato sticks, lightly salted.', 80.00, 11),
(11, 'Nachos', 'Tortilla chips topped with cheese and optional salsa or beef.', 105.00, 11),
(12, 'Tapsilog', 'Beef tapa with garlic rice and fried egg.', 115.00, 12),
(13, 'Iced Tea', 'Refreshing cold tea with lemon or calamansi.', 70.00, 10),
(14, 'Fried Chicken with Rice', 'Crispy fried chicken served with steamed rice and gravy.', 110.00, 8);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `OrderDetailID` int(11) NOT NULL,
  `OrderID` int(11) DEFAULT NULL,
  `ItemID` int(11) DEFAULT NULL,
  `Quantity` int(11) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`OrderDetailID`, `OrderID`, `ItemID`, `Quantity`, `Price`) VALUES
(1, 4, 12, 16, 115.00),
(2, 5, 11, 1, 105.00),
(3, 5, 9, 4, 110.00),
(4, 5, 7, 4, 350.00),
(5, 6, 10, 3, 80.00),
(6, 7, 11, 12, 105.00),
(7, 7, 13, 1, 70.00),
(8, 8, 12, 1, 115.00),
(9, 8, 13, 1, 70.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `EmployeeID` int(11) DEFAULT NULL,
  `OrderDate` datetime DEFAULT current_timestamp(),
  `TotalAmount` decimal(10,2) NOT NULL,
  `TableID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `CustomerID`, `EmployeeID`, `OrderDate`, `TotalAmount`, `TableID`) VALUES
(4, 4, 5, '2025-11-04 15:28:22', 1840.00, 3),
(5, 1, 1, '2025-11-04 15:28:49', 1945.00, 1),
(6, 2, 2, '2025-11-04 15:34:04', 240.00, 1),
(7, 2, 2, '2025-11-04 15:49:01', 1330.00, 1),
(8, 5, 1, '2025-11-04 17:18:30', 185.00, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `TableID` int(11) NOT NULL,
  `Number` int(11) NOT NULL,
  `Capacity` int(11) NOT NULL,
  `Status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`TableID`, `Number`, `Capacity`, `Status`) VALUES
(1, 1, 6, 'Occupied'),
(2, 2, 4, 'Occupied'),
(3, 3, 5, 'Occupied'),
(4, 4, 8, 'Reserved'),
(5, 5, 10, 'Available'),
(6, 6, 9, 'Available'),
(7, 7, 8, 'Occupied'),
(8, 8, 6, 'Available'),
(9, 9, 6, 'Reserved'),
(14, 10, 12, 'Reserved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`EmployeeID`);

--
-- Indexes for table `menuitems`
--
ALTER TABLE `menuitems`
  ADD PRIMARY KEY (`ItemID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`OrderDetailID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `EmployeeID` (`EmployeeID`),
  ADD KEY `TableID` (`TableID`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`TableID`),
  ADD UNIQUE KEY `Number` (`Number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `EmployeeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menuitems`
--
ALTER TABLE `menuitems`
  MODIFY `ItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `OrderDetailID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menuitems`
--
ALTER TABLE `menuitems`
  ADD CONSTRAINT `menuitems_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `menuitems` (`ItemID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`EmployeeID`) REFERENCES `employees` (`EmployeeID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`TableID`) REFERENCES `tables` (`TableID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`TableID`) REFERENCES `tables` (`TableID`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
