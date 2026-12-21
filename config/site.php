<?php

/* Fixed lists the public site uses: categories, activities, kinds of stay, icons.
   The labels are English keys, translated through lang/*.json (and the admin "UI texts"). */

$ico = fn ($d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';

return [
    // Google Search Console ownership check (meta tag); GOOGLE_SITE_VERIFICATION in .env overrides it
    'google_verification' => env('GOOGLE_SITE_VERIFICATION', 'RNuvRq5pViMxxZsmxvX3PZ7bZQYzWdSfsKFrFjnRD6M'),

    // tag on a tour card (first category of the tour)
    'categories' => [
        'top' => 'Top Tour',
        'signature' => 'Signature Tours',
        'central' => 'Central Mongolia',
        'north' => 'Northern Mongolia',
        'south' => 'Southern Mongolia & Gobi',
        'east' => 'Eastern Mongolia',
        'west' => 'Western Mongolia',
        'city' => 'City VIP Tour',
    ],
    // filter chips on /tours
    'chips' => [
        'all' => 'All tours', 'top' => 'Top Tours', 'signature' => 'Signature Tours', 'central' => 'Central Mongolia',
        'north' => 'Northern Mongolia', 'south' => 'Southern Mongolia & Gobi', 'east' => 'Eastern Mongolia',
        'west' => 'Western Mongolia', 'city' => 'City VIP Tour',
    ],
    'regions' => ['central', 'north', 'south', 'east', 'west'],
    // photo of each region in the "Destinations" menu
    'region_images' => [
        'central' => '/assets/img/travels/5uobQEGPK9Xn3vcVe9GA1F10AJs9dyIQvvYdQ0tz.jpg',
        'north' => '/assets/img/travels/IbJlr2RIz4NWvMsS4UBSrdBY65lW1e5HyNdjR5w8.jpg',
        'south' => '/assets/img/travels/1ctCk2CBTp0wHMslI1IZ3K47N4VZwTjTcnImWqtS.jpg',
        'east' => '/assets/img/travels/xwXXsh6VMfAlMy2GTO9ow2KfXrEV5z2OQ6KCz25u.jpg',
        'west' => '/assets/img/travels/utoXQ7heRpgS6dxdV5fPUmaZznBAOofKJkV3vbhF.jpg',
    ],
    // activity key => [label, icon]
    'activities' => [
        'naadam' => ['Naadam festival', 'flag'], 'eagle' => ['Eagle Festival', 'bird'], 'ice' => ['Ice Festival', 'snow'],
        'city' => ['City tour', 'city'], 'monastery' => ['Monastery visits', 'temple'], 'museum' => ['Museum visits', 'museum'],
        'folklore' => ['Folklore performance', 'music'], 'hiking' => ['Hiking', 'mountain'], 'horse' => ['Horse riding', 'paw'],
        'camel' => ['Camel riding', 'paw'], 'nomads' => ['Visiting nomadic families', 'ger'],
        'reindeer' => ['Visiting reindeer herders', 'ger'], 'wildlife' => ['Wildlife watching', 'paw'],
        'birds' => ['Birdwatching', 'bird'], 'hotsprings' => ['Hot springs', 'waves'], 'swim' => ['Swimming', 'waves'],
        'boat' => ['Boat trips', 'boat'], 'photo' => ['Photography', 'camera'], 'skate' => ['Ice skating', 'snow'],
        'sled' => ['Dog sledding', 'snow'],
    ],
    // kind of stay on a tour => the "Where to stay" page that describes it
    'stays' => [
        'ger' => 'ger-camp', 'nomadic' => 'nomadic-family-stay', 'tent' => 'tent-camping',
        'guest' => 'guest-house', 'hotel' => 'hotels',
    ],
    // short line under each signature tour on the home page (English key; other tours use their summary)
    'signature_blurbs' => [
        'eagle-festival-trip' => 'Meet the eagle hunters of western Mongolia and watch them compete.',
        'land-of-the-tsaatans' => 'An excursion to the reindeer herders of the northern taiga.',
        'ice-festival-trip' => 'Winter on a frozen lake — the quiet, bright side of Mongolia.',
        'bayan-khangai-eco-tour' => 'Slow travel through green Khangai country, close to the land.',
    ],
    // the tour linked from the photo beside "Tell us your dates"
    'split_tour' => 'eagle-festival-trip',
    // one name for places the tours spell in more than one way (destination filter)
    'place_alias' => [
        'Lake Khuvsgul' => 'Khovsgol Lake', 'Lake Khovsgol' => 'Khovsgol Lake', 'Khuvsgul Lake' => 'Khovsgol Lake',
        'Khövsgöl Lake' => 'Khovsgol Lake', 'Lake Khövsgöl' => 'Khovsgol Lake', 'Khongor Sand Dunes' => 'Khongoriin Els',
        'Ongii Monastery' => 'Ongi Monastery', 'Baga Gazriin Chuluu' => 'Baga Gazariin Chuluu', 'Shine Ider' => 'Shine-Ider',
        'Urantogoo' => 'Uran Togoo Volcano', 'Dadal Sum' => 'Dadal', 'Batshireet Sum' => 'Batshireet', 'Khalkh Gol Sum' => 'Khalkhin Gol',
    ],
    'icons' => [
        'clock' => $ico('<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'),
        'price' => $ico('<path d="M3.5 12.5 12 4h7.5v7.5L11 20z"/><circle cx="15.5" cy="8.5" r="1.3"/>'),
        'pin' => $ico('<path d="M12 21s6.5-5.6 6.5-11A6.5 6.5 0 0 0 5.5 10c0 5.4 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.4"/>'),
        'bed' => $ico('<path d="M3 18v-7.500a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2V18M3 15h18M7 8.500V6.500h10v2"/>'),
        'flag' => $ico('<path d="M5 21V4M5 4.500c4-2 6 2 10 0 1.5-.7 3-.6 4 0v8c-1-.6-2.5-.7-4 0-4 2-6-2-10 0"/>'),
        'city' => $ico('<path d="M4 20V9l6-3v14M10 20V4l8 3.500V20M3 20h18M13.5 10h1.500M13.5 13.500h1.500M13.5 17h1.5"/>'),
        'temple' => $ico('<path d="M3 9.5 12 4l9 5.500M5 9.500h14M6 20v-7M18 20v-7M4 13h16M10 20v-4h4v4M3 20h18"/>'),
        'museum' => $ico('<path d="M3 9 12 4l9 5v1.500H3zM6 10.500V17M10 10.500V17M14 10.500V17M18 10.500V17M3 20h18M4 17h16"/>'),
        'music' => $ico('<path d="M9 18V6l10-2v11.5"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="15.5" r="2.5"/>'),
        'mountain' => $ico('<path d="M2.5 19 9 7l4 7 2.5-3.500L21.5 19z"/><path d="M7.2 10.5 9 12l1.8-1.5"/>'),
        'paw' => $ico('<ellipse cx="12" cy="15.5" rx="4" ry="3.2"/><circle cx="6.5" cy="11" r="1.6"/><circle cx="17.5" cy="11" r="1.6"/><circle cx="9.5" cy="7" r="1.6"/><circle cx="14.5" cy="7" r="1.6"/>'),
        'ger' => $ico('<path d="M3 20v-6.500L12 7l9 6.500V20zM3 13.500h18M10 20v-4h4v4M12 7V4"/>'),
        'bird' => $ico('<path d="M3 13c3-5 7-6 10-4l5-3-1.5 5c1.5 3-1 7-6.5 7H7l-2 2v-3.500C3.5 15.5 3 14.5 3 13z"/><circle cx="14.5" cy="10" r=".6"/>'),
        'waves' => $ico('<path d="M3 9c2-2 4-2 6 0s4 2 6 0 4-2 6 0M3 14c2-2 4-2 6 0s4 2 6 0 4-2 6 0M3 19c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/>'),
        'boat' => $ico('<path d="M3 14h18l-2.5 5h-13zM12 14V4l6 7.500H12M3 21.500c2-1.5 4-1.5 6 0s4 1.5 6 0 4-1.5 6 0"/>'),
        'camera' => $ico('<path d="M4 8h3.500l1.5-2.500h6L16.5 8H20a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.2" r="3.4"/>'),
        'snow' => $ico('<path d="M12 3v18M4.2 7.500l15.6 9M19.8 7.500l-15.6 9M9.5 4.5 12 7l2.5-2.500M9.5 19.5 12 17l2.5 2.5"/>'),
        'phone' => $ico('<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>'),
        'whatsapp' => $ico('<path d="M3.500 20.500l1.300-4.200A8.500 8.500 0 1 1 8 19.500l-4.500 1z"/>'),
        'mail' => $ico('<path d="M3.5 6.500h17v11h-17zM3.5 7l8.5 6.500L20.5 7"/>'),
        'arrow' => '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>',
        'clock_s' => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.2"/><path d="M8 4.5V8l2.3 1.5" stroke-linecap="round"/></svg>',
    ],
];
