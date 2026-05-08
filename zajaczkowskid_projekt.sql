-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Czas generowania: 21 Lis 2021, 22:08
-- Wersja serwera: 10.4.21-MariaDB
-- Wersja PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `zajaczkowskid_projekt`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `articles`
--

CREATE TABLE `articles` (
  `id_a` int(11) NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_polish_ci DEFAULT NULL,
  `article` mediumtext COLLATE utf8mb4_polish_ci DEFAULT NULL,
  `create_date` datetime NOT NULL DEFAULT current_timestamp(),
  `id_user` varchar(1000) COLLATE utf8mb4_polish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Zrzut danych tabeli `articles`
--

INSERT INTO `articles` (`id_a`, `title`, `article`, `create_date`, `id_user`) VALUES
(94, 'Czy to koniec Arcane?', '<p>Z dniem wczorajszym na światło dzienne wyszły trzy ostatnie odcinki pierwszego sezonu Arcane. Finałowy z nich może być dla nas zapowiedzią że tw&oacute;rcy Rito Games nie osiadną na laurach i już w niedalekiej przyszłości doczekamy się drugiego sezonu. Czy pojawią się nowe postacie, a może będzie to kontynuacja historii ?&nbsp;</p> ', '2021-11-21 21:11:08', '1'),
(95, 'Nowe top 1 na Netflix !?', '<p>Arcane oficjalnie przebiło serial \"Squid games\" i aktualnie to ono kr&oacute;luje na pierwszym miejscu. W tym miejscu trzeba przypomnieć że to właśnie serial koreańskiej produkcji jeszcze niespełna 2 miesiące temu miał swoją premiere i podobnie do Arcana momentalnie przegonił wszystkie inne tytuły.&nbsp;&nbsp;</p>', '2021-11-21 22:02:55', '1'),
(96, 'Czy Vander z Arcane to tak naprawdę Warwick z League of Legends? Szczegółowa analiza', '<p>Z każdym kolejnym odcinkiem powstają coraz to nowsze teorie na temat postaci z serialu i ich nawiązania do League of Legends. Jedną z nich jest teoria że Vander to w rzeczywistości Warwick. Jest na to wiele dowod&oacute;w kt&oacute;re to możemy znaleźć czyając lora Warwicka jak i przysłuchując się uważnie wypowiedzi bohater&oacute;w w grze.</p> ', '2021-11-21 21:38:42', '1');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `name` varchar(30) COLLATE utf8mb4_polish_ci NOT NULL,
  `login` varchar(20) COLLATE utf8mb4_polish_ci NOT NULL,
  `password` varchar(1000) COLLATE utf8mb4_polish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Zrzut danych tabeli `users`
--

INSERT INTO `users` (`id_user`, `name`, `login`, `password`) VALUES

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id_a`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT dla zrzuconych tabel
--

--
-- AUTO_INCREMENT dla tabeli `articles`
--
ALTER TABLE `articles`
  MODIFY `id_a` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT dla tabeli `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
