
-- Kullanici Tablosu
CREATE TABLE Kullanici (
    kullaniciID INT PRIMARY KEY,
    ad VARCHAR(50),
    soyad VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    sifreHash VARCHAR(255),
    kullaniciTipi VARCHAR(20),
    kayitTarihi DATETIME,
    dilTercihi VARCHAR(5),
    profilFotografiURL VARCHAR(255),
    aktifMi BOOLEAN,
    sonGirisTarihi DATETIME
);

-- UyelikPaketi Tablosu
CREATE TABLE UyelikPaketi (
    paketID INT PRIMARY KEY,
    ad VARCHAR(100),
    aciklama TEXT,
    fiyat DECIMAL(10,2),
    sureGun INT,
    ozellikler TEXT
);

-- KullaniciUyelik Tablosu
CREATE TABLE KullaniciUyelik (
    kullaniciUyelikID INT PRIMARY KEY,
    kullaniciID INT,
    paketID INT,
    baslangicTarihi DATETIME,
    bitisTarihi DATETIME,
    aktifMi BOOLEAN,
    FOREIGN KEY (kullaniciID) REFERENCES Kullanici(kullaniciID),
    FOREIGN KEY (paketID) REFERENCES UyelikPaketi(paketID)
);

-- Konum Tablosu
CREATE TABLE Konum (
    konumID INT PRIMARY KEY,
    sehir VARCHAR(100),
    ilce VARCHAR(100),
    mahalle VARCHAR(100),
    adresDetay TEXT,
    enlem DECIMAL(9,6),
    boylam DECIMAL(9,6)
);

-- KullaniciKonum Tablosu
CREATE TABLE KullaniciKonum (
    kullaniciKonumID INT PRIMARY KEY,
    kullaniciID INT,
    konumID INT,
    kayitTarihi DATETIME,
    FOREIGN KEY (kullaniciID) REFERENCES Kullanici(kullaniciID),
    FOREIGN KEY (konumID) REFERENCES Konum(konumID)
);

-- Bildirim Tablosu
CREATE TABLE Bildirim (
    bildirimID INT PRIMARY KEY,
    kullaniciID INT,
    mesaj TEXT,
    tarih DATETIME,
    okundu BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (kullaniciID) REFERENCES Kullanici(kullaniciID)
);

-- Favori Tablosu
CREATE TABLE Favori (
    favoriID INT PRIMARY KEY,
    kullaniciID INT,
    hedefID INT,
    hedefTipi VARCHAR(50),
    eklenmeTarihi DATETIME,
    FOREIGN KEY (kullaniciID) REFERENCES Kullanici(kullaniciID)
);

-- GeriBildirim Tablosu
CREATE TABLE GeriBildirim (
    geriBildirimID INT PRIMARY KEY,
    kullaniciID INT,
    mesaj TEXT,
    tarih DATETIME,
    yanit TEXT,
    FOREIGN KEY (kullaniciID) REFERENCES Kullanici(kullaniciID)
);
