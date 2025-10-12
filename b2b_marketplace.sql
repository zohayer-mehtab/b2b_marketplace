-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 12, 2025 at 07:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `b2b_marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `ID` int(11) NOT NULL,
  `Name` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`ID`, `Name`) VALUES
(2201, 'Smartphones'),
(2202, 'Laptops'),
(2204, 'Vegetable');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `ID` int(50) NOT NULL,
  `Order_id` int(50) NOT NULL,
  `Sender_id` int(11) NOT NULL,
  `Receiver_id` int(11) NOT NULL,
  `Message_text` text NOT NULL,
  `Timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`ID`, `Order_id`, `Sender_id`, `Receiver_id`, `Message_text`, `Timestamp`) VALUES
(1, 1, 1, 2, 'fxfs', '2025-10-08 19:11:21'),
(2, 2, 1, 2, 'tdfhhgtf', '2025-10-09 13:27:07'),
(3, 3, 1, 2, 'dsadfsa', '2025-10-09 14:57:16'),
(4, 4, 1, 2, 'fsaddf', '2025-10-09 15:01:38'),
(5, 5, 1, 6, 'gfikljjh56', '2025-10-09 15:40:17'),
(6, 6, 1, 2, 'Testffdsafssdfds123', '2025-10-09 19:28:34'),
(7, 7, 1, 2, 'Testdsafl;k;afkja', '2025-10-10 14:15:12'),
(8, 8, 1, 6, 'zfdsafaaads', '2025-10-10 17:09:47'),
(9, 9, 1, 2, 'asdklfs;fdsfsffdfa', '2025-10-11 08:50:40'),
(10, 10, 1, 2, 'Lorem ipsum (/ˌlɔː.rəm ˈɪp.səm/ LOR-əm IP-səm) is a dummy or placeholder text commonly used in graphic design, publishing, and web development. Its purpose is to permit a page layout to be designed, independently of the copy that will subsequently populate it, or to demonstrate various fonts of a typeface without meaningful text that could be distracting.', '2025-10-11 11:42:41'),
(11, 11, 1, 2, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-11 18:52:02'),
(12, 12, 1, 2, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-11 18:52:20'),
(13, 13, 1, 2, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-11 19:02:01'),
(14, 14, 1, 6, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-12 13:37:21'),
(15, 15, 1, 7, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-12 15:08:20'),
(16, 16, 1, 7, 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-12 15:25:22'),
(17, 17, 1, 2, 'dfdlorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', '2025-10-12 17:04:32'),
(18, 18, 1, 2, 'hjadsflhd', '2025-10-12 17:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ID` int(50) NOT NULL,
  `Buyer_id` int(11) NOT NULL,
  `Supplier_id` int(11) NOT NULL,
  `Status` enum('Pending','Confirmed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `OrderDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ID`, `Buyer_id`, `Supplier_id`, `Status`, `OrderDate`) VALUES
(1, 1, 2, 'Cancelled', '2025-10-09 15:39:23'),
(2, 1, 2, 'Confirmed', '2025-10-09 15:39:23'),
(3, 1, 2, 'Pending', '2025-10-09 15:39:23'),
(4, 1, 2, 'Pending', '2025-10-09 15:39:23'),
(5, 1, 6, 'Delivered', '2025-10-09 15:40:17'),
(6, 1, 2, 'Shipped', '2025-10-09 19:28:34'),
(7, 1, 2, 'Confirmed', '2025-10-10 14:15:12'),
(8, 1, 6, 'Pending', '2025-10-10 17:09:47'),
(9, 1, 2, 'Confirmed', '2025-10-11 08:50:40'),
(10, 1, 2, 'Shipped', '2025-10-11 11:42:41'),
(11, 1, 2, 'Confirmed', '2025-10-11 18:52:02'),
(14, 1, 6, 'Pending', '2025-10-12 13:37:21'),
(15, 1, 7, 'Shipped', '2025-10-12 15:08:20'),
(16, 1, 7, 'Confirmed', '2025-10-12 15:25:22'),
(17, 1, 2, 'Pending', '2025-10-12 17:04:32'),
(18, 1, 2, 'Confirmed', '2025-10-12 17:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `ID` int(50) NOT NULL,
  `Order_id` int(50) NOT NULL,
  `Product_id` int(11) DEFAULT NULL,
  `Quantity` int(11) NOT NULL,
  `Price` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`ID`, `Order_id`, `Product_id`, `Quantity`, `Price`) VALUES
(1, 1, 1104, 3, 129999.00),
(2, 2, 1104, 2, 129999.00),
(3, 3, 1104, 1, 129999.00),
(4, 4, 1104, 1, 129999.00),
(6, 6, 1104, 3, 129999.00),
(7, 6, 1103, 2, 79999.00),
(8, 7, 1104, 3, 129999.00),
(9, 7, 1103, 3, 79999.00),
(11, 9, 1108, 3, 219600.00),
(12, 10, 1104, 2, 129999.00),
(13, 11, 1104, 1, 129999.00),
(14, 12, 1103, 1, 79999.00),
(15, 13, 1110, 15, 268400.00),
(16, 14, 1112, 41, 123.00),
(17, 15, 1114, 1, 12999.00),
(18, 16, 1115, 1, 1232.00),
(19, 17, 1104, 3, 129999.00),
(20, 18, 1103, 100, 79999.00);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ID` int(11) NOT NULL,
  `Supplier_id` int(11) NOT NULL,
  `Category_id` int(11) NOT NULL,
  `Title` varchar(20) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `Price` decimal(12,2) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Status` enum('Available','Stockout') NOT NULL,
  `ApprovalStatus` enum('In review','Approved','Declined') NOT NULL DEFAULT 'In review',
  `Image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ID`, `Supplier_id`, `Category_id`, `Title`, `Description`, `Price`, `Quantity`, `Status`, `ApprovalStatus`, `Image_path`) VALUES
(1103, 2, 2201, 'Iphone 17', 'Meet the new iPhone 17. Designed with contoured edges, thinner borders, and durable materials like Ceramic Shield 2 on the front.', 79999.00, 3, 'Available', 'Approved', NULL),
(1104, 2, 2201, 'Iphone 17 Pro', 'Introducing iPhone 17 Pro, designed from the inside out to be the most powerful iPhone model ever made.', 129999.00, 44, 'Available', 'Approved', NULL),
(1105, 2, 2202, 'ZenBook Pro', 'A premium ultrabook with a stunning 4K display.', 182880.00, 30, 'Available', 'Approved', NULL),
(1106, 2, 2202, 'Legion 5', 'A powerful gaming laptop with a high-refresh-rate screen.', 152500.00, 25, 'Available', 'Approved', NULL),
(1107, 2, 2202, 'Spectre x360', 'A versatile 2-in-1 convertible laptop with a sleek design.', 164700.00, 5, 'Available', 'Approved', NULL),
(1108, 2, 2202, 'XPS 15', 'A top-of-the-line laptop for creative professionals.', 219600.00, 14, 'Available', 'Approved', NULL),
(1109, 2, 2202, 'Swift 3', 'An affordable and lightweight laptop for everyday use.', 91500.00, 9, 'Available', 'Approved', NULL),
(1110, 2, 2202, 'Blade 15', 'A high-end gaming laptop with a premium build quality.', 268400.00, 14, 'Available', 'Approved', NULL),
(1111, 6, 2201, 'Samsung Note 10 Plus', 'lorem ipsum dolor amite tomo mtor sfat la fssf lorem ipsum dolor amite tomo mtor sfat la fssf lorem ipsum dolor amit e tomo mtor sfat la fssf', 120.00, 20, 'Available', 'Approved', NULL),
(1112, 6, 2201, 'Iphone X', 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', 123.00, 19, 'Available', 'Approved', NULL),
(1113, 6, 2201, 'Iphone 12 Pro Max', 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', 100000.00, 0, 'Stockout', 'Declined', NULL),
(1114, 7, 2201, 'Iphone 13 Pro', 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', 12999.00, 32, 'Available', 'In review', NULL),
(1115, 7, 2201, 'Iphone 13 Pro Max', 'lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet lorem ipsum dolor imit simet', 1232.00, 11, 'Available', 'Approved', 'uploads/product_1115_68ebc7cb7c8802.77378261.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `role` int(1) NOT NULL,
  `ID` int(11) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Phone` int(11) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`role`, `ID`, `Email`, `Name`, `Address`, `Phone`, `Password`) VALUES
(1, 1, 'iftee12@gmail.com', 'Iftee', 'Bahaddarhat, Chittagong', 1234567890, 'dsaf'),
(2, 2, 'jarif@gmail.com', 'Jarif', 'Sughandha, Chittagong', 2147483647, '12345'),
(3, 3, 'zohayer@gmail.com', 'Zohayer', 'Bashundhara, Dhaka', 2147483647, '12345'),
(2, 6, 'zohayer.trash@gmail.com', 'Zohayer Mehtab', 'Road 4, D Block,', 1857169699, '123'),
(2, 7, 'Dihan@gmail.com', 'Dihan', 'Road 4, F Block,', 1857169699, '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `Order_id` (`Order_id`),
  ADD KEY `Sender_id` (`Sender_id`),
  ADD KEY `Receiver_id` (`Receiver_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `Buyer_id` (`Buyer_id`),
  ADD KEY `Supplier_id` (`Supplier_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `Order_id` (`Order_id`),
  ADD KEY `Product_id` (`Product_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `Supplier_id` (`Supplier_id`),
  ADD KEY `Category_id` (`Category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2205;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `ID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `ID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1116;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`Order_id`) REFERENCES `orders` (`ID`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`Sender_id`) REFERENCES `users` (`ID`),
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`Receiver_id`) REFERENCES `users` (`ID`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Buyer_id`) REFERENCES `users` (`ID`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`Supplier_id`) REFERENCES `users` (`ID`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`Order_id`) REFERENCES `orders` (`ID`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`Product_id`) REFERENCES `product` (`ID`) ON DELETE SET NULL;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`Supplier_id`) REFERENCES `users` (`ID`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`Category_id`) REFERENCES `category` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
