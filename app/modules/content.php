<?php
declare(strict_types=1);

const DESTINATION_CATEGORIES = [
    'alam' => 'Alam',
    'budaya' => 'Edukasi / Budaya',
    'lokal' => 'Kuliner / Lokal',
];

function homePage(): void
{
    $profile = query('SELECT * FROM village_profile WHERE id = 1')->fetch();
    $destinations = query('SELECT * FROM destinations WHERE featured > 0 ORDER BY featured, id LIMIT 3')->fetchAll();
    render('home', ['title' => 'Profil dan layanan desa', 'profile' => $profile, 'destinations' => $destinations]);
}

function destinationsPage(): void
{
    $category = validChoice(input($_GET, 'kategori'), DESTINATION_CATEGORIES);
    $search = mb_substr(input($_GET, 'q'), 0, 100);
    $destinations = query(
        "SELECT * FROM destinations WHERE (? = '' OR category = ?) AND name LIKE ? ESCAPE '!'
         ORDER BY CASE WHEN featured = 0 THEN 999 ELSE featured END, name",
        [$category, $category, containsPattern($search)]
    )->fetchAll();
    render('destinations', compact('destinations', 'category', 'search') + ['title' => 'Wisata Desa Paguyangan']);
}

function destinationPage(): void
{
    $destination = query('SELECT * FROM destinations WHERE slug = ?', [mb_substr(input($_GET, 'slug'), 0, 100)])->fetch();
    if (!$destination) {
        notFound();
    }
    render('destination', ['title' => $destination['name'], 'destination' => $destination]);
}
