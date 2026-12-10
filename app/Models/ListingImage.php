<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingImage extends Model {
    use HasFactory;

    protected $fillable = ['listing_id', 'image_path'];

    // Ein Bild gehört zu einem Listing
    public function listing() {
        return $this->belongsTo(Listing::class);
    }

    // In der DB steht nur der Dateiname (image_path), die Bilder liegen in
    // storage/app/public/listing_images. Aufruf in Blade: $bild->url
    public function getUrlAttribute() {
        return asset('storage/listing_images/' . $this->image_path);
    }
}