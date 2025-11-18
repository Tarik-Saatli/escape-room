-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Gegenereerd op: 27 mrt 2025 om 09:08
-- Serverversie: 8.3.0
-- PHP-versie: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `escape-room-test`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `question`
--

DROP TABLE IF EXISTS `question`;
CREATE TABLE IF NOT EXISTS `question` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` varchar(100) NOT NULL,
  `roomid` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Gegevens worden geëxporteerd voor tabel `question`
--

INSERT INTO `question` (`id`, `question`, `answer`, `roomid`) VALUES
(1, 'Een piraat vier kompassen. Maar drie ervan waren betoverd en wezen de\r\nverkeerde kant op.\r\nKompas 1 wees altijd naar het westen.\r\nKompas 2 wees altijd naar het zuiden.\r\nKompas 3 wees altijd naar het oosten.\r\nKompas 4 wees altijd naar het noorden.', '4', 1),
(2, 'Ik ben een kaart die schatten toont,\r\nmaar geen schat kun je vinden zonder mij.\r\nIk ben vol geheimen en mysteries,\r\nmaar vaak ben ik lastig te lezen.\r\nWat ben ik?', 'schatkaart', 1),
(3, 'Ik ben vol met goud en juwelen,\r\nmaar ik ben niet altijd te vinden.\r\nIk word gezocht door piraten en avonturiers,\r\nwat ben ik?', 'schatkist', 1),
(9, ' 45 ÷ 5 + 6 =', '14', 2),
(10, '7 x 6 - 8 =', '34', 2),
(11, '30 + 20 ÷ 2 =', '40', 2);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `questions_room_one`
--

DROP TABLE IF EXISTS `questions_room_one`;
CREATE TABLE IF NOT EXISTS `questions_room_one` (
  `answer` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Gegevens worden geëxporteerd voor tabel `questions_room_one`
--

INSERT INTO `questions_room_one` (`answer`) VALUES
('4'),
('schatkaart'),
('schatkist');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
