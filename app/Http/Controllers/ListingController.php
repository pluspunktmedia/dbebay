<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;


class ListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listings = Listing::with(['customer', 'images'])->latest('id')->get();
        return view('listings.index', compact('listings'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(view: "listings.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
    // Validierung der Formulardaten
        $request->validate([
            'name' => 'required',
            'beschreibung' => 'required',
            'preis' => 'required|numeric',
            // Übergangslösung, solange es keinen Login gibt:
            // Verkäufer kommt aus dem versteckten Feld im Formular
            'customer_id' => 'required|exists:customers,id',
        ]);

    // Neues Listing in der Datenbank speichern
        Listing::create([
            'customer_id' => $request->customer_id,
            'name' => $request->name,
            'beschreibung' => $request->beschreibung,
            'preis' => $request->preis
        ]);

    // Benutzer zur Übersichtsseite weiterleiten
        return redirect()->route('listings.index')->with('success', 'Listing erfolgreich erstellt!');
}

    /**
     * Display the specified resource.
     */
    public function show(Listing $listing) {
        // Verkäufer und Bilder mitladen
        $listing->load(['customer', 'images']);

        return view('listings.show', compact('listing'));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Listing $listing)
    {
        return view('listings.edit', compact('listing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing) {
        $request->validate([
            'name' => 'required',
            'beschreibung' => 'required',
            'preis' => 'required|numeric',
        ]);

        $listing->update($request->only(['name', 'beschreibung', 'preis']));
        return redirect('/listings/' . $listing->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing) {
        $listing->delete();
        return redirect('/listings');
    }
}
