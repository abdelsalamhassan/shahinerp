<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceUnit::class, function (Faker $faker) {
    return [
        'unit_name_ar' => $faker->text($maxNbChars = 20),
        'unit_name_en' => $faker->text($maxNbChars = 20),
    ];
});
