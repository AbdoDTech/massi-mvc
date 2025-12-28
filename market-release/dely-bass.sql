-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2021 at 11:59 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dely-bass`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_password`, `admin_email`, `full_name`, `role`) VALUES
(1, 'admin', '0c7540eb7e65b553ec1ba6b20de79608', 'admin@gmail.com', 'sahi abderrahmen', 'boss'),
(2, 'houssam', 'ee33827ee0bbb2f4af22c535a1b991d5', 'hsmnassa@gmail.com', 'houssam nasser', 'livreur'),
(3, 'layla', 'ffcbf615062372d45ab52ccaeea70830', 'laylana@hotmail.fr', 'layla houchi', 'admin'),
(4, 'ziko', '57e7aed11a1a226d71947544082931ff', 'zakitjr@gmail.com', 'Zakaria Debbahe', 'admin'),
(5, 'khalil', 'a4e5f33ef8154ee3d7e292422800ede7', 'khalilbdr@gmail.com', 'khalil bedar', 'livreur'),
(7, 'najim', 'fb5c0663eb132e138d3d5f7bf78218de', 'najisba@gmail.com', 'Najim Sbahi', 'moderateur');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(250) NOT NULL,
  `cat_description` varchar(250) NOT NULL,
  `cat_level` int(11) NOT NULL DEFAULT 0,
  `cat_father` int(11) NOT NULL,
  `cat_view` int(11) NOT NULL DEFAULT 0,
  `admin_id` int(11) NOT NULL,
  `cat_picture` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`, `cat_description`, `cat_level`, `cat_father`, `cat_view`, `admin_id`, `cat_picture`) VALUES
(1, 'Marché', 'viand legume ext....', 0, 0, 0, 1, ''),
(2, 'Cremerie', 'lait et fromage ext...', 0, 0, 0, 1, ''),
(3, 'Epicerie', 'produite alimentaire', 0, 0, 0, 1, ''),
(4, 'Biscuiterie', 'biscuit et cereale', 0, 0, 0, 1, ''),
(5, 'Congelé', 'viand et legume', 0, 0, 0, 1, ''),
(6, 'Boisson', 'Limonad et Jeu', 0, 0, 0, 1, ''),
(7, 'Drogerie', 'drogerie', 0, 0, 0, 1, ''),
(8, 'Hygiene', 'hygiene ', 0, 0, 0, 1, ''),
(9, 'Bébé', 'bébé', 0, 0, 0, 1, ''),
(10, 'Légume', 'Pome de Tere ex....', 1, 1, 69, 1, ''),
(11, 'Fruits', 'Fruits', 1, 1, 169, 1, ''),
(17, 'Boucherie', 'Viand', 1, 1, 21, 1, ''),
(18, 'Poisson', 'Viand', 1, 1, 34, 1, ''),
(19, 'Charcuterie', 'charcuterie EXT.....', 1, 1, 19, 1, ''),
(20, 'Lait', 'lait, lben, rayeb', 1, 2, 406, 1, ''),
(21, 'œuf et Dioul', 'œuf et dioul', 1, 2, 18, 1, ''),
(22, 'Yaourt', 'Danon Somame ...', 1, 2, 22, 1, ''),
(23, 'Fromage ', 'greieur fromage blue fromage rouge', 1, 2, 17, 1, ''),
(24, 'Beurres & Margarine', 'beurres & margarine', 1, 2, 320, 1, ''),
(25, 'Crème', 'crème', 1, 2, 24, 1, ''),
(26, 'Café, Thé & Chocolat', 'Café, Thé & Chocolat', 1, 3, 123, 1, ''),
(27, 'Confiture, Miel & Pate a Tartiné', 'Confiture, Miel & Pate a Tartiné', 1, 3, 53, 1, ''),
(28, 'Pates & Riz', 'pates & riz', 1, 3, 43, 1, ''),
(29, 'Semoules & Farines', 'Semoules & Farines', 1, 3, 38, 1, ''),
(31, 'Légumes & Fruits Sec', 'Légumes & Fruits Sec', 1, 3, 29, 1, ''),
(33, 'Conserves & Condiments', 'Conserves & Condiments', 1, 3, 24, 1, ''),
(34, 'Huiles, Vinaigres & Sauces', 'Huiles, Vinaigres & Sauces', 1, 3, 20, 1, ''),
(35, 'Épices, Sel & Sucre', 'Épices, Sel & Sucre', 1, 3, 14, 1, ''),
(36, 'patisserie', 'patisserie', 1, 3, 19, 1, ''),
(37, 'sans glutaine, sucre', 'sans glutaine, sucre', 1, 3, 16, 1, ''),
(38, 'Biscuits', 'Biscuits', 1, 4, 605, 1, 'bescuits.jpg'),
(39, 'Céréales & Biscottes', 'Céréales & Biscottes', 1, 4, 25, 1, ''),
(40, 'Chips', 'Chips', 1, 4, 28, 1, ''),
(41, 'Bonbons & Chocolats', 'Bonbons & Chocolats', 1, 4, 548, 1, 'chocolat.webp'),
(42, 'Viandes Congelées', 'Viandes Congelées', 1, 5, 51, 1, ''),
(43, 'Poisson Congelés', 'poisson congelés', 1, 5, 14, 1, ''),
(44, 'Légumes Congelés', 'Légumes Congelés', 1, 5, 13, 1, ''),
(45, 'Divers', 'divers', 1, 5, 15, 1, ''),
(46, 'Eaux & Eaux Pétillante', 'eaux & eaux pétillante', 1, 6, 72, 1, ''),
(47, 'Jus & Sirops', 'Jus & Sirops', 1, 6, 22, 1, ''),
(48, 'Soda', 'soda', 1, 6, 648, 1, 'soda.jpg'),
(49, 'Lessive', 'lessive', 1, 7, 74, 1, ''),
(50, 'Sol', 'sol', 1, 7, 20, 1, ''),
(51, 'Produits Nettoyants', 'Produits Nettoyants', 1, 7, 27, 1, 'produits nettoyants'),
(52, 'désodorisants & insecticide', 'désodorisants & insecticide', 1, 7, 18, 1, ''),
(53, 'Serviettes & Papiers', 'Serviettes & Papiers', 1, 7, 19, 1, ''),
(54, 'Divers Drogerie', 'divers drogerie', 1, 7, 19, 1, ''),
(55, 'Cheuveux', 'cheuveux', 1, 8, 69, 1, ''),
(56, 'Mains & Corps', 'mains & corps', 1, 8, 1001, 1, 'main&corp.jpg'),
(57, 'Hygiène Dentaire', 'Hygiène Dentaire', 1, 8, 11, 1, ''),
(58, 'Hygiene Féminine', 'hygiene féminine', 1, 8, 13, 1, ''),
(59, 'Hygiène Masculine', 'Hygiène Masculine', 1, 8, 8, 1, ''),
(60, 'Enfant', 'enfant', 1, 8, 9, 1, ''),
(61, 'Papier Toilette, Conton ', 'papier toilette, mouchoir', 1, 8, 8, 1, ''),
(62, 'Premiers Soins', 'Premiers Soins', 1, 8, 9, 1, ''),
(63, 'Lait Infantiles', 'lait infantiles', 1, 9, 27, 1, ''),
(64, 'Céréales Pour Bébé', 'Céréales pour bébé', 1, 9, 7, 1, ''),
(65, 'Toilette Bébé', 'Toilette Bébé', 1, 9, 7, 1, ''),
(66, 'Desserts, goûters et jus', 'Desserts, goûters et jus', 1, 9, 6, 1, ''),
(67, 'Repas Bébé', 'Repas bébé', 1, 9, 7, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `lay_out`
--

CREATE TABLE `lay_out` (
  `lay_id` int(11) NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `tag_title` varchar(255) NOT NULL,
  `tag_desc` text NOT NULL,
  `site_logo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `lay_out`
--

INSERT INTO `lay_out` (`lay_id`, `site_name`, `tag_title`, `tag_desc`, `site_logo`) VALUES
(2, 'Echrili', 'Echrili votre 1er superette online', 'Êtes-vous occupé, n\'avez pas le temps ou êtes fatigué d\'aller au magasin et de chercher vos fournitures? \r\nEchrili vous offre la solution: choisissez les produits que vous voulez et nous les livrerons à votre domicile à un prix choc\r\n', 'layout5e9462a3376e1.svg');

-- --------------------------------------------------------

--
-- Table structure for table `list_prods`
--

CREATE TABLE `list_prods` (
  `item_id` int(11) NOT NULL,
  `list_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `prod_quanti` int(11) NOT NULL,
  `add_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `list_prods`
--

INSERT INTO `list_prods` (`item_id`, `list_id`, `prod_id`, `prod_quanti`, `add_date`) VALUES
(2, 1, 30, 1, '2020-02-11'),
(3, 1, 146, 1, '2020-02-11'),
(5, 1, 28, 1, '2020-02-11'),
(6, 1, 85, 1, '2020-02-11'),
(8, 1, 290, 1, '2020-02-11'),
(9, 1, 307, 1, '2020-02-11'),
(10, 1, 24, 1, '2020-02-15'),
(11, 1, 83, 1, '2020-02-15'),
(12, 1, 259, 1, '2020-02-15'),
(13, 2, 25, 1, '2020-03-28'),
(14, 2, 228, 1, '2020-03-28'),
(15, 3, 209, 1, '2020-04-17'),
(16, 4, 29, 1, '2020-04-28'),
(17, 5, 307, 1, '2020-04-28'),
(18, 6, 124, 1, '2020-05-07'),
(19, 6, 124, 1, '2020-05-07'),
(20, 7, 96, 1, '2020-05-08'),
(21, 7, 96, 1, '2020-05-08'),
(22, 7, 96, 1, '2020-05-08'),
(23, 7, 96, 1, '2020-05-08'),
(24, 7, 96, 1, '2020-05-08'),
(25, 7, 96, 1, '2020-05-08'),
(26, 7, 96, 1, '2020-05-08'),
(27, 7, 96, 1, '2020-05-08'),
(28, 7, 96, 1, '2020-05-08'),
(29, 7, 96, 1, '2020-05-08'),
(30, 7, 96, 1, '2020-05-08'),
(31, 7, 96, 1, '2020-05-08'),
(32, 7, 96, 1, '2020-05-08'),
(33, 8, 237, 1, '2020-05-12'),
(34, 9, 262, 1, '2020-05-16'),
(35, 10, 217, 0, '2020-07-31'),
(38, 11, 217, 0, '2020-08-26'),
(39, 12, 150, 0, '2020-09-02'),
(40, 13, 29, 0, '2020-11-30'),
(41, 14, 98, 0, '2020-12-21'),
(42, 15, 325, 0, '2020-12-30'),
(43, 1, 13, 0, '2021-07-31');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `recieve_date` datetime NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `follow` int(11) NOT NULL DEFAULT 0,
  `seen` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `subject`, `content`, `type`, `status`, `recieve_date`, `email`, `name`, `follow`, `seen`) VALUES
