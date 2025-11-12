<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Grupo;
use App\Models\TarifaItem;
use App\Models\TarifaPrecio;
use App\Models\Destino;

class TarifarioSeeder extends Seeder
{
    public function run(): void
    {
        // ----- GRUPOS -----
        $gruposData = [
            ['codigo' => '1', 'nombre' => 'Grupo 1', 'orden' => 1],
            ['codigo' => '2', 'nombre' => 'Grupo 2', 'orden' => 2],
            ['codigo' => '3', 'nombre' => 'Grupo 3', 'orden' => 3],
            ['codigo' => '4', 'nombre' => 'Grupo 4', 'orden' => 4],
            ['codigo' => 'E', 'nombre' => 'Especial – Solo contado', 'orden' => 5],
        ];

        Grupo::query()->delete(); // limpia
        Grupo::insert($gruposData);

        $grupoIds = Grupo::pluck('id', 'codigo'); // ['1'=>id, '2'=>id, ... 'E'=>id]

        // ----- TARIFARIO: ITEMS -----
        // Null => "CONSULTAR"
        $items = [
            [
                'orden'=>1, 'titulo'=>'Sobre hasta tamaño oficio (Documentos)',
                'min_cm'=>null, 'max_cm'=>null,
                'precios' => ['1'=>30000,'2'=>32000,'3'=>34000,'4'=>40000,'E'=>53000],
            ],
            [
                'orden'=>2, 'titulo'=>'Caja Nº 1 (hasta 100 cm)',
                'min_cm'=>0, 'max_cm'=>100,
                'precios' => ['1'=>35000,'2'=>45000,'3'=>55000,'4'=>60000,'E'=>53000],
            ],
            [
                'orden'=>3, 'titulo'=>'Caja Nº 2 (101 a 125 cm)',
                'min_cm'=>101, 'max_cm'=>125,
                'precios' => ['1'=>43000,'2'=>58000,'3'=>62000,'4'=>66000,'E'=>62000],
            ],
            [
                'orden'=>4, 'titulo'=>'Caja Nº 3 (126 a 150 cm)',
                'min_cm'=>126, 'max_cm'=>150,
                'precios' => ['1'=>47000,'2'=>69000,'3'=>75000,'4'=>83000,'E'=>75000],
            ],
            [
                'orden'=>5, 'titulo'=>'Caja Nº 4 (151 a 175 cm)',
                'min_cm'=>151, 'max_cm'=>175,
                'precios' => ['1'=>56000,'2'=>78000,'3'=>86000,'4'=>87000,'E'=>86000],
            ],
            [
                'orden'=>6, 'titulo'=>'Caja Nº 5 (176 a 200 cm)',
                'min_cm'=>176, 'max_cm'=>200,
                'precios' => ['1'=>60000,'2'=>85000,'3'=>91000,'4'=>null,'E'=>91000],
            ],
            [
                'orden'=>7, 'titulo'=>'Caja Nº 6 (201 a 225 cm)',
                'min_cm'=>201, 'max_cm'=>225,
                'precios' => ['1'=>67000,'2'=>95000,'3'=>107000,'4'=>null,'E'=>107000],
            ],
            [
                'orden'=>8, 'titulo'=>'Caja Nº 7 (226 a 250 cm)',
                'min_cm'=>226, 'max_cm'=>250,
                'precios' => ['1'=>78000,'2'=>117000,'3'=>121000,'4'=>null,'E'=>121000],
            ],
            [
                'orden'=>9, 'titulo'=>'Caja Nº 8 (más de 250 cm)',
                'min_cm'=>251, 'max_cm'=>null,
                'precios' => ['1'=>84000,'2'=>124000,'3'=>129000,'4'=>null,'E'=>129000],
            ],
        ];

        TarifaItem::query()->delete();
        TarifaPrecio::query()->delete();

        foreach ($items as $row) {
            $item = TarifaItem::create([
                'orden'  => $row['orden'],
                'titulo' => $row['titulo'],
                'min_cm' => $row['min_cm'],
                'max_cm' => $row['max_cm'],
            ]);

            foreach ($row['precios'] as $codigo => $precio) {
                TarifaPrecio::create([
                    'tarifa_item_id' => $item->id,
                    'grupo_id'       => $grupoIds[$codigo],
                    'precio'         => $precio, // null => CONSULTAR
                ]);
            }
        }

        // ----- DESTINOS (1–113) -----
        // Grupo 1 (1–26)
        $g1 = [
            [1, 'Asunción'], [2, 'Caacupé'], [3, 'Caaguazú'],
            [4, 'Campo 9 (J. E. Estigarribia)'], [5, 'Carapeguá'], [6, 'Carmen del Paraná'],
            [7, 'Ciudad del Este'], [8, 'Coronel Bogado'], [9, 'Coronel Oviedo'],
            [10, 'Encarnación'], [11, 'Fernando de la Mora'], [12, 'Hernandarias'],
            [13, 'José Domingo Ocampos'], [14, 'Juan León Mallorquín'], [15, 'Lambaré'],
            [16, 'Mariano Roque Alonso'], [17, 'Minga Guazú'], [18, 'Paraguarí'],
            [19, 'Presidente Franco'], [20, 'Quiindy'], [21, 'San Ignacio'],
            [22, 'San Juan Bautista (Misiones)'], [23, 'San Lorenzo'],
            [24, 'Santa Rita'], [25, 'Santa Rosa (Misiones)'], [26, 'Villarrica'],
        ];

        // Grupo 2 (27–42 y 54–56)
        $g2 = [
            [27, 'Cambyretá'], [28, 'Capitán Miranda'],
            [29, 'Colonia Fram'], [30, 'Concepción'], [31, 'Curuguaty'],
            [32, 'Horqueta'], [33, 'Katueté'], [34, 'La Paloma'],
            [35, 'Luque'], [36, 'María Auxiliadora'], [37, 'Pedro Juan Caballero'],
            [38, 'Puente Kyha'], [39, 'Salto del Guairá'], [40, 'San Estanislao (Santaní)'],
            [41, 'Santa Rosa del Aguaray'], [42, 'Yby Yaú'],
            [54, 'Chore'], [55, 'Colonia Friesland'], [56, 'Colonia Obligado'],
        ];

        // Grupo 3 (43–53 y 57–99)
        $g3 = [
            [43, 'Acahay'], [44, 'Altos'], [45, 'Areguá'], [46, 'Arroyos y Esteros'],
            [47, 'Atyrá'], [48, 'Barrio San Pedro'], [49, 'Bella Vista Sur'],
            [50, 'Caapucú'], [51, 'Caazapá'], [52, 'Capiatá'], [53, 'Caraguatay'],

            [57, 'Colonia Volendam'], [58, 'Colonia Yguazú'], [59, 'Cruce 6000'],
            [60, 'Emboscada'], [61, 'Eusebio Ayala'], [62, 'General Aquino'],
            [63, 'Guarambaré'], [64, 'Guayaibí'], [65, 'Hohenau'], [66, 'Isla Pucú'],
            [67, 'Itá'], [68, 'Itacurubí de la Cordillera'], [69, 'Itacurubí del Rosario'],
            [70, 'Itauguá'], [71, 'J. Augusto Saldívar'], [72, 'Jhugua Rey'],
            [73, "Juan E. O'Leary"], [74, 'La Colmena'], [75, 'Limpio'],
            [76, 'Loma Grande'], [77, 'Ñemby'], [78, 'Nueva Colombia'],
            [79, 'Nueva Italia'], [80, 'Pilar'], [81, 'Pirapó'],
            [82, 'Pirayú'], [83, 'Piribebuy'], [84, 'San Alberto'],

            [85, 'San Antonio'], [86, 'San Bernardino'], [87, 'San José de los Arroyos'],
            [88, 'San Juan Nepomuceno'], [89, 'San Roque González'], [90, 'Tobatí'],
            [91, 'Villa del Rosario'], [92, 'Villa Elisa'], [93, 'Villa Florida'],
            [94, 'Villa Hayes'], [95, 'Villeta'], [96, 'Yaguarón'],
            [97, 'Ybycuí'], [98, 'Ypacaraí'], [99, 'Ypané'],
        ];

        // Grupo 4 (100–108)
        $g4 = [
            [100, 'General Resquín'], [101, 'Liberación'], [102, 'Lima'],
            [103, 'Maracaná'], [104, 'Nueva Germania'], [105, 'Oratorio'],
            [106, 'Río Verde'], [107, 'San Pedro del Ycuamandyyú'],
            [108, 'San Vicente Pancholo'],
        ];

        // Especiales (109–113)
        $ge = [
            [109, 'Colonia Bergthal'], [110, 'Colonia Sommerfeld'],
            [111, 'Naranjal'], [112, 'Nueva Esperanza'], [113, 'San Cristóbal'],
        ];

        $insert = function(array $rows, string $codigo, int $startOrden = 1) use ($grupoIds) {
            $payload = [];
            $orden = $startOrden;
            foreach ($rows as [$numero, $nombre]) {
                $payload[] = [
                    'numero'   => $numero,
                    'nombre'   => $nombre,
                    'grupo_id' => $grupoIds[$codigo],
                    'orden'    => $orden++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Destino::insert($payload);
        };

        Destino::query()->delete();
        $insert($g1, '1');
        $insert($g2, '2');
        $insert($g3, '3');
        $insert($g4, '4');
        $insert($ge, 'E');
    }
}


?>

