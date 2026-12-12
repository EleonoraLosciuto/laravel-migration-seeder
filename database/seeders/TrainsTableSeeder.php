<?php

namespace Database\Seeders;

use App\Models\Train;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Faker\Generator as Faker;

class TrainsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {

        for($i = 0; $i < 100; $i++) {
        $newTrain = new Train();
            
            $rand_company = rand(1,3);
            if ($rand_company == 1) $_company="Trenitalia";
            elseif($rand_company == 2) $_company="Italo";
            else $_company="Trenord";


            $departure_date_time = $faker->dateTimeBetween('-1 week', '+2 weeks');

            $departure_date = $departure_date_time->format('Y-m-d');
            $departure_time = $departure_date_time->format('H:i:s');

            $durationInMins = $faker->numberBetween(45, 400);
            $arrival_date_time = clone $departure_date_time;
            $arrival_date_time->modify("+{$durationInMins} minutes");

            $newTrain->company=$_company;
            $newTrain->departure_station=$faker->city();
            $newTrain->arrival_station=$faker->city();
            $newTrain->departure_date=$departure_date;
            $newTrain->departure_time=$departure_time;
            $newTrain->arrival_date=$arrival_date_time->format('Y-m-d');
            $newTrain->arrival_time=$arrival_date_time->format('H:i:s');
            $newTrain->train_num=$faker->regexify('[A-Z]{2}[0-9]{4}');
            $newTrain->coaches_count=$faker->randomDigitNotNull();

        $newTrain->save();
        }
    }
}
