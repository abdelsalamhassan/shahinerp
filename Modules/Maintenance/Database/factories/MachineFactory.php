<?php

use Faker\Generator as Faker;

$factory->define(\Modules\Maintenance\Entities\MaintenanceMachine::class, function (Faker $faker) {
    return [
        'machine_name_ar' => $faker->sentence,
        'machine_name_en' => $faker->sentence,
        'machine_photo' => $faker->imageUrl(),
       // 'machine_ami' => $faker->sentence,
        'machine_description'=>$faker->sentence,
        'maintenance_storage_id' => $faker->numberBetween($min = 1 , $max = 25 ),

    ];
});
