CREATE TABLE IF NOT EXISTS official_population (
    data_year SMALLINT UNSIGNED PRIMARY KEY,
    male INT UNSIGNED NOT NULL,
    female INT UNSIGNED NOT NULL,
    density_per_km2 INT UNSIGNED NOT NULL,
    rt_total SMALLINT UNSIGNED NOT NULL,
    rw_total SMALLINT UNSIGNED NOT NULL,
    publication_title VARCHAR(160) NOT NULL,
    publication_url VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO official_population
    (data_year, male, female, density_per_km2, rt_total, rw_total, publication_title, publication_url)
VALUES
    (2025, 2997, 2927, 2015, 26, 5, 'Kecamatan Paguyangan Dalam Angka 2026',
     'https://brebeskab.bps.go.id/id/publication/2026/09/28/2c56a4bf439bbd088d3c449e/kecamatan-paguyangan-dalam-angka-2026.html')
ON DUPLICATE KEY UPDATE data_year = data_year;

CREATE TABLE IF NOT EXISTS official_village_population (
    data_year SMALLINT UNSIGNED NOT NULL,
    village_name VARCHAR(80) NOT NULL,
    residents INT UNSIGNED NOT NULL,
    PRIMARY KEY (data_year, village_name),
    FOREIGN KEY (data_year) REFERENCES official_population (data_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- BPS Kabupaten Brebes, Tabel 3.1, hlm. 27. Paguyangan dibaca dari official_population.
INSERT INTO official_village_population (data_year, village_name, residents)
VALUES
    (2025, 'Kedungoleng', 10908),
    (2025, 'Winduaji', 17979),
    (2025, 'Wanartirta', 13798),
    (2025, 'Pakujati', 5922),
    (2025, 'Taraban', 13198),
    (2025, 'Pagojengan', 8289),
    (2025, 'Kretek', 9816),
    (2025, 'Ragatunjung', 10935),
    (2025, 'Cilibur', 11566),
    (2025, 'Cipetung', 2070),
    (2025, 'Pandansari', 9308)
ON DUPLICATE KEY UPDATE residents = residents;
