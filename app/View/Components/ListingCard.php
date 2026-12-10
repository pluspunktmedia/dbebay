<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Listing;

class ListingCard extends Component {
    public $listing;

    public function __construct(Listing $listing) {
        $this->listing = $listing;
    }

    public function render() {
        return view('components.listing-card');
    }
}