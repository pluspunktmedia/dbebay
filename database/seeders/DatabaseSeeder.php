<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Beispieldaten anlegen. Kann beliebig oft ausgeführt werden,
     * vorhandene Einträge werden nicht doppelt angelegt.
     */
    public function run(): void
    {
        $kunde = Customer::firstOrCreate(
            ['email' => 'max@example.com'],
            [
                'name' => 'Max Mustermann',
                'password' => Hash::make('password'),
                'plz' => '12345',
                'ort' => 'Berlin',
                'strasse' => 'Musterstraße',
                'hausnummer' => '10',
                'telefonnummer' => '0123456789',
            ]
        );

        $angebote = [
            [
                'name' => 'iPhone 13 zu verkaufen',
                'beschreibung' => 'Fast neu, kaum benutzt.',
                'preis' => 799.99,
                'bilder' => [
                    '_MG_7731-SharpenAI-Focus-ol.webp',
                    '_MG_7747-SharpenAI-Focus-ol.webp',
                    '_MG_7765-SharpenAI-Focus-ol.webp',
                ],
            ],
            [
                'name' => 'Tetris - Gameboy',
                'beschreibung' => 'Original-Modul für den Game Boy, funktioniert einwandfrei.',
                'preis' => 3.99,
                'bilder' => [],
            ],
            [
                'name' => 'Kuscheltier',
                'beschreibung' => 'Weicher Plüschbär, kaum bespielt.',
                'preis' => 20.00,
                'bilder' => [],
            ],
        ];

        foreach ($angebote as $angebot) {
            $listing = Listing::firstOrCreate(
                ['name' => $angebot['name']],
                [
                    'customer_id' => $kunde->id,
                    'beschreibung' => $angebot['beschreibung'],
                    'preis' => $angebot['preis'],
                ]
            );

            foreach ($angebot['bilder'] as $datei) {
                // Bild aus database/seeders/images nach storage/app/public/listing_images kopieren
                if (! Storage::disk('public')->exists('listing_images/' . $datei)) {
                    Storage::disk('public')->put(
                        'listing_images/' . $datei,
                        file_get_contents(database_path('seeders/images/' . $datei))
                    );
                }

                ListingImage::firstOrCreate([
                    'listing_id' => $listing->id,
                    'image_path' => $datei,
                ]);
            }
        }
    }
}
