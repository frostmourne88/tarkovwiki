<?php
function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' <span class="price-rub">₽</span>';
}

// Массив с данными оружия
$weapons = [
    [
        'name' => 'АК-74М',
        'type' => 'Автомат',
        'caliber' => '5.45x39 мм',
        'magazine' => '30 патронов',
        'price' => 45000,
        'image' => 'images/ak74.jpg',
        'fire_rate' => 650,
        'effective_range' => 500,
        'ergonomics' => 52
    ],
    [
        'name' => 'M4A1',
        'type' => 'Автомат',
        'caliber' => '5.56x45 мм',
        'magazine' => '30 патронов',
        'price' => 85000,
        'image' => 'images/m4.jpg',
        'fire_rate' => 800,
        'effective_range' => 550,
        'ergonomics' => 48
    ],
    [
        'name' => 'MP5',
        'type' => 'Пистолет-пулемёт',
        'caliber' => '9x19 мм',
        'magazine' => '30 патронов',
        'price' => 25000,
        'image' => 'images/mp5.jpg',
        'fire_rate' => 800,
        'effective_range' => 200,
        'ergonomics' => 68
    ],
    [
        'name' => 'СВД',
        'type' => 'Снайперская винтовка',
        'caliber' => '7.62x54R мм',
        'magazine' => '10 патронов',
        'price' => 65000,
        'image' => 'images/svd.jpg',
        'fire_rate' => 300,
        'effective_range' => 800,
        'ergonomics' => 38
    ],
    [
        'name' => 'MP-153',
        'type' => 'Дробовик',
        'caliber' => '12 калибр',
        'magazine' => '8 патронов',
        'price' => 18000,
        'image' => 'images/shotgun.jpg',
        'fire_rate' => 150,
        'effective_range' => 100,
        'ergonomics' => 42
    ],
    [
        'name' => 'AS VAL',
        'type' => 'Специальный автомат',
        'caliber' => '9x39 мм',
        'magazine' => '20 патронов',
        'price' => 55000,
        'image' => 'images/val.jpg',
        'fire_rate' => 900,
        'effective_range' => 400,
        'ergonomics' => 58
    ]
];

// Массив с данными патронов
$ammo = [
    [
        'name' => '5.45x39 мм БС',
        'type' => 'Бронебойный',
        'damage' => 45,
        'penetration' => 52,
        'price' => 450,
        'image' => 'images/545.jpeg',
        'pack_size' => 30,
        'velocity' => 890,
        'accuracy' => '+5%'
    ],
    [
        'name' => '5.56x45 мм М995',
        'type' => 'Бронебойный',
        'damage' => 41,
        'penetration' => 53,
        'price' => 650,
        'image' => 'images/556.jpeg',
        'pack_size' => 30,
        'velocity' => 1013,
        'accuracy' => '+3%'
    ],
    [
        'name' => '7.62x39 мм БП',
        'type' => 'Бронебойный',
        'damage' => 58,
        'penetration' => 47,
        'price' => 380,
        'image' => 'images/762.jpg',
        'pack_size' => 30,
        'velocity' => 730,
        'accuracy' => '+2%'
    ],
    [
        'name' => '9x19 мм ПБП',
        'type' => 'Бронебойный',
        'damage' => 52,
        'penetration' => 28,
        'price' => 280,
        'image' => 'images/919.jpeg',
        'pack_size' => 50,
        'velocity' => 460,
        'accuracy' => '+1%'
    ],
    [
        'name' => '12x70 мм "Полева-3"',
        'type' => 'Дробь',
        'damage' => 180,
        'penetration' => 9,
        'price' => 150,
        'image' => 'images/12.jpeg',
        'pack_size' => 20,
        'velocity' => 410,
        'accuracy' => '-5%'
    ],
    [
        'name' => '9x39 мм СП-6',
        'type' => 'Бронебойный',
        'damage' => 58,
        'penetration' => 45,
        'price' => 520,
        'image' => 'images/39.jpg',
        'pack_size' => 20,
        'velocity' => 305,
        'accuracy' => '+4%'
    ]
];

