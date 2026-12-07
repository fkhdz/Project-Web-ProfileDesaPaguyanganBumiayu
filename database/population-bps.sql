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
