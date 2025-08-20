-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 18 Ara 2024, 13:06:05
-- Sunucu sürümü: 10.4.25-MariaDB
-- PHP Sürümü: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `mezunogrenciisveren`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `aktifogrenci`
--

CREATE TABLE `aktifogrenci` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `eposta` varchar(255) NOT NULL,
  `telefon` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `durum` enum('1','0') NOT NULL DEFAULT '1',
  `kayittarihi` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aciklama` text NOT NULL,
  `numara` varchar(100) NOT NULL,
  `bolumID` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `etkinlikler`
--

CREATE TABLE `etkinlikler` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `aciklama` text NOT NULL,
  `durum` enum('1','0') NOT NULL DEFAULT '1',
  `donem` varchar(100) NOT NULL,
  `egitmenID` int(10) UNSIGNED NOT NULL,
  `bolumdersID` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `isilanlari`
--

CREATE TABLE `isilanlari` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `durum` enum('0','1') NOT NULL DEFAULT '1',
  `aciklama` text NOT NULL,
  `donem` varchar(100) NOT NULL,
  `bolumID` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `isveren`
--

CREATE TABLE `isveren` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(100) NOT NULL,
  `durum` enum('0','1') NOT NULL DEFAULT '1',
  `aciklama` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `isveren`
--

INSERT INTO `isveren` (`ID`, `baslik`, `durum`, `aciklama`) VALUES
(1, 'LOGO YAZILIM ŞİRKETİ', '1', ''),
(2, 'TRENDYOL YAZILIM ŞİRKETİ A.Ş.', '1', ''),
(3, 'APPLE INC. TÜRKİYE A.Ş. L.T.D', '1', '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mezunogrenci`
--

CREATE TABLE `mezunogrenci` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `eposta` varchar(255) NOT NULL,
  `telefon` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `durum` enum('1','0') NOT NULL DEFAULT '1',
  `kayittarihi` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `bolumID` int(10) UNSIGNED NOT NULL,
  `aciklama` text NOT NULL,
  `sicilno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yonetici`
--

CREATE TABLE `yonetici` (
  `ID` int(10) UNSIGNED NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `eposta` varchar(255) NOT NULL,
  `telefon` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `durum` enum('1','0') NOT NULL DEFAULT '1',
  `kayittarihi` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `yonetici`
--

INSERT INTO `yonetici` (`ID`, `baslik`, `eposta`, `telefon`, `sifre`, `durum`, `kayittarihi`) VALUES
(1, 'alperen sarıçayır', '20232805001@ogr.akdeniz.edu.tr', '', '123456', '1', '2024-12-18 11:56:59');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `aktifogrenci`
--
ALTER TABLE `aktifogrenci`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `bolumID` (`bolumID`);

--
-- Tablo için indeksler `etkinlikler`
--
ALTER TABLE `etkinlikler`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `egitmenID` (`egitmenID`),
  ADD KEY `bolumdersID` (`bolumdersID`);

--
-- Tablo için indeksler `isilanlari`
--
ALTER TABLE `isilanlari`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `bolumID` (`bolumID`);

--
-- Tablo için indeksler `isveren`
--
ALTER TABLE `isveren`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `İş İlanı Ekle` (`ID`);

--
-- Tablo için indeksler `mezunogrenci`
--
ALTER TABLE `mezunogrenci`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `bolumID` (`bolumID`);

--
-- Tablo için indeksler `yonetici`
--
ALTER TABLE `yonetici`
  ADD PRIMARY KEY (`ID`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `aktifogrenci`
--
ALTER TABLE `aktifogrenci`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `etkinlikler`
--
ALTER TABLE `etkinlikler`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `isilanlari`
--
ALTER TABLE `isilanlari`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `isveren`
--
ALTER TABLE `isveren`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `mezunogrenci`
--
ALTER TABLE `mezunogrenci`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yonetici`
--
ALTER TABLE `yonetici`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `aktifogrenci`
--
ALTER TABLE `aktifogrenci`
  ADD CONSTRAINT `aktifogrenci_ibfk_1` FOREIGN KEY (`bolumID`) REFERENCES `isveren` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `etkinlikler`
--
ALTER TABLE `etkinlikler`
  ADD CONSTRAINT `etkinlikler_ibfk_1` FOREIGN KEY (`egitmenID`) REFERENCES `isilanlari` (`ID`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `etkinlikler_ibfk_2` FOREIGN KEY (`bolumdersID`) REFERENCES `isilanlari` (`ID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Tablo kısıtlamaları `isilanlari`
--
ALTER TABLE `isilanlari`
  ADD CONSTRAINT `isilanlari_ibfk_1` FOREIGN KEY (`bolumID`) REFERENCES `isveren` (`ID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Tablo kısıtlamaları `mezunogrenci`
--
ALTER TABLE `mezunogrenci`
  ADD CONSTRAINT `mezunogrenci_ibfk_1` FOREIGN KEY (`bolumID`) REFERENCES `isveren` (`ID`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
