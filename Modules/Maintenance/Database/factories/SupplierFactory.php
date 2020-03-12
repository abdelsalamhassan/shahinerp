<?php

use Faker\Generator as Faker;
use Modules\Maintenance\Entities\MaintenanceSupplier;

$factory->define(maintenancesupplier::class, function (Faker $faker) {
    return [
        'supplier_name_ar'=>$faker->firstName,
        'supplier_name_en'=>$faker->lastName,
        'supplier_address'=>$faker->address,
        'supplier_phone'=>$faker->phoneNumber,
        'supplier_website'=>$faker->url,
    ];
});