// Массив с данными брони
$armor = [
    [
        'name' => 'Кираса 6Б13',
        'type' => 'Бронежилет',
        'class' => 'Класс 4',
        'material' => 'Сталь',
        'durability' => 85,
        'movement_speed' => '-5%',
        'turn_speed' => '-3%',
        'price' => 65000,
        'image' => 'images/кираса.jpg',
        'weight' => 8.5,
        'zones' => 'Грудь, Живот, Спина'
    ],
    [
        'name' => 'Zhuk-6A',
        'type' => 'Бронежилет',
        'class' => 'Класс 6',
        'material' => 'Титан',
        'durability' => 95,
        'movement_speed' => '-12%',
        'turn_speed' => '-8%',
        'price' => 120000,
        'image' => 'images/жук.jpg',
        'weight' => 12.5,
        'zones' => 'Грудь, Живот, Спина, Бока'
    ],
    [
        'name' => 'ANA M1',
        'type' => 'Бронежилет',
        'class' => 'Класс 3',
        'material' => 'Кевлар',
        'durability' => 60,
        'movement_speed' => '-2%',
        'turn_speed' => '-1%',
        'price' => 35000,
        'image' => 'images/ана.jpg',
        'weight' => 4.5,
        'zones' => 'Грудь, Живот'
    ],
    [
        'name' => 'Tactical Frog',
        'type' => 'Бронежилет',
        'class' => 'Класс 5',
        'material' => 'Керамика',
        'durability' => 75,
        'movement_speed' => '-8%',
        'turn_speed' => '-5%',
        'price' => 85000,
        'image' => 'images/фрог.jpg',
        'weight' => 9.2,
        'zones' => 'Грудь, Живот, Спина'
    ]
];

// Массив с данными шлемов
$helmets = [
    [
        'name' => 'LZSh-6',
        'type' => 'Шлем',
        'class' => 'Класс 5',
        'material' => 'Титан',
        'durability' => 70,
        'hearing' => '-15%',
        'vision' => 'Норма',
        'price' => 55000,
        'image' => 'images/лшз.jpg',
        'weight' => 3.2,
        'face_shield' => 'Есть'
    ],
    [
        'name' => 'Fast MT',
        'type' => 'Шлем',
        'class' => 'Класс 4',
        'material' => 'Кевлар',
        'durability' => 55,
        'hearing' => '-5%',
        'vision' => 'Норма',
        'price' => 42000,
        'image' => 'images/фаст.jpg',
        'weight' => 1.8,
        'face_shield' => 'Опционально'
    ],
    [
        'name' => 'Maska 1Sh',
        'type' => 'Шлем',
        'class' => 'Класс 6',
        'material' => 'Сталь',
        'durability' => 90,
        'hearing' => '-25%',
        'vision' => 'Ограничен',
        'price' => 95000,
        'image' => 'images/маска.jpg',
        'weight' => 4.5,
        'face_shield' => 'Есть'
    ],
    [
        'name' => 'Kiver M',
        'type' => 'Шлем',
        'class' => 'Класс 3',
        'material' => 'Кевлар',
        'durability' => 45,
        'hearing' => '-10%',
        'vision' => 'Норма',
        'price' => 18000,
        'image' => 'images/кивер.jpg',
        'weight' => 1.5,
        'face_shield' => 'Нет'
    ]
];

// Массив с данными рюкзаков
$backpacks = [
    [
        'name' => 'Attack 2',
        'type' => 'Рюкзак',
        'capacity' => '3x3, 2x2',
        'slots' => 25,
        'material' => 'Кордура',
        'price' => 15000,
        'image' => 'images/рюк1.jpg',
        'weight' => 1.2,
        'special' => 'Тактический'
    ],
    [
        'name' => 'Beta',
        'type' => 'Рюкзак',
        'capacity' => '3x2, 2x2',
        'slots' => 18,
        'material' => 'Нейлон',
        'price' => 8000,
        'image' => 'images/рюк2.jpg',
        'weight' => 0.8,
        'special' => 'Армейский'
    ],
    [
        'name' => 'Trizip',
        'type' => 'Рюкзак',
        'capacity' => '4x3, 3x3',
        'slots' => 35,
        'material' => 'Кордура',
        'price' => 25000,
        'image' => 'images/рюк3.jpg',
        'weight' => 1.8,
        'special' => 'Штурмовой'
    ]
];
?>