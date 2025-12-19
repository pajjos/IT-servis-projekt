-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Počítač: 127.0.0.1:3306
-- Vytvořeno: Pát 19. pro 2025, 17:52
-- Verze serveru: 8.2.0
-- Verze PHP: 8.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databáze: `it_servis`
--

-- --------------------------------------------------------

--
-- Struktura tabulky `servis`
--

CREATE TABLE `servis` (
  `id` int NOT NULL,
  `zakaznik_id` int UNSIGNED NOT NULL,
  `zarizeni` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `popis_zavady` text CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `stav` enum('Prijato','Diagnostika','Ceka_na_dil','Hotovo','Vydano') CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci DEFAULT 'Prijato',
  `cena` decimal(10,2) DEFAULT NULL,
  `datum_prijeti` datetime DEFAULT CURRENT_TIMESTAMP,
  `datum_vyrizeni` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `servis`
--

INSERT INTO `servis` (`id`, `zakaznik_id`, `zarizeni`, `popis_zavady`, `stav`, `cena`, `datum_prijeti`, `datum_vyrizeni`) VALUES
(1, 1, 'Notebook HP', 'Nejde zapnout, černá obrazovka.', 'Hotovo', 1500.00, '2025-12-15 16:25:56', '2025-12-19 18:04:21'),
(2, 3, 'Stolní PC', 'nenačítá se Windows', 'Diagnostika', 0.00, '2025-12-18 15:16:12', NULL),
(3, 6, 'Notebook ASUS', 'Problém s baterií, vybíjí se rychle', 'Prijato', NULL, '2025-12-19 18:00:51', NULL),
(4, 1, 'Iphone 16', 'Seká se, vše se načítá pomalu', 'Prijato', 0.00, '2025-12-19 18:02:11', NULL),
(5, 5, 'Stolní PC', 'Špatný chladič procesoru', 'Ceka_na_dil', 700.00, '2025-12-19 18:03:21', NULL);

-- --------------------------------------------------------

--
-- Struktura tabulky `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$top8VnDYH8HTtKLTnZ8PHO4omcVXlEBL04.sFgzSEp1L8nZgFBRWC', '2025-12-15 16:04:04'),
(2, 'kolega', '$2y$10$/bgbreMhXKnztG2T/uhQkuWOgQn0MJzHPVHXfzPtTWVoD8Grri8fu', '2025-12-19 18:50:06');

-- --------------------------------------------------------

--
-- Struktura tabulky `zakaznici`
--

CREATE TABLE `zakaznici` (
  `id` int UNSIGNED NOT NULL,
  `jmeno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `prijmeni` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `telefon` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci DEFAULT NULL,
  `ulice` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `mesto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL,
  `psc` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

--
-- Vypisuji data pro tabulku `zakaznici`
--

INSERT INTO `zakaznici` (`id`, `jmeno`, `prijmeni`, `telefon`, `email`, `ulice`, `mesto`, `psc`) VALUES
(1, 'Karel', 'Novák', '123456', 'knovak@gmail.com', 'Zlínská 99', 'Zlín', 99901),
(3, 'Jan', 'Nový', '777555333', 'jnovy@novy.cz', 'Smíchov 33', 'Praha', 12345),
(4, 'Zdeněk', 'Malý', '656656656', 'zdendam@seznam.cz', '', 'Ostrava', 0),
(5, 'Vojtěch', 'Konečný', '', '', '', 'Olomouc', 0),
(6, 'Lukáš', 'Zlínský', '678987654', 'lukaszlin@post.cz', 'Baťova 333', 'Zlín', 77700);

--
-- Indexy pro exportované tabulky
--

--
-- Indexy pro tabulku `servis`
--
ALTER TABLE `servis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zakaznik_id` (`zakaznik_id`);

--
-- Indexy pro tabulku `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexy pro tabulku `zakaznici`
--
ALTER TABLE `zakaznici`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pro tabulky
--

--
-- AUTO_INCREMENT pro tabulku `servis`
--
ALTER TABLE `servis`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pro tabulku `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pro tabulku `zakaznici`
--
ALTER TABLE `zakaznici`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Omezení pro exportované tabulky
--

--
-- Omezení pro tabulku `servis`
--
ALTER TABLE `servis`
  ADD CONSTRAINT `fk_zakaznik` FOREIGN KEY (`zakaznik_id`) REFERENCES `zakaznici` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
