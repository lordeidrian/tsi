<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CoberturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createCobertura();
    }

    public function createCobertura()
    {
        DB::enableQueryLog();
        Log::info(__FUNCTION__);

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Asunción"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Lambaré"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Fernando de la Mora"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Villa Elisa"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "San Antonio"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Ñeemby"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "San Lorenzo"
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Mariano Roque Alonso "
        );

        $data[] = array(
            "titulo"=> "Asunción",
            "ciudad"=> "Luque"
        );

        DB::table('cobertura')->insert($data);
        unset($data);

        Log::info(DB::getQueryLog());
        return true;

    }
}
