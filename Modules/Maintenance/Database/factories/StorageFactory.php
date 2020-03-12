<?php

use Faker\Generator as Faker;

$factory->define(storage::class, function (Faker $faker) {
    return [
        'storage_name_ar'=>$faker->amPm,
        'storage_name_en'=>$faker->amPm,
        'storage'=>$faker->slug,
    ];
});
