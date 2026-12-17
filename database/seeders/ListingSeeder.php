<?php

namespace Database\Seeders;

use App\Models\Listing;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    /** Bandomieji duomenys (išgalvoti), kad agentą būtų galima išbandyti. Pakeiskite tikrais skelbimais. */
    public function run(): void
    {
        $rows = [
            ['Kaunas', 'Centras', 480, 2, 44.5, 'Šviežiai suremontuotas 2 kambarių butas prie Laisvės alėjos.'],
            ['Kaunas', 'Žaliakalnis', 590, 2, 52.0, 'Erdvus butas su balkonu, šalia parko.'],
            ['Kaunas', 'Šilainiai', 380, 1, 31.0, 'Jaukus 1 kambario butas, arti prekybos centro.'],
            ['Vilnius', 'Žirmūnai', 650, 2, 48.0, 'Butas su baldais, šalia upės.'],
            ['Vilnius', 'Naujamiestis', 820, 3, 70.0, 'Šviesus 3 kambarių butas senamiestyje.'],
            ['Klaipėda', 'Centras', 450, 2, 46.0, 'Butas netoli jūrų uosto.'],
        ];

        foreach ($rows as $i => [$city, $district, $price, $rooms, $area, $desc]) {
            Listing::updateOrCreate(
                ['source_url' => "https://example.com/demo/".($i + 1)],
                compact('city', 'district', 'price', 'rooms', 'area') + ['description' => $desc]
            );
        }
    }
}
