<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceType::class, function (Faker $faker) {
    return [
        'type_name_ar'=>$faker->sentence,
        'type_name_en'=>$faker->sentence(1),
    ];
});
