<?php

namespace Database\Seeders;

use App\Models\AllocationLevel;
use App\Models\Municipality;
use App\Models\Province;
use Illuminate\Database\Seeder;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allocationLevel = AllocationLevel::where('name', 'Municipality')->firstOrFail();

        $municipalitiesByProvince = [
            'Biliran' => [
                'ALMERIA',
                'BILIRAN',
                'CABUCGAYAN',
                'CAIBIRAN',
                'CULABA',
                'KAWAYAN',
                'MARIPIPI',
                'NAVAL',
            ],
            'Eastern Samar' => [
                'ARTECHE',
                'BALANGIGA',
                'BALANGKAYAN',
                'BORONGAN CITY',
                'CAN-AVID',
                'DOLORES',
                'GENERAL MACARTHUR',
                'GIPORLOS',
                'GUIUAN',
                'HERNANI',
                'JIPAPAD',
                'LAWAAN',
                'LLORENTE',
                'MASLOG',
                'MAYDOLONG',
                'MERCEDES',
                'ORAS',
                'QUINAPONDAN',
                'SALCEDO',
                'SAN JULIAN',
                'SAN POLICARPO',
                'SULAT',
                'TAFT',
            ],
            'Leyte' => [
                'ABUYOG',
                'ALANGALANG',
                'ALBUERA',
                'BABATNGON',
                'BARUGO',
                'BATO',
                'BAYBAY CITY',
                'BURAUEN',
                'CALUBIAN',
                'CAPOOCAN',
                'CARIGARA',
                'DAGAMI',
                'DULAG',
                'HILONGOS',
                'HINDANG',
                'INOPACAN',
                'ISABEL',
                'JARO',
                'JAVIER (BUGHO)',
                'JULITA',
                'KANANGA',
                'LA PAZ',
                'LEYTE',
                'MACARTHUR',
                'MAHAPLAG',
                'MATAG-OB',
                'MATALOM',
                'MAYORGA',
                'MERIDA',
                'ORMOC CITY',
                'PALO',
                'PALOMPON',
                'PASTRANA',
                'SAN ISIDRO',
                'SAN MIGUEL',
                'SANTA FE',
                'TABANGO',
                'TABONTABON',
                'TACLOBAN CITY',
                'TANAUAN',
                'TOLOSA',
                'TUNGA',
                'VILLABA',
            ],
            'Northern Samar' => [
                'ALLEN',
                'BIRI',
                'BOBON',
                'CAPUL',
                'CATARMAN (Capital)',
                'CATUBIG',
                'GAMAY',
                'LAOANG',
                'LAPINIG',
                'LAS NAVAS',
                'LAVEZARES',
                'LOPE DE VEGA',
                'MAPANAS',
                'MONDRAGON',
                'PALAPAG',
                'PAMBUJAN',
                'ROSARIO',
                'SAN ANTONIO',
                'SAN ISIDRO',
                'SAN JOSE',
                'SAN ROQUE',
                'SAN VICENTE',
                'SILVINO LOBOS',
                'VICTORIA',
            ],
            'Southern Leyte' => [
                'ANAHAWAN',
                'BONTOC',
                'HINUNANGAN',
                'HINUNDAYAN',
                'LIBAGON',
                'LILOAN',
                'LIMASAWA',
                'MAASIN CITY',
                'MACROHON',
                'MALITBOG',
                'PADRE BURGOS',
                'PINTUYAN',
                'SAINT BERNARD',
                'SAN FRANCISCO',
                'SAN JUAN (CABALIAN)',
                'SAN RICARDO',
                'SILAGO',
                'SOGOD',
                'TOMAS OPPUS',
            ],
            'Samar' => [
                'ALMAGRO',
                'BASEY',
                'CALBAYOG CITY',
                'CALBIGA',
                'CATBALOGAN CITY',
                'DARAM',
                'GANDARA',
                'HINABANGAN',
                'JIABONG',
                'MARABUT',
                'MATUGUINAO',
                'MOTIONG',
                'PAGSANGHAN',
                'PARANAS (WRIGHT)',
                'PINABACDAO',
                'SAN JORGE',
                'SAN JOSE DE BUAN',
                'SAN SEBASTIAN',
                'SANTA MARGARITA',
                'SANTA RITA',
                'SANTO NIÑO',
                'TAGAPUL-AN',
                'TALALORA',
                'TARANGNAN',
                'VILLAREAL',
                'ZUMARRAGA',
            ],
        ];

        foreach ($municipalitiesByProvince as $provinceName => $municipalities) {
            $province = Province::where('province_name', $provinceName)->firstOrFail();

            foreach ($municipalities as $name) {
                Municipality::updateOrCreate(
                    ['province_id' => $province->id, 'municipality_name' => $name],
                    ['allocation_level_id' => $allocationLevel->id],
                );
            }
        }
    }
}
