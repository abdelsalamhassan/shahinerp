<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceItem::class, function (Faker $faker) {
    return [
        'item_name_ar' => $faker->text($maxNbChars = 20),
        'item_name_en' => $faker->text($maxNbChars = 20),
        'item_description' => $faker->text($maxNbChars = 20),
        'item_image' => $faker->imageUrl(),
        'item_primary_unit_id' => $faker->numberBetween($min = 1, $max = 25),
        'item_secondary_unit_id' => $faker->numberBetween($min = 1, $max = 25),
        'maintenance_shelve_id' => $faker->numberBetween($min = 1, $max = 25),
        'maintenance_machine_id' =>$faker->numberBetween($min = 1, $max = 10),
        'maintenance_storage_id' => $faker->numberBetween($min = 1, $max = 10),
        'maintenance_type_id' => $faker->numberBetween($min = 1, $max = 25),
    ];
});