(1, 'Tres Bon Application', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit.', 'review', 'aproved', '2019-12-19 02:26:04', 'rahimsta@gmail.com', 'Rahim', 1, 1),
(2, 'Bravo MrcketCity !!', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur.', 'review', 'aproved', '2019-12-02 03:27:07', 'nassimiri@gmail.com', 'Nassim', 1, 1),
(3, 'Bon Courage', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'review', 'aproved', '2019-12-14 15:18:09', 'khalilou@gmail.com', 'Khalil', 0, 1),
(4, 'Peut Fair Mieux', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'review', 'new', '2019-12-08 09:23:23', 'walidador@hotmail.fr', 'Walid', 0, 1),
(5, 'Good Experience', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'review', 'aproved', '2019-12-11 04:10:21', 'nassimanono@gmail.com', 'Houssam', 1, 1),
(6, 'Facile Et Prisantable', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'message', 'aproved', '2019-10-22 09:41:17', 'lilyana@gmail.com', 'Lilya', 1, 1),
(7, 'Nice Job', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'review', 'aproved', '2019-11-12 20:30:12', 'didafol@hotmail.com', 'Dalia', 0, 1),
(8, 'Bravo MrcketCity', 'Lorem ipsum dolor sit amet, consecte tur adipisicing elit. Asper natur labore earum iste enim odio. Officiis ex atque voluptates nece ssit atibus itaque inve ntore quod num quam, quis dolorem repel lendus minima enim.', 'review', 'new', '2019-11-18 12:27:43', 'nazimoaz@hotmail.com', 'Nazim', 1, 1),
(9, 'Nice Website', 'this is a nice website the first in algeria like i know nice job keep going guys', 'review', 'aproved', '2020-02-16 15:52:20', 'kadernjb@gmail.com', 'Najib Kadri', 1, 1),
(10, 'just a joke', 'Hi massi this is me massi from algeria i hope you do remember me and the stories we lived together \r\ni wish i you a happy holy day and happy life \r\nform dear massi', 'sent', 'aproved', '2020-04-03 19:24:05', 'nassim3aziz@gmail.com', 'admin', 0, 1),
(11, 'Filicitacion :)', 'i would like to say congragulation guys your doing well this is a big step to the better \r\ni hope you successed ', 'review', 'new', '2020-04-10 15:31:44', 'Nabias@gmail.com', 'Nabil Asli', 0, 1),
(12, 'Bravo !!', 'this is an ordenary test to see if evrything worcking fine', 'review', 'new', '2020-04-28 21:16:48', 'chaisah@gmail.com', 'Chahin Sahi', 0, 1),
(13, 'Filicitacion :)', 'hi massi its massi hhhhh', 'review', 'new', '2020-11-20 11:03:41', 'torino.chahine@yahoo.com', 'rahim khaled', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_type` varchar(70) NOT NULL,
  `payment_type` varchar(70) NOT NULL,
  `order_date` datetime NOT NULL,
  `delivred_date` datetime NOT NULL,
  `order_code` varchar(255) NOT NULL,
  `client_id` int(11) NOT NULL,
  `status` varchar(70) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `delivry_guy` int(11) NOT NULL,
  `order_wieght` int(11) NOT NULL,
  `total_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_type`, `payment_type`, `order_date`, `delivred_date`, `order_code`, `client_id`, `status`, `admin_id`, `delivry_guy`, `order_wieght`, `total_price`) VALUES
(1, 'Express', 'A La Livraison', '2020-03-15 12:40:20', '0000-00-00 00:00:00', '1133052', 4, 'Nouveau', 0, 0, 0, 1440),
(4, 'Standard', 'A La Livraison', '2020-04-04 17:58:22', '2020-04-09 11:02:25', '2121831', 3, 'Envoyé', 2, 5, 0, 1580),
(5, 'Standard', 'A La Livraison', '2020-04-08 15:34:14', '2020-04-13 18:37:00', '2579459', 3, 'livré', 1, 5, 0, 1370),
(7, 'Standard', 'A La Livraison', '2020-04-14 12:05:02', '0000-00-00 00:00:00', '2565489', 5, 'En Attente', 1, 0, 0, 1715),
(8, 'Express', 'A La Livraison', '2020-04-15 15:02:26', '0000-00-00 00:00:00', '1258684', 6, 'En Attente', 1, 0, 0, 1470),
(9, 'Standard', 'A La Livraison', '2020-04-15 15:04:10', '0000-00-00 00:00:00', '2606104', 2, 'Nouveau', 0, 0, 0, 1560),
(10, 'Standard', 'A La Livraison', '2020-04-21 11:08:29', '2020-04-21 11:39:13', '2224718', 1, 'livré', 1, 5, 0, 1620),
(11, 'Express', 'A La Livraison', '2020-04-21 11:43:10', '2020-04-21 11:45:15', '1681298', 1, 'livré', 1, 5, 0, 1530),
(12, 'Standard', 'A La Livraison', '2020-04-21 11:46:42', '2020-04-21 11:48:06', '2190078', 1, 'livré', 1, 5, 0, 1500),
(15, 'Standard', 'A La Livraison', '2020-04-30 16:13:07', '0000-00-00 00:00:00', '02729625', 1, 'Nouveau', 0, 0, 0, 1570),
(16, 'Standard', 'A La Livraison', '2020-05-09 14:22:37', '0000-00-00 00:00:00', '2580696', 9, 'En Attente', 1, 0, 0, 1450),
(17, 'Express', 'A La Livraison', '2020-05-13 04:25:26', '0000-00-00 00:00:00', '1674670', 1, 'Nouveau', 0, 0, 0, 1495),
(18, 'Standard', 'A La Livraison', '2020-09-02 15:34:38', '0000-00-00 00:00:00', '2227213', 11, 'Nouveau', 0, 0, 0, 1770);

-- --------------------------------------------------------

--
-- Table structure for table `order_detaile`
--

CREATE TABLE `order_detaile` (
  `detaile_id` int(11) NOT NULL,
  `prod_quant` int(11) NOT NULL DEFAULT 1,
  `price` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `order_detaile`
--

INSERT INTO `order_detaile` (`detaile_id`, `prod_quant`, `price`, `order_id`, `prod_id`) VALUES
(1, 7, 840, 1, 83),
(2, 4, 300, 1, 310),
(16, 1, 210, 4, 217),
(17, 1, 220, 4, 302),
(18, 3, 570, 4, 157),
(19, 2, 380, 4, 147),
(20, 2, 160, 5, 155),
(21, 2, 820, 5, 32),
(22, 1, 190, 5, 145),
(30, 2, 170, 7, 285),
(31, 2, 380, 7, 157),
(32, 1, 380, 7, 256),
(33, 1, 420, 7, 119),
(34, 1, 165, 7, 236),
(35, 2, 200, 8, 292),
(36, 1, 350, 8, 138),
(37, 2, 380, 8, 147),
(38, 1, 130, 8, 228),
(39, 1, 110, 8, 264),
(40, 2, 520, 9, 110),
(41, 2, 840, 9, 115),
(42, 1, 310, 10, 85),
(43, 1, 190, 10, 146),
(44, 3, 360, 10, 26),
(45, 2, 560, 10, 131),
(46, 1, 220, 11, 302),
(47, 1, 140, 11, 325),
(48, 1, 150, 11, 171),
(49, 2, 720, 11, 31),
(50, 2, 620, 12, 85),
(51, 1, 280, 12, 131),
(52, 2, 400, 12, 96),
(62, 1, 220, 15, 302),
(63, 2, 280, 15, 325),
(64, 1, 150, 15, 171),
(65, 2, 720, 15, 31),
(66, 1, 140, 16, 98),
(67, 1, 280, 16, 131),
(68, 1, 70, 16, 150),
(69, 1, 430, 16, 128),
(70, 1, 85, 16, 224),
(71, 1, 245, 16, 177),
(72, 2, 130, 17, 30),
(73, 1, 295, 17, 108),
(74, 2, 150, 17, 289),
(75, 2, 620, 17, 85),
(76, 2, 140, 18, 150),
(77, 2, 280, 18, 325),
(78, 5, 1150, 18, 203);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `partner_id` int(11) NOT NULL,
  `partner_name` varchar(255) NOT NULL,
  `partner_desc` text NOT NULL,
  `partner_brand` varchar(255) NOT NULL,
  `partner_logo` varchar(255) NOT NULL,
  `partner_level` int(11) NOT NULL DEFAULT 3,
  `add_date` date NOT NULL,
  `duration` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`partner_id`, `partner_name`, `partner_desc`, `partner_brand`, `partner_logo`, `partner_level`, `add_date`, `duration`) VALUES
(1, 'Clear', 'clear shampooing', 'clear', 'partners5eaccedd97d71.png', 1, '2020-03-29', '2020-12-24'),
(2, 'Force Express', 'nature food is a naturel food that made with natural stuff', 'force express', 'partners5e820f4d5c79c.jpg', 2, '2020-03-29', '2021-01-23'),
(3, 'Elephanto', 'elephanto is an african food company is one of the best african companys in food industry', 'elephanto', 'partner-3.png', 2, '2020-03-29', '2021-11-19'),
(4, 'Milka', 'the chocolate company ', 'milka', 'partners5e820e12b3b02.png', 2, '2020-03-29', '2021-11-19'),
(5, 'Pringles', 'pringles chips so delices', 'pringles', 'partners5e8229e8c0aa7.png', 2, '2020-03-29', '2021-01-23'),
(6, 'Coca Cola', 'Coca Cola Enjoy the life', 'cocacola', 'partners5eacc545088de.png', 2, '2020-03-29', '2021-01-23'),
(7, 'dove', 'When it comes to care, we want to give you products you can trust for your skin and hair. But Dove care goes beyond our products. Learn about Dove’s vision', 'dove', 'partners5eacbfccc647d.png', 1, '2020-05-02', '2021-12-23'),
(8, 'Pepsi', 'Pepsi is a carbonated soft drink manufactured by PepsiCo. Originally created and developed in 1893 by Caleb Bradham and introduced as Brad&#39;s Drink', 'pepsi', 'partners5eacc0d3b6e93.png', 1, '2020-05-02', '2021-12-23'),
(9, 'Signal', 'Signal Dentifrice', 'signal', 'partners5eacc2e6c5cd9.png', 1, '2020-05-02', '2021-12-23'),
(10, 'Mars', 'mars chocolat', 'mars', 'partners5eacc5e97dc2e.jpeg', 1, '2020-05-02', '2021-02-26'),
(11, 'Lux', 'lux savon', 'lux', 'partners5eacc381075bc.png', 2, '2020-05-02', '2021-02-26'),
(12, 'nestlé', 'lite et chocolat nestlé', 'nestle', 'partners5eacc46f19dce.png', 1, '2020-05-02', '2021-12-23'),
(13, 'doritos', 'doritos', 'doritos', 'partners5eacd1129cbaa.jpg', 1, '2020-05-02', '2020-11-20');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `prod_id` int(11) NOT NULL,
  `prod_name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `prod_desc` varchar(255) CHARACTER SET utf8 NOT NULL,
  `weight` int(11) NOT NULL,
  `prod_quanti` int(11) NOT NULL,
  `alert` int(11) NOT NULL DEFAULT 0,
  `prod_sell` int(11) NOT NULL,
  `prod_buy` int(11) NOT NULL,
  `remise` int(11) NOT NULL,
  `old_price` int(11) NOT NULL DEFAULT 0,
  `prod_cat` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `prod_cod` varchar(255) NOT NULL,
  `prod_img` varchar(255) CHARACTER SET utf8 NOT NULL,
  `add_date` date NOT NULL,
  `prod_ord` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=ucs2;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`prod_id`, `prod_name`, `prod_desc`, `weight`, `prod_quanti`, `alert`, `prod_sell`, `prod_buy`, `remise`, `old_price`, `prod_cat`, `admin_id`, `prod_cod`, `prod_img`, `add_date`, `prod_ord`) VALUES
(4, 'margarine', 'végétal 250g fleurial', 250, 50, 0, 70, 55, 0, 0, 24, 1, '6130234000676', 'product5df7c6bb1ec27.jpg', '0000-00-00', 2),
(7, 'margarine', 'végétal 250g la Belle', 250, 48, 0, 85, 68, 0, 0, 24, 1, '6132004000015', 'product5df7ce532c334.jpg', '0000-00-00', 2),
(8, 'margarine', 'végétal 250g Sol', 250, 70, 0, 75, 63, 0, 0, 24, 1, '6130788000016', 'product5df7d3f7bf9f2.jpg', '0000-00-00', 102),
(9, 'Biscuit', 'Croc Matin  Bimo', 200, 24, 0, 70, 54, 0, 0, 38, 1, '6130015061933', 'product5e0387581b0df.jpg', '0000-00-00', 2),
(10, 'Biscuit ', 'Tutku 100G  Eti', 100, 96, 0, 90, 61, 0, 0, 38, 1, '8690526023427', 'product5e038890a109a.jpg', '0000-00-00', 93),
(12, 'Shampooing ', 'Anti Dandruff 400Ml  Dove', 500, 4, 0, 495, 461, 0, 0, 55, 1, '6130601004627', 'product5e038e018192b.jpg', '0000-00-00', 0),
(13, 'Margarine', 'Végétale 500G  Fleurial', 500, 16, 0, 120, 113, 8, 130, 24, 1, '6130234000607', 'product5e04781783a6b.jpg', '0000-00-00', 1),
(14, 'Margarine ', 'Végétale 500G  La Belle', 500, 24, 0, 130, 113, 0, 0, 24, 1, '6132004000022', 'product5e04809dab869.jpg', '0000-00-00', 0),
(15, 'Margarine ', 'Végétale 500G  Many', 500, 24, 0, 130, 113, 0, 0, 24, 1, '6133566000079', 'product5e04811f516b7.jpg', '0000-00-00', 0),
(16, 'Margarine', 'Végétale 500G  Sol', 500, 24, 0, 130, 113, 0, 0, 24, 1, '6130788000023', 'product5e04817ccba21.jpg', '0000-00-00', 0),
(17, 'Smen ', '1,8Kg  Elmordjane', 1800, 4, 0, 450, 410, 0, 0, 24, 1, '6132500710722', 'product5e0482c6224c3.jpg', '0000-00-00', 0),
(18, 'Smen ', '1,8Kg  Madina', 1800, 4, 0, 440, 398, 0, 0, 24, 1, '6130234000614', 'product5e0483166f460.jpg', '0000-00-00', 0),
(19, 'Smen ', 'Smen 3Kg  Elmordjane', 3000, 2, 0, 710, 655, 0, 0, 24, 1, '6132500710159', 'product5e0483899edde.jpg', '0000-00-00', 0),
(20, ' Smen ', '500G   Elmordjane', 500, 12, 0, 155, 130, 0, 0, 24, 1, '6132500710395', 'product5e0483fe64972.jpg', '0000-00-00', 0),
(21, 'Smen ', '500G  Madina', 500, 16, 0, 145, 123, 0, 0, 24, 1, '6130234001666', 'product5e0484c36e749.jpg', '0000-00-00', 0),
(22, 'Smen ', '900G  Elmordjane', 900, 8, 0, 240, 210, 0, 0, 24, 1, '6132500710432', 'product5e04855b07ef3.jpg', '0000-00-00', 0),
(23, 'Smen', '900G  Madina', 900, 8, 0, 230, 203, 0, 0, 24, 1, '6130234002168', 'product5e0485ca6c5ed.jpg', '0000-00-00', 0),
(24, 'Biscuit ', 'Tango Au Chocolat  Bimo', 100, 30, 0, 60, 62, 15, 75, 38, 0, '6130015060837', 'product5e0486f52f041.jpg', '0000-00-00', 4),
(25, 'Biscuit', 'Petit  Bimo Au Lait ', 100, 40, 0, 65, 49, 0, 0, 38, 0, '6130015061131', 'product5e04873a0e339.jpg', '0000-00-00', 0),
(26, 'Biscuit', 'Duo Chocolat 1450G  Gullon', 140, 19, 0, 120, 120, 10, 140, 38, 0, '8410376008326', 'product5e04884fb852b.jpg', '0000-00-00', 11),
(27, 'Biscuit ', 'Duo Chocolat Double Tenptation   Gullon', 165, 24, 0, 180, 155, 0, 0, 38, 0, '84103760482000', 'product5e0488fe01259.jpg', '0000-00-00', 0),
(28, 'Biscuit', 'Famelio Au Chocolat  Bifa', 100, 12, 0, 120, 99, 0, 0, 38, 0, '6132500152973', 'product5e04896322a59.jpg', '0000-00-00', 0),
(29, 'Biscuit', 'Goldy Maxi Chocolat  Bimo', 100, 12, 0, 55, 49, 9, 65, 38, 0, '6130015063067', 'product5e0489bc0cdb8.jpg', '0000-00-00', 4),
(30, 'Biscuit ', 'Macao  Bimo', 100, 28, 0, 65, 49, 0, 0, 38, 0, '6130015061834', 'product5e048a2282d37.jpg', '0000-00-00', 7),
(31, 'Biscuit ', 'Méga Duo Chocolat 500G  Gullon', 500, 15, 0, 360, 330, 0, 0, 38, 0, '8410376017113', 'product5e048a9e8bb9e.jpg', '2020-01-12', 5),
(32, 'Biscuit ', 'Méga Duo Double Chocolat 500G  Gullon', 500, 18, 0, 410, 375, 0, 0, 38, 0, '8410376044409', 'product5e048af8b41ee.jpg', '0000-00-00', 2),
(33, 'Biscuit ', 'Méga Duo Vanille 500G  Gullon', 500, 20, 0, 360, 330, 0, 0, 38, 0, '8410376036862', 'product5e048b75419c7.jpg', '0000-00-00', 1),
(34, 'Biscuit ', 'Morning Coffee  Gullon', 200, 24, 0, 190, 165, 0, 0, 38, 0, 'Biscuit Morning Coffee  Gullon', 'product5e048bc3b792b.jpg', '0000-00-00', 0),
(35, 'Biscuit ', 'Pesos Au Chocolat  Bimo', 100, 30, 0, 70, 57, 0, 0, 38, 0, '6130015061032', 'product5e048c2033303.jpg', '0000-00-00', 0),
(36, 'Biscuit ', 'Sans Sucre Ajoutés Diet Fibre 250G   Gullon', 250, 12, 0, 420, 385, 0, 0, 38, 0, '8410376005776', 'product5e048cee021d3.jpg', '0000-00-00', 0),
(37, 'Biscuit ', 'Sans Sucre Diet Fibre Nature 170G   Gullon', 170, 16, 0, 270, 245, 0, 0, 38, 0, '8410376009392', 'product5e048d380b3be.jpg', '0000-00-00', 0),
(38, 'Biscuit ', 'Sans Sucre Diet Nature Maria 400G  Gullon', 400, 10, 0, 455, 425, 0, 0, 38, 0, '8410376010701', 'product5e048d89d268a.jpg', '0000-00-00', 0),
(39, 'Biscuit ', 'Tutku 180G Sachet   Eti', 180, 17, 0, 145, 120, 0, 0, 38, 0, '8690526033426', 'product5e048e0463207.jpg', '0000-00-00', 1),
(40, 'Biscuit', 'Tutku 40G   Eti', 40, 144, 0, 30, 23, 0, 0, 38, 0, '8690526083421', 'product5e048ee0940ac.jpg', '0000-00-00', 0),
(41, 'Biscuit ', 'Zanimaux  Bimo', 75, 10, 0, 55, 38, 0, 0, 38, 0, '6130015063012', 'product5e04904f3606d.jpg', '0000-00-00', 0),
(42, 'Biscuits ', 'Avantage Fourres au Chocolat  Bifa', 100, 18, 0, 90, 65, 0, 0, 38, 0, '6132501540533', 'product5e0490b8c73e1.jpg', '0000-00-00', 0),
(43, 'Cookies ', 'Chocochips   Gullon', 250, 20, 0, 280, 245, 0, 0, 38, 0, '8410376006735', 'product5e04913553ca5.jpg', '0000-00-00', 0),
(44, 'Gaufrettes ', 'Au Chocolat  Amine', 150, 20, 0, 130, 104, 0, 0, 38, 0, '6132500893487', 'product5e049320befc4.jpg', '0000-00-00', 0),
(45, 'Gaufrettes ', 'Chocolat Mini  Best  Bimo ', 190, 12, 0, 85, 63, 0, 0, 38, 0, '6130505000138', 'product5e04936f76ae6.jpg', '0000-00-00', 0),
(46, 'Gaufrettes ', 'Chocolat Noir 67%  Amine', 120, 30, 0, 95, 77, 0, 0, 38, 0, '6132500893432', 'product5e0493e665039.jpg', '0000-00-00', 0),
(47, 'Gaufrettes ', 'Croustille Chocolat  Lu', 180, 24, 0, 85, 64, 0, 0, 38, 0, '6132011100395', 'product5e0494eb13e8a.jpg', '0000-00-00', 0),
(48, 'Gaufrettes ', 'Croustille Noisette  Lu', 120, 24, 0, 85, 64, 0, 0, 38, 0, '6132011100814', 'product5e04974abe81c.jpg', '0000-00-00', 0),
(49, 'Gaufrettes ', 'Double Mix  Bimo ', 120, 30, 0, 80, 62, 0, 0, 38, 0, '6130014300422', 'product5e04983d2f30f.jpg', '0000-00-00', 0),
(50, 'Gaufrettes ', 'Mini Double Mix Vanille & Chocolat  Bimo', 120, 12, 0, 80, 63, 0, 0, 38, 0, '6130505000213', 'product5e0498918271e.jpg', '0000-00-00', 0),
(51, 'Gaufrettes ', 'Vanile Diet Nature  Gullon', 300, 12, 0, 390, 350, 0, 0, 38, 0, '8410376017694', 'product5e0499877bdb5.jpg', '0000-00-00', 0),
(52, 'Sablés ', 'Belle Maman  Belle Maman', 150, 20, 0, 100, 78, 0, 0, 38, 0, '6135137000013', 'product5e0499dd5348e.jpg', '0000-00-00', 0),
(53, 'Tartelettes', ' Abricot  Bellus', 150, 12, 0, 95, 80, 0, 0, 38, 0, '6133817000018', 'product5e049a8b91e90.jpg', '0000-00-00', 0),
(54, 'Tartelettes ', 'Chocolat  Bellus', 150, 24, 0, 95, 80, 0, 0, 38, 0, '6133817000018', 'product5e049adf4bb5b.jpg', '0000-00-00', 0),
(55, 'Tartelettes ', 'Fraise  Bellus', 150, 12, 0, 95, 80, 0, 0, 38, 0, '6133817000018', 'product5e049b4639b1e.jpg', '0000-00-00', 0),
(56, 'Biscuit ', 'Au Chocolat 250G  Prince', 250, 20, 0, 70, 58, 0, 0, 38, 0, '6132011100654', 'product5e049b8f9353a.jpg', '0000-00-00', 0),
(57, 'Biscuit ', 'au chocolat Hoppo Ozmo ', 60, 12, 0, 100, 85, 0, 0, 38, 0, '8699141157104', 'product5e049c0320d18.jpg', '0000-00-00', 0),
(58, 'Biscuit ', 'Star Céréal Et Lait 240G  Lu', 200, 20, 0, 85, 64, 0, 0, 38, 0, '6132011100531', 'product5e049c6abe36b.jpg', '0000-00-00', 0),
(59, 'Madelaine ', 'Abricots  Delasheras', 200, 16, 0, 120, 100, 0, 0, 38, 0, '6133337002462', 'product5e049d315a6e1.jpg', '0000-00-00', 0),
(60, 'Madelaine', 'Chocolat Au Lait  Delasheras', 200, 16, 0, 120, 100, 0, 0, 38, 0, '6133337002455', 'product5e049d8a8c035.jpg', '0000-00-00', 0),
(61, 'Madelaine ', 'Chocolat Noir  Delasheras', 200, 16, 0, 120, 100, 0, 0, 38, 0, '6133337002486', 'product5e049de6b5863.jpg', '0000-00-00', 0),
(62, 'Madelaine ', 'Fraise  Delasheras', 200, 16, 0, 120, 100, 0, 0, 38, 0, '6133337002479', 'product5e049e43171b0.jpg', '0000-00-00', 0),
(63, 'Chocolat', 'Ambasadeur Blanc', 100, 27, 0, 90, 73, 0, 0, 41, 0, '6130014080119', 'product5e049f128cf88.jpg', '0000-00-00', 0),
(64, 'Chocolat', 'Ambasadeur Noir  ', 100, 27, 0, 90, 73, 0, 0, 41, 0, '6130014080119', 'product5e049f7d4f05d.jpg', '0000-00-00', 0),
(65, 'Chocolat ', 'Au Lait  Chaba', 120, 25, 0, 90, 72, 0, 0, 41, 0, '6132006700012', 'product5e049ff7684e9.jpg', '0000-00-00', 0),
(66, 'Chocolat ', 'Au Lait  Primia ', 100, 30, 0, 50, 38, 0, 0, 41, 0, '6130304000131', 'product5e04a04e39fd4.jpg', '0000-00-00', 0),
(67, 'Chocolat ', 'Au Lait Et Amandes  Chaba', 100, 22, 0, 110, 92, 0, 0, 41, 0, '6132006700036', 'product5e04a0cdd4bce.jpg', '0000-00-00', 0),
(68, 'Chocolat ', 'Au Lait Et Noisette  Chaba  ', 100, 22, 0, 110, 92, 0, 0, 41, 0, '6132006700029', 'product5e04a17491176.jpg', '0000-00-00', 0),
(69, 'Chocolat ', 'Carmel  Maxon', 100, 36, 0, 60, 46, 0, 0, 41, 0, '6133414000824', 'product5e04a24f43ca3.jpg', '0000-00-00', 0),
(70, 'Chocolat ', 'Excellence Au Lait Et Riz Soufflé  Bimo', 90, 25, 0, 45, 31, 0, 0, 41, 0, '6130014081604', 'product5e04a326c5caf.jpg', '0000-00-00', 0),
(71, 'Chocolat ', 'Excellence Extra Fin  Bimo', 60, 50, 0, 45, 36, 0, 0, 41, 0, 'Chocolat Excellence Extra Fin  Bimo', 'product5e04a3906619b.jpg', '0000-00-00', 0),
(72, 'Chocolat ', 'Fraise  Maxon ', 100, 36, 0, 60, 46, 0, 0, 41, 0, '6133414000800', 'product5e04a3dc54355.jpg', '0000-00-00', 0),
(73, 'Chocolat ', 'Lait  Maxon', 100, 36, 0, 60, 46, 0, 0, 41, 0, '6133414000848', 'product5e04a41c89cdb.jpg', '0000-00-00', 0),
(74, 'Chocolat ', 'Noir Sans Gluten Dolca  Nestlé', 100, 34, 0, 100, 87, 0, 0, 41, 0, '7613036723671', 'product5e04a4ff33365.jpg', '0000-00-00', 0),
(75, 'Chewing-gum ', 'Gout Fruit Fruit  Freedent', 15, 6, 0, 75, 61, 0, 0, 41, 0, '4009900532792', 'product5e176bd0cb201.jpg', '0000-00-00', 0),
(76, 'Chewing-gum ', 'Gout Myrtille Blueberry  Freedent', 15, 6, 0, 75, 61, 0, 0, 41, 0, '4009900532617', 'product5e176c2a66064.jpg', '0000-00-00', 0),
(77, 'Chewing-gum ', 'Juice Blast Watermelon  Mentos', 50, 6, 0, 410, 380, 0, 0, 41, 0, '80756842', 'product5e176cbe10e92.jpg', '0000-00-00', 0),
(78, 'Chewing-gum', 'Freedent Menthe Douce Sweet Mint', 15, 6, 0, 75, 61, 0, 0, 41, 0, '4009900404600', 'product5e176d2a97275.jpg', '0000-00-00', 0),
(79, 'Chewing-gum', 'Freedent Menthe Forte', 15, 6, 0, 75, 61, 0, 0, 41, 0, '4009900443357', 'product5e176d921ea30.jpg', '0000-00-00', 0),
(80, 'Chewing-gum', 'Freedent Menthe Verte Mint', 15, 6, 0, 75, 61, 0, 0, 41, 0, '4009900443333', 'product5e176dde85d63.jpg', '2020-01-04', 0),
(81, 'Chewing-gum', 'Mentos Pure Fresh Mint', 15, 5, 0, 410, 380, 0, 0, 41, 0, '80756590', 'product5e176ec2a83f0.jpg', '0000-00-00', 0),
(82, 'Chewing-gum', 'Mentos Pure Fresh WinterGreen', 15, 6, 0, 410, 380, 0, 0, 41, 0, '80756606', 'product5e176f36d786b.jpg', '0000-00-00', 0),
(83, 'Chocolat', 'Nova En Poudre 300G', 300, 13, 0, 120, 105, 0, 0, 26, 0, '6130206200059', 'product5e177019ac7ba.jpg', '0000-00-00', 39),
(84, 'Café', 'Nizière Café Ceara 10 Cap', 200, 12, 0, 330, 300, 0, 0, 26, 0, '6130443000627', 'product5e17717e1ce3c.jpg', '0000-00-00', 0),
(85, 'Café', 'Nizière Café Kampla 10 Cap', 200, 6, 0, 310, 300, 10, 330, 26, 0, '6130443000580', 'product5e17737cb4486.jpg', '0000-00-00', 9),
(86, 'Café', 'Nizière Capsules Café Kigoma 10 Cap   ', 200, 12, 0, 330, 300, 0, 0, 26, 0, '6130443000573', 'product5e17768cad1a7.jpg', '0000-00-00', 0),
(87, 'Café', 'Nizière Capsules Café Tolima 10 Cap  ', 200, 12, 0, 330, 300, 0, 0, 26, 0, '6130443000597', 'product5e17776b87ea2.jpg', '0000-00-00', 0),
(88, 'Chocolat', 'Nesquik Chocolat En Poudre 250G', 250, 5, 0, 245, 220, 0, 0, 26, 0, '6130137000230', 'product5e1777f6b37cd.jpg', '0000-00-00', 0),
(89, 'Chocolat', 'Nesquik Chocolat En Poudre 350G', 350, 4, 0, 345, 320, 0, 0, 26, 0, '6130137000605', 'product5e1778616440e.jpg', '0000-00-00', 1),
(90, 'Chocolat', 'Nesquik Chocolat En Poudre Stick', 130, 5, 0, 200, 180, 0, 0, 26, 0, '6130137000513', 'product5e1778d9ce104.jpg', '0000-00-00', 1),
(91, 'Thé', 'Dar Arabica Thé Au Citron 10 Capsules ', 100, 12, 0, 335, 310, 0, 0, 26, 0, '6132261300101', 'product5e177974d406d.jpg', '0000-00-00', 2),
(92, 'Thé', 'Elephanto Thé Infusion  Caramel  ', 100, 5, 0, 200, 175, 0, 0, 26, 0, '6132009657726', 'product5e1779d6464ee.jpg', '0000-00-00', 0),
(93, 'Thé', 'Elephanto Thé Infusion Citron', 100, 5, 0, 200, 175, 0, 0, 26, 0, '6132009654817', 'product5e177a46b639b.jpg', '0000-00-00', 0),
(94, 'Thé', 'Elephanto Thé Infusion Citron Et Miel  ', 100, 5, 0, 200, 175, 0, 0, 26, 0, '4796020345066', 'product5e177accdfdf9.jpg', '0000-00-00', 0),
(95, 'Thé', 'Elphanto Thé Infusion Cocktail De Fruits ', 100, 7, 0, 200, 175, 0, 0, 26, 0, '4796020345127', 'product5e177b2f40b7d.jpg', '0000-00-00', 0),
(96, 'Thé', 'Elephanto Thé Infusion Fruits Des Bois ', 100, 3, 0, 200, 175, 0, 0, 26, 0, '6132009657528', 'product5e177b83ef8a6.jpg', '2020-01-13', 2),
(97, 'Thé', 'Kabir Thé Infusion Gingembre Au Miel  ', 100, 10, 0, 120, 100, 0, 0, 26, 0, '6132508340051', 'product5e177be82efb3.jpg', '0000-00-00', 0),
(98, 'Thé', 'Elephanto Thé Infusion Menthe  ', 100, 4, 0, 140, 135, 5, 150, 26, 0, '6132009657672', 'product5e177c590a42d.jpg', '0000-00-00', 2),
(99, 'Thé ', 'Kabir Thé Infusion Menthe ', 100, 10, 0, 120, 100, 0, 0, 26, 0, '6132508340167', 'product5e177ca30bcaf.jpg', '0000-00-00', 0),
(100, 'Thé', 'Elephanto The Infusion The Menthe', 100, 5, 0, 195, 175, 0, 0, 26, 0, '6132009657320', 'product5e177d0c32eed.jpg', '0000-00-00', 0),
(101, 'Thé', 'Kabir Thé Infusion Thym Naturel  ', 100, 10, 0, 120, 100, 0, 0, 26, 0, '6132508340044', 'product5e177d5a7f502.jpg', '0000-00-00', 1),
(102, 'Tisane', 'Elephanto Tisane Infusion Camomille  ', 100, 5, 0, 230, 210, 0, 0, 26, 0, '6132009656736', 'product5e177db245d66.jpg', '0000-00-00', 0),
(103, 'Tisane', 'Elephanto Tisane Infusion Graines De Fenouil  ', 100, 5, 0, 150, 135, 0, 0, 26, 0, '6132009657177', 'product5e177e392483d.jpg', '0000-00-00', 0),
(104, 'Tisane', 'Elephanto Tisane Infusion Menthe-Pouliot', 100, 5, 0, 150, 135, 0, 0, 26, 0, '6132200965651', 'product5e177e8354a76.jpg', '0000-00-00', 0),
(105, 'Tisane', 'Elephanto Tisane Infusion Origan', 100, 5, 0, 150, 135, 0, 0, 26, 0, '6132009657054', 'product5e177ee3ece50.jpg', '2020-01-16', 0),
(106, 'Tisane', 'Elephanto Tisane Infusion Vervaine', 100, 5, 0, 150, 135, 0, 0, 26, 0, '6132009657122', 'product5e177f2a561b8.jpg', '0000-00-00', 0),
(107, 'Chapelure', 'Cœur De Cereale 300G Chapelure', 300, 16, 0, 70, 55, 0, 0, 39, 0, '6132108100048', 'product5e177fc50de6c.jpg', '0000-00-00', 0),
(108, 'Shampooing', 'Dove Anti Dandruff 250Ml  ', 250, 3, 0, 295, 272, 0, 0, 55, 0, '6130601004580', 'product5e1787bb1fc10.jpg', '0000-00-00', 1),
(109, 'Shampooing', 'Dove Shampooing Anti Dandruff 400Ml', 400, 4, 0, 495, 461, 0, 0, 55, 0, '6130601004627', 'product5e1789670b83c.jpg', '0000-00-00', 0),
(110, 'Shampooing', 'Clear Shampooing Anti Hair Fall 180Ml ', 180, 2, 0, 260, 240, 0, 0, 55, 0, '6130601004283', 'product5e178a027ea2e.jpg', '0000-00-00', 3),
(111, 'Shampooing', 'Clear Shampooing Anti Hair Fall 360Ml', 360, 4, 0, 340, 399, 0, 0, 55, 0, '6130601004368', 'product5e178a565f155.jpg', '0000-00-00', 0),
(112, 'Shampooing', 'Dove Daily Care 250Ml', 250, 4, 0, 300, 272, 0, 0, 55, 0, '6130601004566', 'product5e178ab863800.jpg', '0000-00-00', 0),
(113, 'Shampooing', 'Dove Shampooing Daily Care 400Ml', 400, 4, 0, 480, 461, 1, 485, 55, 0, '6130601004603', 'product5e178b156675e.jpg', '0000-00-00', 1),
(114, 'Shampooing ', 'Clear Shampooing Ice Cool Menthol 180Ml', 180, 4, 0, 260, 240, 0, 0, 55, 0, '6130601004252', 'product5e178b9b2ef09.jpg', '0000-00-00', 1),
(115, 'Shampooing', 'Clear Shampooing Ice Cool Menthol 360Ml', 360, 2, 0, 420, 399, 0, 0, 55, 0, '6130601004337', 'product5e178be9c915e.jpg', '0000-00-00', 2),
(116, 'Shampooing', 'Dove Shampooing Intensive Repair 250Ml', 250, 4, 0, 290, 272, 0, 0, 55, 0, '6130601004573', 'product5e178c4faab3b.jpg', '0000-00-00', 0),
(117, 'Shampooing', 'Dove Shampooing Daily Care 400Ml', 400, 4, 0, 485, 461, 0, 0, 55, 0, '6130601004603', 'product5e178ca3414a7.jpg', '0000-00-00', 0),
(118, 'Shampooing', 'Clear Shampooing Ice Cool Menthol 180Ml', 180, 4, 0, 260, 240, 0, 0, 55, 0, '6130601004252', 'product5e178cf9ac8f9.jpg', '0000-00-00', 1),
(119, 'Shampooing', 'Clear Shampooing Ice Cool Menthol 360Ml', 360, 3, 0, 420, 399, 0, 0, 55, 0, '6130601004337', 'product5e178d4a2fa3b.jpg', '0000-00-00', 1),
(120, 'Shampooing', 'Dove Shampooing Intensive Repair 250Ml', 250, 4, 0, 290, 272, 0, 0, 55, 0, '6130601004573', 'product5e178da06a5ce.jpg', '0000-00-00', 0),
(121, 'Shampooing', 'Dove Shampooing Nourishng Oil Care 250Ml', 250, 4, 0, 290, 272, 0, 0, 55, 0, '6130601004559', 'product5e178df3a0642.jpg', '0000-00-00', 0),
(122, 'Shampooing', 'Clear Shampooing Soft Shiny 360Ml', 360, 4, 0, 420, 399, 0, 0, 55, 0, '6130601004351', 'product5e178e44901ae.jpg', '0000-00-00', 0),
(123, 'Shampooing', 'Venus Shampooing 2En1 250Ml', 250, 20, 0, 100, 85, 0, 0, 55, 0, '6130024071237', 'product5e178e88aaada.jpg', '0000-00-00', 0),
(124, 'Shampooing', 'Venus Shampooing 3En1 À La Camomille 250Ml', 250, 20, 0, 100, 84, 0, 0, 55, 0, '6130024161839', 'product5e178ee48f6e9.jpg', '2020-01-06', 1),
(125, 'Shampooing', 'Venus Shampooing Anti-Pilliculaire 2En1 Menth 250Ml', 250, 20, 0, 100, 85, 0, 0, 55, 0, '6130024161488', 'product5e178fc21ed3b.jpg', '0000-00-00', 0),
(126, 'Shampooing', 'Venus Shampooing Iliov Pomme Verte 400Ml', 400, 20, 0, 90, 73, 0, 0, 55, 0, '6130024160443', 'product5e17902c25a03.jpg', '0000-00-00', 0),
(127, 'Flocons', 'Cœur De Cereale Flocons D&#39;Avoine 400G', 400, 16, 0, 245, 220, 0, 0, 39, 0, '6132108100192', 'product5e188d4609c20.jpg', '0000-00-00', 0),
(128, 'Flocons', 'Cœur De Cereale Flocons D\'Avoine 1,5Kg', 1500, 2, 0, 430, 420, 3, 445, 39, 0, '6132108100192', 'product5e188dcdb375e.jpg', '0000-00-00', 1),
(129, 'Flocons', 'Cœur De Cereale Flocons D\'Avoine Cœur 1Kg', 1000, 2, 0, 390, 355, 0, 0, 39, 0, '6132108100093', 'product5e188eb6e2fde.jpg', '0000-00-00', 0),
(130, 'Flocons', 'Cœur De Cereale Flocons D\'Avoine  50G', 50, 30, 0, 25, 14, 0, 0, 39, 0, '6132108100208', 'product5e188f6cef0c2.jpg', '0000-00-00', 0),
(131, 'Chips', 'Mister Potato Chips Barbeque 160G ', 160, 10, 0, 280, 265, 5, 295, 40, 0, '9557062331142', 'product5e1890ac6b107.jpg', '0000-00-00', 7),
(132, 'Chips', 'Pringles Chips Barbeque 165G', 165, 19, 0, 350, 320, 0, 0, 40, 0, '5053990101528', 'product5e1891118fa03.jpg', '0000-00-00', 0),
(133, 'Chips', 'Pringles Barbeque 40G', 40, 11, 0, 165, 145, 0, 0, 40, 0, '5053990107278', 'product5e1893d00d22e.jpg', '0000-00-00', 1),
(134, 'Chips ', 'Pringles Cheesy Cheese 165G', 165, 18, 0, 350, 320, 0, 0, 40, 0, '5053990106981', 'product5e189645e3918.jpg', '0000-00-00', 1),
(135, 'Chips', 'Pringles Cheesy Cheese 40 G', 40, 12, 0, 165, 145, 0, 0, 40, 0, '5053990107322', 'product5e1896981cdc1.jpg', '0000-00-00', 0),
(136, 'Chips', 'Mister Potato Chips Hot & Spicy 160G', 160, 14, 0, 295, 265, 0, 0, 40, 0, '9557062331159', 'product5e1897c3e31bf.jpg', '0000-00-00', 0),
(137, 'Chips', 'Mister Potato Chips Original 160G', 160, 14, 0, 295, 265, 0, 0, 40, 0, '9557062331128', 'product5e189817eaa04.jpg', '0000-00-00', 0),
(138, 'Chips', 'Pringles Chips Paprika 165G', 165, 18, 0, 350, 320, 0, 0, 40, 0, '5053990106868', 'product5e18986712ffb.jpg', '0000-00-00', 2),
(139, 'Chips', 'Pringles Paprika 40G', 40, 12, 0, 165, 145, 0, 0, 40, 0, '5053990107308', 'product5e18992b6227a.jpg', '0000-00-00', 0),
(140, 'Chips', 'Pringles Chips Salt & Vinegar 165G', 165, 19, 0, 350, 320, 0, 0, 40, 0, '5053990101580', 'product5e1899ac01087.jpg', '0000-00-00', 0),
(141, 'Chips', 'Pringles Chips Salt & Vinegar 40G', 40, 12, 0, 165, 145, 0, 0, 40, 0, '5053990107353', 'product5e1899f2b0105.jpg', '0000-00-00', 0),
(142, 'Chip', 'Pringles Chips Sour Cream & Onion 40G', 40, 11, 0, 165, 145, 0, 0, 40, 0, '5053990107384', 'product5e189a42019be.jpg', '2020-01-01', 1),
(143, 'Chips', 'Pringles Chips Sour Cream & Onion165G', 165, 19, 0, 350, 320, 0, 0, 40, 0, '5053990101597', 'product5e189ad40d1e5.jpg', '0000-00-00', 0),
(144, 'Chocolat', 'Milka Chocolat Bubbly', 100, 14, 0, 190, 170, 0, 0, 41, 0, '7622201098483', 'product5e189bfe99c85.jpg', '0000-00-00', 0),
(145, 'Chocolat', 'Milka Chocolat Mousse Chocolat', 100, 21, 0, 190, 170, 0, 0, 41, 0, '7622210999610', 'product5e189c3e48ff1.jpg', '0000-00-00', 1),
(146, 'Chocolat', 'Milka Mousse Noistte', 100, 22, 0, 190, 170, 0, 0, 41, 0, '4025700001030', 'product5e189cac518b1.jpg', '0000-00-00', 4),
(147, 'Chocolat', 'Milka Chocolat Oreo', 100, 28, 0, 190, 170, 0, 0, 41, 0, '7622210262202', 'product5e189cf373c2e.jpg', '2020-01-05', 26),
(148, 'Chocolat', 'Milka Chocolat Triple Caramel', 100, 20, 0, 190, 170, 0, 0, 41, 0, '7622210615084', 'product5e189d39486aa.jpg', '0000-00-00', 0),
(149, 'Miel', 'Nounours Miel 1Kg', 1000, 12, 0, 150, 125, 0, 0, 27, 0, '6132504820021', 'product5e189dbf62561.jpg', '0000-00-00', 0),
(150, 'Miel', 'Nounours Miel  500G', 500, 20, 0, 70, 65, 5, 80, 27, 0, '6132504820014', 'product5e189eab0f5e7.jpg', '0000-00-00', 4),
(151, 'Miel', 'Elmordjane Miel 1Kg', 1000, 12, 0, 145, 125, 0, 0, 27, 0, '6132500710272', 'product5e189ef6850cb.jpg', '0000-00-00', 1),
(152, 'Miel', 'Elmordjane Miel 2Kg', 2000, 6, 0, 265, 240, 0, 0, 27, 0, '6132500710081', 'product5e18a1ea58e0f.jpg', '0000-00-00', 0),
(153, 'Miel', 'Elmordjane Miel 3Kg', 3000, 4, 0, 375, 350, 0, 0, 27, 0, '6132500710098', 'product5e18a2a491280.jpg', '0000-00-00', 0),
(154, 'Miel', 'Nounours Miel 3Kg', 3000, 4, 0, 380, 345, 0, 0, 27, 0, '6132504820045', 'product5e18a35e70a60.jpg', '0000-00-00', 0),
(155, 'Miel', 'Elmordjane Miel 500G', 500, 22, 0, 80, 65, 0, 0, 27, 0, '6132500710425', 'product5e18a4a5c86c0.jpg', '0000-00-00', 2),
(156, 'Miel', 'Nounours Miel 5Kg', 5000, 2, 0, 570, 550, 0, 0, 27, 0, '6132504820052', 'product5e18a4ff6a2f9.jpg', '0000-00-00', 0),
(157, 'Thon', 'El Bey Thon À l\'Huile 160G', 160, 0, 0, 190, 170, 0, 0, 33, 0, '6130816009387', 'product5e18a656331b1.jpg', '2020-01-08', 8),
(158, 'Thon', 'El Bey Thon À l\'Huile Trip', 480, 5, 0, 230, 200, 0, 0, 33, 0, '6130816009356', 'product5e18a7362d7b8.jpg', '0000-00-00', 0),
(159, 'Thon', 'El Bey Nature Trip', 480, 5, 0, 230, 200, 0, 0, 33, 0, '6130816009677', 'product5e18a78d290cb.jpg', '0000-00-00', 0),
(160, 'Thon', 'El Bey Thon Tomate 160G', 480, 5, 0, 195, 170, 0, 0, 33, 0, '6130816009752', 'product5e18a7dfd1fb3.jpg', '0000-00-00', 0),
(161, 'Thon', 'El Bey Thon Tomate Trip', 480, 5, 0, 230, 200, 0, 0, 33, 0, '6130816009479', 'product5e18a868d0c76.jpg', '0000-00-00', 0),
(162, 'Anti-Moustiques', 'Spi Mat Appareil Anti-Moustiques  ', 100, 5, 0, 410, 390, 0, 0, 52, 0, '6130740000108', 'product5e18a8f19ea90.jpg', '0000-00-00', 0),
(163, 'Désodorisant', 'L\'Orage Désodorisant 4En1 Bali Paradise 300Ml', 300, 4, 0, 195, 165, 0, 0, 52, 0, '6130272005480', 'product5e18a9a496104.jpg', '0000-00-00', 0),
(164, 'Désodorisant', 'L&#39;Orage 4En1 Caribbean Discovery 300Ml', 300, 4, 0, 195, 165, 0, 0, 52, 0, '6130272005459', 'product5e18aa2104d76.jpg', '0000-00-00', 0),
(165, 'Désodorisant ', 'L\'Orage Désodorisant 4En1 Fiji Holidays 300Ml', 300, 4, 0, 195, 165, 0, 0, 52, 0, '6130272005466', 'product5e18aaad62805.jpg', '0000-00-00', 0),
(166, 'Désodorisant', 'L\'Orage Désodorisant 4En1 Hawaii Escape 300Ml', 300, 4, 0, 195, 165, 0, 0, 52, 0, '6130272005442', 'product5e18abd671b79.jpg', '0000-00-00', 0),
(167, 'Désodorisant ', 'L\'Orage ', 300, 4, 0, 195, 165, 0, 0, 52, 0, '6130272005473', 'product5e18aca1e2740.jpg', '0000-00-00', 0),
(168, 'Désodorisant', 'Force Express Désodorisant Fleur De Lune 500Ml', 500, 3, 0, 150, 130, 0, 0, 52, 0, '6130216052136', 'product5e18ad0618490.jpg', '0000-00-00', 0),
(169, 'Désodorisant ', 'Force Express Désodorisant Fleurs D\'Agrumes 500Ml', 500, 4, 0, 150, 130, 0, 0, 52, 0, '6130216050583', 'product5e18aebc878d3.jpg', '0000-00-00', 0),
(170, 'Désodorisant', 'Force Express Désodorisant Iris Et Lilas 500Ml', 500, 3, 0, 150, 130, 0, 0, 52, 0, '6130216050569', 'product5e18af3a243d7.jpg', '0000-00-00', 0),
(171, 'Désodorisant', 'Force Express Désodorisant Pétales Blanches 500Ml', 500, 5, 0, 150, 130, 0, 0, 52, 0, '6130216050552', 'product5e18af79b6f43.jpg', '2020-02-18', 4),
(172, 'Désodorisant', 'Force Express Désodorisant Rosée Matinale 500Ml', 500, 4, 0, 150, 130, 0, 0, 52, 0, '6130216051306', 'product5e18afb9928a6.jpg', '0000-00-00', 0),
(173, 'Insecticide', 'Stop Insecticide Mouche Et Moustique Citron 300Ml', 300, 12, 0, 150, 130, 0, 0, 52, 0, '6130445001493', 'product5e18b00f8ad46.jpg', '0000-00-00', 0),
(174, 'Insecticide', 'Stop Insecticide Multi Usages Citron 750Ml', 750, 6, 0, 240, 220, 0, 0, 52, 0, '6130445001486', 'product5e18b05562adf.jpg', '0000-00-00', 0),
(175, 'Insecticide', 'Stop Insecticide Multi Usages Citron 300Ml', 300, 12, 0, 145, 125, 0, 0, 52, 0, '6130445000649', 'product5e18b0b222f12.jpg', '0000-00-00', 0),
(176, 'Insecticide', 'Stop Insecticide Rampants Citron 300Ml', 300, 12, 0, 145, 130, 0, 0, 52, 0, '6130445000618', 'product5e18b28ccc015.jpg', '0000-00-00', 0),
(177, 'Insecticide', 'Stop Insecticide Volants Lavande 750Ml', 750, 5, 0, 245, 220, 0, 0, 52, 0, '6130445001325', 'product5e18b2cea0f0b.jpg', '0000-00-00', 1),
(178, 'Pastille', 'Hacker Pastille Orange 30Unités', 75, 6, 0, 155, 128, 0, 0, 52, 0, '6926313588520', 'product5e18b35fd83ae.jpg', '0000-00-00', 0),
(179, 'Pastilles', 'Spi Mat Pastilles Anti-Moustiques 30Unités', 75, 5, 0, 165, 138, 0, 0, 52, 0, '6130739000010', 'product5e18b3b028686.jpg', '0000-00-00', 0),
(180, 'Recharge', 'Spi Mat Recharge Lequide Appareil Anti-Moustiques', 75, 5, 0, 230, 200, 0, 0, 52, 0, '6130740000115', 'product5e18b42261cbd.jpg', '0000-00-00', 0),
(181, 'Recharge', 'Hacker Recharge Liquide Citron', 75, 10, 0, 135, 120, 0, 0, 45, 0, '6926313588513', 'product5e18b489208cf.jpg', '0000-00-00', 0),
(182, 'Recharge', 'Hacker Recharge Liquide Fleurs', 75, 10, 0, 135, 120, 0, 0, 52, 0, '6926313588568', 'product5e18b4e370028.jpg', '0000-00-00', 0),
(183, 'Spray', 'Force Express Spray Anti-Cafard 500Ml', 500, 12, 0, 400, 355, 0, 0, 52, 0, '6130216050132', 'product5e18b56fc9b1d.jpg', '0000-00-00', 0),
(184, 'Spray', 'Prodéal Spray Anti-Cafard 500Ml', 500, 6, 0, 295, 255, 0, 0, 52, 0, '6132502410286', 'product5e18b5d2086aa.jpg', '0000-00-00', 0),
(185, 'Eponge', 'Silver Eponge Lustrante Noir', 20, 6, 0, 65, 50, 0, 0, 45, 0, '8690757202110', 'product5e18b65f51474.jpg', '0000-00-00', 0),
(186, 'Eponge', 'Silver Eponge Lustrante Neutre 6Ml', 30, 6, 0, 110, 83, 0, 0, 45, 0, '8690757001980', 'product5e18b71c7c299.jpg', '0000-00-00', 0),
(187, 'Lavette', 'Scour Power Lavette Meya Ménage', 50, 12, 0, 60, 45, 0, 0, 45, 0, '6132219000039', 'product5e18b78f049ee.jpg', '0000-00-00', 0),
(188, 'Lavettes', 'Kibex Lavettes Carré Tampons À Récurer 5U', 50, 5, 0, 50, 35, 0, 0, 45, 0, '6132171300369', 'product5e18b7d3d1763.jpg', '0000-00-00', 0),
(189, 'Super Glue', 'Techno Super Glue 3G', 10, 24, 0, 35, 20, 0, 0, 45, 0, '6951202849000', 'product5e18b8464c666.jpg', '0000-00-00', 0),
(190, 'Eau Gazeuze', 'Ifri Eau Gazeuze Vichi 1L', 500, 18, 0, 200, 175, 0, 0, 46, 0, '6130093060644', 'product5e18b8bb2bf1c.jpg', '0000-00-00', 0),
(191, 'Eau Gazeuze', 'Lala Khadidja Eau Gazeuze Vichi 1L', 500, 6, 0, 205, 185, 0, 0, 46, 0, '6130234003615', 'product5e18b963a9719.jpg', '0000-00-00', 0),
(192, 'Eau Gazeuze', 'Ben Haroun Eau Gazeuze Vichi 33Cl', 33, 30, 0, 55, 38, 0, 0, 46, 0, '6130494000010', 'product5e18b9a56e427.jpg', '0000-00-00', 0),
(193, 'Eau Gazeuze', 'Mozaya Eau Gazeuze Vichi Naturelle 1L', 500, 6, 0, 50, 31, 0, 0, 45, 0, '6130732002240', 'product5e18ba21c0969.jpg', '0000-00-00', 0),
(194, 'Eau Gazeuze', 'Mozaya Eau Gazeuze Zest Citron 1L', 500, 6, 0, 80, 56, 0, 0, 46, 0, '6130732002202', 'product5e18ba8e60c01.jpg', '0000-00-00', 0),
(195, 'Cube', 'Jumbo Cube Bœuf', 15, 85, 0, 15, 10, 0, 0, 35, 0, '6133320000024', 'product5e18bb0a6ae50.jpg', '0000-00-00', 0),
(196, 'Cube ', 'jumbo Cube mouton', 15, 23, 0, 15, 10, 0, 0, 35, 0, '6133320000031', 'product5e18bb5379949.jpg', '0000-00-00', 0),
(197, 'Cube', 'Jumbo Cube Poulet', 15, 65, 0, 15, 10, 0, 0, 35, 0, '6133320000017', 'product5e18bbca25c93.jpg', '0000-00-00', 0),
(198, 'Ketchup', 'Fleurial Ketchup 435G', 435, 6, 0, 240, 215, 0, 0, 34, 0, '6130234004971', 'product5e18bc2cac86b.jpg', '0000-00-00', 0),
(199, 'Mayonnaise', 'Fleurial Mayonnaise 200G', 200, 6, 0, 150, 130, 0, 0, 34, 0, '6130234004988', 'product5e18bc897a688.jpg', '0000-00-00', 0),
(200, 'Mayonnaise', 'Fleurial Mayonnaise Ail Et Fines Herbes 395G', 395, 6, 0, 260, 245, 0, 0, 34, 0, '6130234005077', 'product5e18bd08c7c7a.jpg', '0000-00-00', 1),
(201, 'Moutarde', 'Fleurial Moutarde 230G', 230, 6, 0, 120, 100, 0, 0, 34, 0, '6130234005602', 'product5e18bd5df14fc.jpg', '0000-00-00', 0),
(202, 'Vinaigrette', 'Casbah Vinaigrette Ail', 930, 10, 0, 110, 95, 0, 0, 34, 0, '6130632001503', 'product5e18bdab20653.jpg', '0000-00-00', 0),
(203, 'Vinaigrette', 'Fleurial Vinaigrette Ciboulette Et Persil', 930, 1, 0, 230, 200, 0, 0, 34, 0, '6130234005022', 'product5e18bdf48c8a9.jpg', '0000-00-00', 5),
(204, 'Vinaigrette', 'Fleurial Vinaigrette Crudités Légere', 930, 6, 0, 230, 200, 0, 0, 34, 0, '6130234005596', 'product5e18be7d4cb2d.jpg', '0000-00-00', 1),
(205, 'Vinaigrette', 'Fleurial Huile Dolive Et Citron', 500, 6, 0, 250, 220, 0, 0, 34, 0, '6130234005015', 'product5e18bef405d16.jpg', '0000-00-00', 0),
(206, 'Vinaigrette', 'Fleurial Vinaigrette Maison L\'Authentique', 500, 6, 0, 230, 200, 0, 0, 34, 0, '6130234005039', 'product5e18bfa2d1e1f.jpg', '0000-00-00', 1),
(207, 'Vinaigrette', 'Casbah Vinaigrette Pomme', 930, 10, 0, 130, 110, 0, 0, 34, 0, '6130632001541', 'product5e18bff3bb0b2.jpg', '0000-00-00', 0),
(208, 'Biscuit', 'L\'Érable D\'Or Biscuit Vanille Kiko', 100, 12, 0, 80, 60, 0, 0, 38, 0, '6134952000024', 'product5e18c4b4158b2.jpg', '0000-00-00', 0),
(209, 'Coton Tige', 'Cotiflex Coton Tige 100Batonnets', 100, 12, 0, 40, 36, 7, 45, 57, 0, '6132004300030', 'product5e18d53418351.jpg', '0000-00-00', 0),
(210, 'Cotontige', 'Comfort Cotontige 200Unité', 200, 12, 0, 85, 64, 0, 0, 57, 0, '8698863440372', 'product5e18d57d70e65.jpg', '0000-00-00', 0),
(211, 'Disques', 'Ayam Disques À Démaquiller 120Unités', 120, 5, 0, 135, 115, 0, 0, 58, 0, '6130653000493', 'product5e18d600e1a92.jpg', '0000-00-00', 0),
(212, 'Dentifrice', 'Miswak Dentifrice 100Ml', 100, 12, 0, 150, 135, 0, 0, 57, 0, '6192452700189', 'product5e18d678e092d.jpg', '0000-00-00', 0),
(213, 'Dentifrice', 'Oral B Dentifrice Complete Menthe & Thym 75Ml', 75, 5, 0, 390, 360, 0, 0, 57, 0, '4084500191662', 'product5e18d7425d27e.jpg', '0000-00-00', 0),
(214, 'Dentifrice', 'Oral B Dentifrice Complete Menthe Fraîche 75Ml', 75, 5, 0, 390, 360, 0, 0, 57, 0, '4084500191716', 'product5e18d7a6b9f8f.jpg', '0000-00-00', 0),
(215, 'Dentifrice', 'Colgate Dentifrice Effet Visible 75Ml', 75, 12, 0, 300, 275, 0, 0, 57, 0, '8718951063259', 'product5e18d7fad8e52.jpg', '0000-00-00', 1),
(216, 'Dentifrice', 'Oral B Dentifrice Tartar Control 100Ml', 100, 5, 0, 350, 325, 0, 0, 57, 0, '8001090989635', 'product5e18d9226f13c.jpg', '0000-00-00', 0),
(217, 'Dentifrice', 'Signal Dentifrice White Now 75Ml', 75, 4, 0, 210, 205, 15, 235, 57, 0, '8717644456675', 'product5e18d9aca7f8a.jpg', '0000-00-00', 4),
(218, 'Protége', 'Awane Protége Slipe Day-By-Day', 50, 24, 0, 80, 68, 0, 0, 58, 0, '6130552006053', 'product5e18d9fc7b310.jpg', '0000-00-00', 0),
(219, 'Serviette', 'Awane Serviette Hygiénique Ado Longue 8', 50, 18, 0, 80, 65, 0, 0, 58, 0, '6130552005308', 'product5e18da6007b5f.jpg', '0000-00-00', 0),
(220, 'Serviette', 'Awane Serviette Hygiénique Confort  3D  Nuit 7', 50, 18, 0, 100, 78, 0, 0, 58, 0, '6130552002987', 'product5e18dab1157cd.jpg', '0000-00-00', 0),
(221, 'Serviette', 'Awane Serviette Confort  3D Longues 8', 50, 18, 0, 100, 78, 0, 0, 58, 0, '6130552002970', 'product5e18dcc6dd698.jpg', '0000-00-00', 0),
(222, 'Serviette', 'Awane Serviette Confort  3D Normale 9', 50, 18, 0, 100, 78, 0, 0, 58, 0, '6130552002963', 'product5e18dd8b47201.jpg', '0000-00-00', 0),
(223, 'Serviette', 'Elle & Elle Serviette Hygiénique Maxi Daily Protect Maxi', 50, 24, 0, 85, 65, 0, 0, 58, 0, '6132500074275', 'product5e18e04d3bf8c.jpg', '0000-00-00', 0),
(224, 'Serviette', 'Elle & Elle Maxi Daily Protect Maxi+', 50, 23, 0, 85, 65, 0, 0, 58, 0, '6132500077931', 'product5e18e0a229574.jpg', '0000-00-00', 1),
(225, 'Serviette', 'Always Maxi thick Longue', 50, 16, 0, 205, 180, 0, 0, 58, 0, '4015400417491', 'product5e18e0f435da9.jpg', '0000-00-00', 0),
(226, 'Boisson', 'Ngaous Boisson A Lorange 1,5L', 1500, 6, 0, 130, 108, 0, 0, 47, 0, '6133018003153', 'product5e18e16c2009d.jpg', '0000-00-00', 0),
(227, 'Boisson', 'Ngaous Boisson A Lorange 1L', 1000, 18, 0, 100, 81, 0, 0, 47, 0, '6133018000107', 'product5e18e1bb75ca7.jpg', '0000-00-00', 0),
(228, 'Boisson', 'Ngaous Boisson A Lorange Abricot 1,5L', 1500, 5, 0, 130, 108, 0, 0, 47, 0, '6133018003177', 'product5e18e36561f2c.jpg', '0000-00-00', 1),
(229, 'Boisson', 'Ngaous Coktail Péche Poire 1L', 1000, 12, 0, 95, 81, 0, 0, 47, 0, '6133018000886', 'product5e18e3b3d1f28.jpg', '0000-00-00', 2),
(230, 'Boisson', 'Ngaous Boisson Multi Fruits 1L', 1000, 12, 0, 95, 81, 0, 0, 47, 0, '6133018000145', 'product5e18e3fee7942.jpg', '0000-00-00', 0),
(231, 'Boisson', 'Ngaous Boisson Nectar D\'Abricot 1L', 1000, 24, 0, 95, 81, 0, 0, 47, 0, '6133018000084', 'product5e18e4acd7e69.jpg', '0000-00-00', 1),
(232, 'Jus', 'Ifruit Jus Ananas Et Orange 1L', 1000, 12, 0, 95, 84, 0, 0, 47, 0, '6130093064406', 'product5e18e4f4cb61e.jpg', '0000-00-00', 0),
(233, 'Jus', 'Ifruit Jus Ananas Et Orange 2L', 2000, 6, 0, 165, 142, 0, 0, 47, 0, '6130093064413', 'product5e18e59b504c2.jpg', '0000-00-00', 0),
(234, 'Jus', 'Tchina Jus Cocktail Tropical 2L', 2000, 6, 0, 140, 121, 0, 0, 47, 0, '6130234004070', 'product5e18e5de78628.jpg', '0000-00-00', 0),
(235, 'Jus', 'Ifruit Jus Fruit Tropical 2L', 2000, 6, 0, 160, 142, 0, 0, 47, 0, '6130093057033', 'product5e18e6256c843.jpg', '0000-00-00', 0),
(236, 'Jus', 'Rouiba Excellence Jus Nectare De Goyave 1L', 1000, 11, 0, 165, 146, 0, 0, 47, 0, '6130002004349', 'product5e18e6ef00e40.jpg', '0000-00-00', 1),
(237, 'Jus', 'Rouiba  Excellence Jus Nectare De Mangue 1L', 1000, 12, 0, 165, 146, 0, 0, 47, 0, '6130002000549', 'product5e18e74055f36.jpg', '0000-00-00', 2),
(238, 'Jus', 'Rouiba Excellence Jus Nectare De Poire 1L', 1000, 11, 0, 165, 146, 0, 0, 47, 0, '6130002001812', 'product5e18e7909aae8.jpg', '0000-00-00', 1),
(239, 'Jus', 'Ifruit Jus Orange 2L', 2000, 6, 0, 165, 142, 0, 0, 47, 0, '6130093057040', 'product5e18e7e341e76.jpg', '0000-00-00', 0),
(240, 'Jus', 'Tchina Jus Orange 2L', 2000, 6, 0, 140, 121, 0, 0, 47, 0, '6130234005145', 'product5e18e826e80f2.jpg', '0000-00-00', 0),
(241, 'Jus', 'Tchina Jus Orange Abricot 2L', 2000, 6, 0, 140, 121, 0, 0, 47, 0, '6130234004100', 'product5e18e881625b3.jpg', '0000-00-00', 0),
(242, 'Jus', 'Ifruit Jus Orange Carotte Cirton 1L', 1000, 6, 0, 100, 84, 0, 0, 47, 0, '6130093057002', 'product5e18e8bd1dbbc.jpg', '0000-00-00', 0),
(243, 'Jus', 'Tchina Jus Orange Mangue 2L', 2000, 6, 0, 140, 121, 0, 0, 47, 0, '6130234004056', 'product5e18e8f82116c.jpg', '0000-00-00', 0),
(244, 'Jus', 'Tchina Jus Orange Peche 2L', 2000, 6, 0, 140, 121, 0, 0, 47, 0, '6130234004063', 'product5e18e94e2ac40.jpg', '0000-00-00', 0),
(245, 'Jus', 'Ifruit Jus Peche Orange 1L', 1000, 6, 0, 100, 84, 0, 0, 47, 0, '6130093058986', 'product5e18e99094a8b.jpg', '0000-00-00', 0),
(246, 'Jus', 'Ifruit Jus Peche Orange 2L', 2000, 7, 0, 160, 142, 0, 0, 47, 0, '6130093058993', 'product5e18e9ea3df6f.jpg', '0000-00-00', 1),
(247, 'Jus', 'Ifruit Jus Pomme Goyave Et Poire 1L', 1000, 6, 0, 100, 84, 0, 0, 47, 0, '6130093061979', 'product5e18ea2dc0d14.jpg', '0000-00-00', 0),
(248, 'Jus', 'Ifruit Jus Pomme Goyave Et Poire 2L', 2000, 6, 0, 165, 142, 0, 0, 47, 0, '6130093061986', 'product5e18ea70ef40c.jpg', '0000-00-00', 0),
(249, 'Jus', 'Ifruit Jus Raisin Pomme Et Mure 1L', 1000, 6, 0, 95, 84, 0, 0, 47, 0, '6130093056975', 'product5e18eaba653d1.jpg', '0000-00-00', 0),
(250, 'Jus', 'Ifruit Jus Raisin Pomme Et Mure 2L', 2000, 6, 0, 165, 142, 0, 0, 47, 0, '6130093057057', 'product5e18eafb544a7.jpg', '0000-00-00', 0),
(251, 'Adoucissant', 'Force Express Adoucissant Bouquet Tropical 1L  ', 1000, 6, 0, 165, 143, 0, 0, 49, 0, '6130216050965', 'product5e18eb5b52a3e.jpg', '0000-00-00', 0),
(252, 'Adoucissant', 'Force Express Adoucissant Douceur Et Sensation 1L', 1000, 6, 0, 165, 143, 0, 0, 49, 0, '6130216052167', 'product5e18ebcae9dea.jpg', '0000-00-00', 0),
(253, 'Adoucissant', 'Force Express Adoucissant En Tube 250Ml', 250, 22, 0, 75, 64, 0, 0, 49, 0, '6130216051177', 'product5e18ec2d82fbd.jpg', '0000-00-00', 0),
(254, 'Lessive', 'Omo Lessive En Poudre Rose & Jasmin 3Kg', 3000, 4, 0, 670, 642, 0, 0, 49, 0, '6130601005297', 'product5e18ecb87cba4.jpg', '0000-00-00', 0),
(255, 'Liquide Linge', 'Aigle Liquide Linge Bébé', 1000, 1, 0, 270, 240, 0, 0, 49, 0, '6132500255155', 'product5e18ed3ece5cb.jpg', '0000-00-00', 0),
(256, 'Liquide Machine', 'Force Express Liquide Machine 1,8L', 1800, 5, 0, 380, 334, 0, 0, 49, 0, '6130216052129', 'product5e18ed9ddfa48.jpg', '0000-00-00', 2),
(257, 'Gel De Bain', 'Dermomed Gel De Bain Argan 1000Ml', 1000, 6, 0, 280, 238, 0, 0, 56, 0, '6135147000713', 'product5e18f65d6ad43.jpg', '0000-00-00', 0),
(258, 'Gel Douche ', 'Venus Gel Douche Eden Flower 240Ml', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165950', 'product5e18f6aa56e18.jpg', '0000-00-00', 0),
(259, 'Gel Douche', 'Venus Gel Douche Eden Lovely 240Ml  ', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165943', 'product5e18f70c76ebc.jpg', '0000-00-00', 0),
(260, 'Gel Douche', 'Venus Gel Douche Eden Star 240Ml', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165936', 'product5e18f75615625.jpg', '0000-00-00', 0),
(261, 'Gel Douche', 'Venus Gel Douche Exfoliant 240Ml', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165967', 'product5e18f7ae7b3d7.jpg', '0000-00-00', 0),
(262, 'Gel Douche', 'Venus Gel Douche D\'Abricot De Péche 240Ml  ', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165875', 'product5e18f84da004b.jpg', '0000-00-00', 0),
(263, 'Gel Douche', 'Venus Gel Douche Pailleté Plaisir Royal 240Ml', 240, 5, 0, 110, 90, 0, 0, 56, 0, '6130024165844', 'product5e18f88c397fd.jpg', '0000-00-00', 0),
(264, 'Gel Douche ', 'Venus Smoothie Concentré De Fruits Et Noisette 240Ml', 240, 4, 0, 110, 95, 0, 0, 56, 0, '6130024165905', 'product5e18f907e1787.jpg', '0000-00-00', 1),
(265, 'Gel Douche', 'Venus  Smoothie Eclats Damande Et Grenade 240Ml', 240, 5, 0, 110, 95, 0, 0, 56, 0, '6130024166087', 'product5e18f9955bfd8.jpg', '0000-00-00', 0),
(266, 'Gel Douche', 'Venus Smoothie Proteine De Lait Et Amande 240Ml', 240, 5, 0, 110, 95, 0, 0, 56, 0, '6130024165929', 'product5e18f9fe1f922.jpg', '0000-00-00', 0),
(267, 'Mousse De Douche', 'Venus Mousse De Douche Candy 270Ml  ', 270, 5, 0, 200, 175, 0, 0, 56, 0, '6130024166575', 'product5e18fad17231d.jpg', '0000-00-00', 0),
(268, 'Mousse De Douche', 'Venus Mousse De Douche Macaron 270Ml', 270, 5, 0, 200, 175, 0, 0, 56, 0, '6130024166544', 'product5e18fb0e23c0b.jpg', '0000-00-00', 0),
(269, 'Mousse De Douche', 'Venus Mousse De Douche Mangue 270Ml', 270, 5, 0, 200, 175, 0, 0, 56, 0, '6130024166568', 'product5e18fb5c21c5c.jpg', '0000-00-00', 0),
(270, 'Savon Liquid', 'Venus Savon Liquid Citron 390Ml', 390, 5, 0, 100, 83, 0, 0, 56, 0, '6130024166025', 'product5e18fc8ee2735.jpg', '0000-00-00', 0),
(271, 'Savon Liquid', 'Venus Savon Liquid Fleur De Lys 390Ml', 390, 5, 0, 100, 83, 0, 0, 37, 0, '6130024166049', 'product5e18fcf0e68b1.jpg', '0000-00-00', 0),
(272, 'Savon Liquid', 'Venus Savon Liquid Menthe & Thé Vert 390Ml', 390, 5, 0, 100, 83, 0, 0, 56, 0, '6130024166070', 'product5e18fd396b934.jpg', '0000-00-00', 0),
(273, 'Savon Liquid', 'Venus Savon Liquid Mure Sauvage 390Ml', 390, 5, 0, 100, 83, 0, 0, 56, 0, '6130024166063', 'product5e18fd884a4bd.jpg', '0000-00-00', 0),
(274, 'Savon Liquid', 'Venus Savon Liquid Vanille Miel 390Ml', 390, 5, 0, 100, 83, 0, 0, 56, 0, '6130024166032', 'product5e18fdc6cbfae.jpg', '0000-00-00', 0),
(275, 'Savon Liquide', 'Aigle Savon Liquide A L\'Huile D\'Argan', 390, 12, 0, 120, 103, 0, 0, 56, 0, '6132500259597', 'product5e18fe7337101.jpg', '0000-00-00', 0),
(276, 'Savon Liquide', 'Aigle Savon Liquide Beurre De Karité & Vanille', 390, 12, 0, 120, 103, 0, 0, 56, 0, '6132500259580', 'product5e18feb01f35d.jpg', '0000-00-00', 0),
(277, 'Savon Liquide', 'Force Express Savon Liquide Chocolat & Fraise 400Ml', 400, 4, 0, 175, 151, 0, 0, 56, 0, '6130216050828', 'product5e18fefb579c2.jpg', '0000-00-00', 0),
(278, 'Savon Liquide', 'Force Express Savon Liquide Lavande 400Ml', 400, 6, 0, 175, 151, 0, 0, 56, 0, '6130216050712', 'product5e18ff4b1827a.jpg', '0000-00-00', 0),
(279, 'Savon Liquide', 'Force Express Savon Liquide Mangue & Peche 400Ml', 400, 4, 0, 175, 151, 0, 0, 56, 0, '6130216051023', 'product5e18ff97ecd45.jpg', '0000-00-00', 0),
(280, 'Savon Liquide', 'Force Express Savon Liquide Noix De Coco 400Ml', 400, 4, 0, 175, 151, 0, 0, 56, 0, '6130216050811', 'product5e18ffd6a205e.jpg', '0000-00-00', 0),
(281, 'Savon Liquide', 'Force Express Savon Liquide Rose & Framboise 400Ml', 400, 6, 0, 175, 151, 0, 0, 56, 0, '6130216050705', 'product5e190010b89e3.jpg', '0000-00-00', 0),
(282, 'Savon Liquide', 'Aigle Savon Liquide Roses', 390, 12, 0, 120, 103, 0, 0, 56, 0, '6132500250655', 'product5e19005776d50.jpg', '0000-00-00', 0),
(283, 'Savon Liquide', 'Force Express Savon Liquide Sensation Soie 400Ml', 400, 8, 0, 175, 151, 0, 0, 56, 0, '6130216050835', 'product5e1900960a881.jpg', '0000-00-00', 0),
(284, 'Savon Liquide', 'Force Express Savon Liquide Vanille & Miel 400Ml', 400, 8, 0, 170, 151, 0, 0, 56, 0, '6130216051030', 'product5e19011ec7feb.jpg', '0000-00-00', 2),
(285, 'Savon Mains', 'Lux Savon Mains Creamg Perfection 85G', 85, 26, 0, 85, 71, 0, 0, 56, 0, '6221155059598', 'product5e1901902ccbb.jpg', '0000-00-00', 38),
(286, 'Savon Mains', 'Lux Savon Mains Magical Beautg 85G', 85, 48, 0, 85, 71, 0, 0, 56, 0, '6221155059581', 'product5e1901dfd861a.jpg', '0000-00-00', 0),
(287, 'Savon Mains', 'Lux Savon Mains Soft Touch 85G', 85, 48, 0, 85, 71, 0, 0, 56, 0, '6221155059611', 'product5e1902305dac4.jpg', '0000-00-00', 0),
(288, 'Savon Mains', 'Lux Savon Mains Velvet Touch 85G', 85, 48, 0, 85, 71, 0, 0, 56, 0, '6221155059604', 'product5e19026f94da7.jpg', '0000-00-00', 0),
(289, 'Indomi', 'Indomi Special Chicken 70G ', 70, 38, 0, 75, 60, 0, 0, 28, 0, '89686120196', 'product5e19034497b9d.jpg', '0000-00-00', 4),
(290, 'Indomi', 'Indomi Vegetable Lime 70G', 70, 41, 0, 75, 60, 0, 0, 28, 0, '5285000398417', 'product5e19f2dd744f0.jpg', '0000-00-00', 15),
(291, 'Amidon De Mais', 'Elmordjane Amidon De Mais 500G  ', 500, 15, 0, 95, 80, 0, 0, 36, 0, '6132500710364', 'product5e19f340887ce.jpg', '0000-00-00', 0),
(292, 'Sucre Glace', 'Elmordjane  Sucre Glace 700G', 700, 10, 0, 100, 84, 0, 0, 36, 0, '6132500710128', 'product5e19f379917bf.jpg', '0000-00-00', 3),
(293, 'Anticalcaire', 'Force Express Anticalcaire 1L', 1000, 6, 0, 245, 220, 0, 0, 51, 0, '6130216050057', 'product5e19f3bcf10d2.jpg', '0000-00-00', 0),
(294, 'Dégraissant', 'Prodéal Dégraissant Four 500Ml', 500, 5, 0, 135, 116, 0, 0, 51, 0, '6132502410705', 'product5e19f4149583e.jpg', '0000-00-00', 0),
(295, 'Dégraissant', 'Force Express Dégraissant General 500Ml', 500, 12, 0, 165, 144, 0, 0, 51, 0, '6130216050071', 'product5e19f48459999.jpg', '0000-00-00', 0),
(296, 'Dégraissant', 'Force Express Dégraissant Professionnel 1L', 1000, 11, 0, 260, 225, 0, 0, 51, 0, '6130216050736', 'product5e19f510e2336.jpg', '0000-00-00', 1),
(297, 'Dégraissant', 'Prodéal Dégraissant Professionnel 1L', 1000, 6, 0, 220, 192, 0, 0, 51, 0, '6132502410675', 'product5e19f57b73433.jpg', '0000-00-00', 0),
(298, 'Dépoussiéran', 'Force Express Dépoussiérant 2En1 Cuir Et Bois 300Ml  ', 300, 6, 0, 160, 140, 0, 0, 51, 0, '6130216050224', 'product5e19f5dc96a07.jpg', '0000-00-00', 0),
(299, 'Gel Désinfectant', 'Force Express Gel Multi Surfaces Désinfectant 1L', 1000, 6, 0, 200, 175, 0, 0, 51, 0, '6130216051658', 'product5e19f6301b65c.jpg', '0000-00-00', 0),
(300, 'Javel', 'Sidhoum Javel Moussante Fraicheur Citron 1L', 1000, 10, 0, 105, 91, 0, 0, 51, 0, '6132504930225', 'product5e19f6bf09c27.jpg', '0000-00-00', 2),
(301, 'Javel', 'Sidhoum Javel Moussante Fraicheur Pin 2L', 2000, 6, 0, 190, 165, 0, 0, 51, 0, '6132504930034', 'product5e19f70b55a73.jpg', '0000-00-00', 0),
(302, 'Liquide Vaisselle', 'Fairy Liquide Vaisselle 450Ml Lemon', 450, 3, 0, 220, 192, 0, 0, 51, 0, '5410076758821', 'product5e19f752ab2aa.jpg', '0000-00-00', 20),
(303, 'Liquide Vaisselle', 'Pril Isis Liquide Vaisselle 5En1 3L', 3000, 3, 0, 535, 500, 0, 0, 51, 0, '6130430004119', 'product5e19f79a53731.jpg', '0000-00-00', 1),
(304, 'Nettoyant', 'Force Express Nettoyant Salle De Bain 1L', 1000, 10, 0, 240, 211, 0, 0, 51, 0, '6130216051597', 'product5e19f7d9a0b99.jpg', '0000-00-00', 0),
(305, 'Savon', 'Sido Savon De Marseille Détachant 250G', 250, 36, 0, 95, 85, 0, 0, 51, 0, '6132506950177', 'product5e19f820d2c8e.jpg', '0000-00-00', 0),
(306, 'Couscous', 'Mama Couscous Moyen 1K', 1000, 10, 0, 135, 116, 0, 0, 29, 0, '6130492000029', 'product5e19f8864e8a5.jpg', '0000-00-00', 0),
(307, 'Couscous', 'Amor Benamor Couscous Moyen 1Kg', 1000, 10, 0, 145, 120, 0, 0, 29, 0, '6130837000233', 'product5e19f8f115c22.jpg', '0000-00-00', 4),
(308, 'Couscous', 'Sim Couscous Moyen 1Kg', 1000, 12, 0, 125, 108, 0, 0, 29, 0, '6130351000207', 'product5e19f92e8e2c6.jpg', '0000-00-00', 0),
(309, 'Couscous', 'Sim Couscous Taami Moyen 1Kg', 1000, 12, 0, 100, 88, 0, 0, 29, 0, '6130351001433', 'product5e19f99281702.jpg', '0000-00-00', 0),
(310, 'Semoule', 'Mama Semoule Fin 1Kg', 1000, 4, 0, 75, 73, 5, 85, 29, 0, '6130492000548', 'product5e19f9cb23dbf.jpg', '0000-00-00', 10),
(311, 'Semoule', 'Mama Semoule Gros 1Kg', 1000, 9, 0, 95, 81, 0, 0, 29, 0, '6130492000531', 'product5e19fa3602692.jpg', '0000-00-00', 0),
(312, 'Semoule', 'Mama Semoule Moyen 1Kg', 1000, 9, 0, 85, 73, 0, 0, 29, 0, '6130492000555', 'product5e19fa806f4ca.jpg', '0000-00-00', 0),
(313, 'Boisson Gazeuze', 'Coca Zéro Boisson Gazeuze 1L  ', 1000, 6, 0, 95, 80, 0, 0, 48, 0, '5449000133328', 'product5e19facda18ce.jpg', '0000-00-00', 0),
(314, 'Boisson Gazeuze', 'Cocacola Boisson Gazeuze 1L', 1000, 8, 0, 95, 80, 0, 0, 48, 0, '5449000054227', 'product5e19fb100e50e.jpg', '0000-00-00', 0),
(315, 'Boisson Gazeuze', 'Cocacola Boisson Gazeuze 2L', 2000, 6, 0, 140, 120, 0, 0, 48, 0, '5449000000286', 'product5e19fbad30812.jpg', '0000-00-00', 0),
(316, 'Boisson Gazeuze', 'Cocacola Boisson Gazeuze 50Cl', 50, 12, 0, 65, 53, 0, 0, 48, 0, '54491472', 'product5e19fc13c9cb2.jpg', '0000-00-00', 0),
(317, 'Boisson Gazeuze', 'Fanta Boisson Gazeuze Ananas 1L', 1000, 6, 0, 95, 79, 0, 0, 48, 0, '5449000021830', 'product5e19fc904aa07.jpg', '0000-00-00', 0),
(318, 'Boisson Gazeuze', 'Cocacola Boisson Gazeuze Canette 24Cl', 24, 24, 0, 60, 45, 0, 0, 48, 0, '5449000226662', 'product5e19fcd01dda9.jpg', '0000-00-00', 0),
(319, 'Boisson Gazeuze', 'Cocacola Boisson Gazeuze Canette 33Cl', 33, 24, 0, 80, 60, 0, 0, 48, 0, '5449000000996', 'product5e19fd4e92076.jpg', '0000-00-00', 0),
(320, 'Boisson Gazeuze', 'Fanta Boisson Gazeuze Citron 1L', 1000, 6, 0, 100, 79, 0, 0, 48, 0, '5449000000088', 'product5e19fdae1b675.jpg', '0000-00-00', 1),
(321, 'Boisson Gazeuze', 'Fanta Boisson Gazeuze Fraise 1L', 1000, 6, 0, 100, 79, 0, 0, 48, 0, '5449000065247', 'product5e19fe5ac1322.jpg', '0000-00-00', 0),
(322, 'Boisson Gazeuze', 'Fanta Boisson Gazeuze Orange 1L', 1000, 6, 0, 100, 79, 0, 0, 48, 0, '5449000006271', 'product5e19fe94b0f43.jpg', '0000-00-00', 0),
(323, 'Boisson Gazeuze', 'Fanta Boisson Gazeuze Pomme 1L', 1000, 6, 0, 100, 79, 0, 0, 48, 0, '5449000037947', 'product5e19fef85fc76.jpg', '0000-00-00', 0),
(324, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Selecto 1L', 1000, 6, 0, 85, 68, 0, 0, 48, 0, '6130695111331', 'product5e19ff32d0120.jpg', '0000-00-00', 0),
(325, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Selecto 2L', 2000, 20, 0, 140, 101, 0, 0, 48, 0, '6130695111393', 'product5e19ff67da30a.jpg', '0000-00-00', 23),
(326, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Slim Ananas 1L', 1000, 6, 0, 85, 68, 0, 0, 48, 0, '6130695112543', 'product5e19ffe4a55f4.jpg', '0000-00-00', 0),
(327, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Slim Citron 2L', 2000, 6, 0, 120, 101, 0, 0, 48, 0, '6130695111423', 'product5e1a00282d46a.jpg', '0000-00-00', 0),
(328, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Slim Orange 1L', 1000, 6, 0, 85, 68, 0, 0, 48, 0, '6130695111355', 'product5e1a007370a6e.jpg', '0000-00-00', 0),
(329, 'Boisson Gazeuze', 'Hamoud Boisson Gazeuze Slim Orange 2L', 2000, 6, 0, 120, 101, 0, 0, 48, 0, '6130695111416', 'product5e1a00ae61c5b.jpg', '0000-00-00', 0),
(330, 'Lave Sol', 'Force Express Lave Sol Jasmin 1L', 1000, 3, 0, 140, 120, 0, 0, 50, 0, '6130216051610', 'product5e1a00f262578.jpg', '0000-00-00', 0),
(331, 'Lave Sol', 'Force Express Lave Sol Lavande 1L', 1000, 3, 0, 140, 120, 0, 0, 50, 0, 'Lave Sol Lavande 1L', 'product5e1a01540ae1a.jpg', '0000-00-00', 0),
(332, 'Lave Sol', 'Force Express Lave Sol Savon De Marseille Et Orange 1L', 1000, 3, 0, 140, 120, 0, 0, 50, 0, '6130216050606', 'product5e1a019b08ebf.jpg', '0000-00-00', 0),
(333, 'Power Ball All In 1 Super Charged 66 Tabs Finish', 'Power Ball All In 1 Super Charged 66 Tabs Finish', 1, 5, 1, 1650, 1550, 0, 0, 28, 0, '5900627075557', 'product5eb6bd59caeeb.jpg', '0000-00-00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `purchase_id` int(11) NOT NULL,
  `purchase_num` int(11) NOT NULL DEFAULT 0,
  `total_amount` int(11) NOT NULL DEFAULT 0,
  `paid_amount` int(11) NOT NULL DEFAULT 0,
  `remaining_amount` int(11) NOT NULL DEFAULT 0,
  `resource` varchar(255) NOT NULL,
  `admin` varchar(255) NOT NULL,
  `purchase_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`purchase_id`, `purchase_num`, `total_amount`, `paid_amount`, `remaining_amount`, `resource`, `admin`, `purchase_date`) VALUES
(1, 2269673, 3050, 2000, 1050, 'adel bimo', 'sahi abderrahmen', '2020-03-11'),
(2, 2143661, 6214, 4200, 2014, 'houcine nettoayge', 'houssam nasser', '2020-01-11'),
(3, 69732, 1780, 1500, 280, 'Khalil Chakri', 'sahi abderrahmen', '2020-03-23'),
(4, 94853, 1790, 1000, 790, 'nassim kadour', 'sahi abderrahmen', '2020-03-25'),
(5, 84062, 1250, 1000, 250, 'houssam', 'sahi abderrahmen', '2020-04-08'),
(6, 93222, 790, 790, 0, 'houcine nettoayge', 'sahi abderrahmen', '2020-04-08');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_detail`
--

CREATE TABLE `purchase_detail` (
  `detail_id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `code_bar` varchar(255) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `unit_price` int(11) NOT NULL DEFAULT 0,
  `quantitie` int(11) NOT NULL DEFAULT 0,
  `total_price` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `purchase_detail`
--

INSERT INTO `purchase_detail` (`detail_id`, `purchase_id`, `code_bar`, `prod_id`, `unit_price`, `quantitie`, `total_price`) VALUES
(1, 1, '6130015061933', 9, 54, 20, 1080),
(2, 1, '6132500152973', 28, 99, 10, 990),
(3, 1, '6130015063067', 29, 49, 20, 980),
(4, 2, '6132108100048', 107, 55, 30, 1650),
(5, 2, '6130601004580', 108, 272, 10, 2720),
(6, 2, '6130601004627', 109, 461, 4, 1844),
(7, 3, '6130234000676', 4, 55, 20, 1100),
(8, 3, '6132004000015', 7, 68, 10, 680),
(9, 4, '6130788000016', 8, 63, 10, 630),
(10, 4, '612178000012', 0, 86, 10, 860),
(11, 4, '6121588000010', 0, 15, 20, 300),
(12, 5, '12546325', 0, 110, 10, 1100),
(13, 5, '2030546', 0, 10, 15, 150),
(14, 6, '6130015061131', 25, 49, 10, 490),
(15, 6, '12201547', 0, 15, 20, 300);

-- --------------------------------------------------------

--
-- Table structure for table `refused_detail`
--

CREATE TABLE `refused_detail` (
  `detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `quanti` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `refused_detail`
--

INSERT INTO `refused_detail` (`detail_id`, `order_id`, `quanti`, `price`, `prod_id`) VALUES
(1, 15, 1, 190, 147),
(2, 15, 1, 75, 290),
(3, 15, 2, 240, 83),
(4, 15, 1, 120, 325),
(5, 15, 1, 220, 302),
(6, 15, 2, 170, 285),
(7, 2, 2, 0, 4),
(8, 2, 2, 0, 7),
(9, 2, 1, 160, 246),
(10, 3, 1, 75, 310),
(11, 3, 2, 380, 147),
(12, 3, 1, 150, 171),
(13, 3, 1, 210, 217),
(14, 3, 2, 120, 24),
(15, 3, 1, 360, 33),
(16, 2, 1, 210, 217),
(17, 2, 1, 75, 310),
(18, 2, 1, 140, 325),
(19, 2, 2, 150, 290),
(20, 2, 1, 380, 256),
(21, 2, 1, 190, 147),
(22, 1, 2, 620, 85),
(23, 1, 2, 170, 285),
(24, 1, 1, 100, 124),
(25, 1, 2, 380, 157),
(26, 6, 2, 110, 29),
(27, 6, 1, 140, 325),
(28, 6, 2, 150, 310),
(29, 6, 1, 145, 151),
(30, 6, 2, 150, 289),
(31, 6, 1, 100, 292),
(32, 6, 1, 260, 296),
(33, 6, 1, 260, 114),
(34, 7, 1, 210, 217),
(35, 7, 3, 360, 26),
(36, 7, 1, 200, 90),
(37, 7, 1, 120, 101),
(38, 7, 1, 75, 290),
(39, 7, 1, 145, 307),
(40, 7, 1, 230, 204),
(41, 8, 1, 140, 98),
(42, 8, 1, 280, 131),
(43, 8, 1, 150, 171),
(44, 8, 2, 130, 30),
(45, 8, 2, 380, 146),
(46, 9, 1, 310, 85),
(47, 9, 1, 190, 146),
(48, 9, 3, 360, 26),
(49, 9, 2, 560, 131);

-- --------------------------------------------------------

--
-- Table structure for table `refused_orders`
--

CREATE TABLE `refused_orders` (
  `refuse_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `order_type` varchar(255) NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL,
  `order_code` varchar(255) NOT NULL,
  `client_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `refused_orders`
--

INSERT INTO `refused_orders` (`refuse_id`, `order_id`, `order_type`, `payment_type`, `order_date`, `order_code`, `client_id`, `admin_id`, `total_price`) VALUES
(1, 15, 'Standard', 'A La Livraison', '2020-02-24 10:01:46', '2952680', 1, 1, 1215),
(2, 2, 'Standard', 'A La Livraison', '2019-12-16 09:31:35', '021458102', 1, 1, 1275),
(3, 3, 'Standard', 'A La Livraison', '2020-03-05 09:20:01', '2309904', 1, 1, 1495),
(4, 2, 'Express', 'A La Livraison', '2020-03-05 09:07:37', '1733631', 3, 1, 1445),
(5, 1, 'Standard', 'A La Livraison', '2020-03-05 09:03:11', '2969568', 2, 1, 1470),
(6, 3, 'Standard', 'A La Livraison', '2020-04-04 17:47:26', '2254641', 3, 1, 1515),
(7, 6, 'Standard', 'A La Livraison', '2020-04-14 11:57:00', '2698619', 2, 1, 1540),
(8, 2, 'Express', 'A La Livraison', '2020-04-04 16:40:34', '1676067', 1, 1, 1380),
(9, 14, 'Standard', 'A La Livraison', '2020-04-30 16:00:19', '02434377', 1, 1, 1620);

-- --------------------------------------------------------

--
-- Table structure for table `sells`
--

CREATE TABLE `sells` (
  `sell_id` int(11) NOT NULL,
  `number` int(11) NOT NULL DEFAULT 0,
  `price` int(11) NOT NULL DEFAULT 0,
  `admin` varchar(255) NOT NULL,
  `sell_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `sells`
--

INSERT INTO `sells` (`sell_id`, `number`, `price`, `admin`, `sell_date`) VALUES
(2, 396417, 720, 'sahi abderrahmen', '2020-04-11 17:52:25'),
(3, 157811, 910, 'sahi abderrahmen', '2020-03-11 17:54:10'),
(4, 787998, 1435, 'sahi abderrahmen', '2020-04-11 17:54:29'),
(6, 632391, 240, 'sahi abderrahmen', '2020-04-11 20:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `sell_detail`
--

CREATE TABLE `sell_detail` (
  `detail_id` int(11) NOT NULL,
  `sell_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `sell_detail`
--

INSERT INTO `sell_detail` (`detail_id`, `sell_id`, `prod_id`, `quantite`, `price`) VALUES
(2, 2, 150, 2, 140),
(3, 2, 147, 1, 190),
(4, 2, 164, 1, 195),
(5, 2, 160, 1, 195),
(6, 3, 164, 1, 195),
(7, 3, 159, 1, 230),
(8, 3, 146, 1, 190),
(9, 3, 137, 1, 295),
(10, 4, 164, 1, 195),
(11, 4, 159, 2, 460),
(12, 4, 146, 1, 190),
(13, 4, 137, 2, 590),
(15, 6, 7, 2, 170),
(16, 6, 4, 1, 70);

-- --------------------------------------------------------

--
-- Table structure for table `sources`
--

CREATE TABLE `sources` (
  `source_id` int(11) NOT NULL,
  `source_name` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `depts` int(11) DEFAULT NULL,
  `operations` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `sources`
--

INSERT INTO `sources` (`source_id`, `source_name`, `phone`, `depts`, `operations`, `category`, `brand`) VALUES
(1, 'adel bimo', 774226598, 1050, 1, 'biscuiterie', 'bimo'),
(2, 'houcine nettoayge', 540223698, 2014, 2, 'drogerie', 'force'),
(3, 'nassim kadour', 540121354, 790, 1, 'inconnu', 'inconnu'),
(4, 'hakim kherra', 777141275, 0, 0, 'Boisson', 'inconnu'),
(5, 'nedjmou allal', 772881489, 0, 0, 'Yaourt', 'soumam'),
(6, 'houssam', 0, 250, 1, 'inconnu', 'inconnu');

-- --------------------------------------------------------

--
-- Table structure for table `temp_detail`
--

CREATE TABLE `temp_detail` (
  `detail_id` int(11) NOT NULL,
  `detail_father` int(11) NOT NULL,
  `detail_prod` int(11) NOT NULL,
  `detail_quanti` int(11) NOT NULL DEFAULT 0,
  `total_price` int(11) NOT NULL,
  `detail_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `temp_detail`
--

INSERT INTO `temp_detail` (`detail_id`, `detail_father`, `detail_prod`, `detail_quanti`, `total_price`, `detail_date`) VALUES
(2, 1, 83, 2, 240, '2021-07-31 13:37:38'),
(3, 1, 98, 1, 140, '2021-07-31 14:19:06'),
(4, 2, 29, 1, 55, '2021-07-31 17:32:52');

-- --------------------------------------------------------

--
-- Table structure for table `temp_order`
--

CREATE TABLE `temp_order` (
  `temp_id` int(11) NOT NULL,
  `temp_name` varchar(255) NOT NULL,
  `temp_type` varchar(255) NOT NULL,
  `temp_client` varchar(255) NOT NULL DEFAULT '0',
  `temp_admin` int(11) NOT NULL DEFAULT 0,
  `temp_price` int(11) NOT NULL,
  `creat_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `temp_order`
--

INSERT INTO `temp_order` (`temp_id`, `temp_name`, `temp_type`, `temp_client`, `temp_admin`, `temp_price`, `creat_date`) VALUES
(1, 'Command', 'Command', '22-v', 0, 380, '2021-07-31'),
(2, 'Command', 'Command', '1', 0, 55, '2021-07-31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `phone_num` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `date_birth` date NOT NULL,
  `adress` varchar(250) NOT NULL,
  `date_of_join` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `num_orders` int(11) NOT NULL DEFAULT 0,
  `num_cmt` int(11) NOT NULL,
  `num_msg` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `user_pass`, `phone_num`, `fname`, `lname`, `date_birth`, `adress`, `date_of_join`, `status`, `num_orders`, `num_cmt`, `num_msg`) VALUES
(1, 'sahimasssi@gmail.com', '6fbdcc318f0fd02592666e08e2145400', 777585232, 'massi', 'Sahi', '1994-09-15', 'cfpa bel-air setif algerie ', '2019-11-07', 1, 6, 0, 0),
(2, 'khaled@gmail.com', 'dcf389b7d749f66d31edba4d7e3a3af3', 546982315, 'khaled', 'jaafr', '1992-05-23', 'city 500 logment batiment 5 port 349 setif', '2020-03-03', 2, 0, 0, 0),
(3, 'rahim@gmail.com', 'c4b2150644e5f5a61c80285b5a7cde65', 666689453, 'rahim', 'nadhri', '1975-01-01', 'city 600 log batiment 15 port 155', '2020-03-01', 1, 1, 0, 0),
(4, 'nassimo@gmail.com', '70e58144580cecfb82a50666a62fc713', 540219236, 'nassim', 'Prénom', '0000-00-00', 'CFPA bel-air', '2020-03-15', 1, 0, 0, 0),
(5, 'zakaria@gmail.com', '69d11505fcfee115e5b6b383adbeb399', 554122396, 'zaki', 'Prénom', '0000-00-00', 'cfpa city bel-air setif', '2020-04-14', 0, 0, 0, 0),
(6, 'chouaib@gmail.com', '708eb6102e40ab53622a6a6e0e61b528', 665122458, 'chouaib', 'Prénom', '0000-00-00', 'city hachemmy 3eme tranch setif', '2020-04-14', 0, 0, 0, 0),
(7, 'chahino@gmail.com', 'ecc1c7240760b5c72d3cb9af925bfa87', 778456233, 'chahine', 'Prénom', '0000-00-00', 'city maabouda rue drrani hamid bt 6-B', '2020-04-28', 0, 0, 0, 0),
(9, 'lameche.tarek@gmail.com', '0c7540eb7e65b553ec1ba6b20de79608', 561694994, 'Œufs et Dioul', 'Prénom', '0000-00-00', 'DELY BRAHIM', '2020-05-09', 0, 0, 0, 0),
(10, 'hammouabbache@gmail.com', '997a7fe98a1daef1058776d5637e0bfd', 66849786, 'Abbachehammou', 'Prénom', '0000-00-00', 'Cité latali rabah 130 log n=109 Bel-Air Sétif ', '2020-05-20', 0, 0, 0, 0),
(11, 'raid@gmail.com', 'f9dcf4c14446174c19ab93e3e3a6454d', 2147483647, 'raid', 'Prénom', '0000-00-00', 'khalfoun setif', '2020-09-02', 0, 0, 0, 0),
(12, 'karimor@gmail.com', 'f050a108ccb0aeeaf705a0c28fe8892e', 799190575, 'karim', 'Prénom', '0000-00-00', 'batna city logisto garnier block c port49', '2021-07-31', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `visiturs`
--

CREATE TABLE `visiturs` (
  `visitur_id` int(11) NOT NULL,
  `visitur_ip` varchar(255) NOT NULL DEFAULT '0',
  `visit_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `visiturs`
--

INSERT INTO `visiturs` (`visitur_id`, `visitur_ip`, `visit_date`) VALUES
(22, '2', '2021-07-31'),
(23, '2', '2021-07-31');

-- --------------------------------------------------------

--
-- Table structure for table `wish_list`
--

CREATE TABLE `wish_list` (
  `list_id` int(11) NOT NULL,
  `list_name` varchar(255) NOT NULL,
  `list_client` int(11) NOT NULL,
  `list_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `wish_list`
--

INSERT INTO `wish_list` (`list_id`, `list_name`, `list_client`, `list_date`) VALUES
(1, 'Enregistre', 1, '2020-02-11'),
(2, 'Enregistre', 0, '2020-03-28'),
(3, 'Enregistre', 5, '2020-04-17'),
(4, 'Enregistre', 40, '2020-04-28'),
(5, 'Enregistre', 81, '2020-04-28'),
(6, 'Enregistre', 326, '2020-05-07'),
(7, 'Enregistre', 331, '2020-05-08'),
(8, 'Enregistre', 146, '2020-05-12'),
(9, 'Enregistre', 555, '2020-05-16'),
(10, '', 761, '2020-07-31'),
(11, '', 777, '2020-08-26'),
(12, '', 781, '2020-09-02'),
(13, '', 1621, '2020-11-30'),
(14, '', 1641, '2020-12-21'),
(15, '', 1647, '2020-12-30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `lay_out`
--
ALTER TABLE `lay_out`
  ADD PRIMARY KEY (`lay_id`);

--
-- Indexes for table `list_prods`
--
ALTER TABLE `list_prods`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `order_detaile`
--
ALTER TABLE `order_detaile`
  ADD PRIMARY KEY (`detaile_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `prod_id` (`prod_id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`partner_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`prod_id`),
  ADD KEY `prod_cat` (`prod_cat`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`purchase_id`);

--
-- Indexes for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `refused_detail`
--
ALTER TABLE `refused_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `refused_orders`
--
ALTER TABLE `refused_orders`
  ADD PRIMARY KEY (`refuse_id`);

--
-- Indexes for table `sells`
--
ALTER TABLE `sells`
  ADD PRIMARY KEY (`sell_id`);

--
-- Indexes for table `sell_detail`
--
ALTER TABLE `sell_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `sources`
--
ALTER TABLE `sources`
  ADD PRIMARY KEY (`source_id`);

--
-- Indexes for table `temp_detail`
--
ALTER TABLE `temp_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `temp_order`
--
ALTER TABLE `temp_order`
  ADD PRIMARY KEY (`temp_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `visiturs`
--
ALTER TABLE `visiturs`
  ADD PRIMARY KEY (`visitur_id`);

--
-- Indexes for table `wish_list`
--
ALTER TABLE `wish_list`
  ADD PRIMARY KEY (`list_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `lay_out`
--
ALTER TABLE `lay_out`
  MODIFY `lay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `list_prods`
--
ALTER TABLE `list_prods`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_detaile`
--
ALTER TABLE `order_detaile`
  MODIFY `detaile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `partner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=334;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `refused_detail`
--
ALTER TABLE `refused_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `refused_orders`
--
ALTER TABLE `refused_orders`
  MODIFY `refuse_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sells`
--
ALTER TABLE `sells`
  MODIFY `sell_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sell_detail`
--
ALTER TABLE `sell_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sources`
--
ALTER TABLE `sources`
  MODIFY `source_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `temp_detail`
--
ALTER TABLE `temp_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `temp_order`
--
ALTER TABLE `temp_order`
  MODIFY `temp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `visiturs`
--
ALTER TABLE `visiturs`
  MODIFY `visitur_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `wish_list`
--
ALTER TABLE `wish_list`
  MODIFY `list_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
