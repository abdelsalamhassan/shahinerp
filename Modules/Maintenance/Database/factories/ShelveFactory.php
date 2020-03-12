<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceShelve::class, function (Faker $faker) {
    return [
        'shelve_name_ar' =>$faker->sentence,
        'shelve_name_en' =>$faker->sentence,
        'maintenance_storage_id'=>$faker->numberBetween($min = 61, $max = 84),
    ];
});
