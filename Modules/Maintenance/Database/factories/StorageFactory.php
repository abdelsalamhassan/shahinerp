<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceStorage::class, function (Faker $faker) {
    return [
        'storage_name_ar'=>$faker->sentence,
        'storage_name_en'=>$faker->sentence,
        'location'=>$faker->slug,
    ];
});
