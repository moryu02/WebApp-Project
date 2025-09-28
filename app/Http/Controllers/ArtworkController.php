<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artworks;
use App\Models\Artists;
use App\Models\Exhibition;

class ArtworkController extends Controller
{
    public function index()
    {
        $artists = Artists::all();
        $exhibitions = Exhibition::all();
        $artworks = Artworks::with(['artist', 'exhibition'])->get();

        return view('artworks', compact('artists', 'exhibitions', 'artworks'));
    }

    public function insert(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'exhibition_id' => 'required|exists:exhibitions,id',
        ]);

        Artworks::create([
            'title' => $request->title,
            'artist_id' => $request->artist_id,
            'exhibition_id' => $request->exhibition_id,
        ]);

        return redirect()->route('artworks')->with('success', 'Artwork created successfully!');
    }

 public function edit($id)
{
    $artists = Artists::all();
    $exhibitions = Exhibition::all();
    $artworks = Artworks::with(['artist', 'exhibition'])->get();
    $artwork = Artworks::findOrFail($id);

    return view('artworks', compact('artists', 'exhibitions', 'artworks', 'artwork'))
           ->with('editMode', true);
}


public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'artist_id' => 'required|exists:artists,id',
        'exhibition_id' => 'required|exists:exhibitions,id',
    ]);

    $artwork = Artworks::findOrFail($id);
    $artwork->update([
        'title' => $request->title,
        'artist_id' => $request->artist_id,
        'exhibition_id' => $request->exhibition_id,
    ]);

    return redirect()->route('artworks')->with('success', 'Artwork updated successfully!');
}

public function delete($id)
{
    $artwork = Artworks::findOrFail($id);
    $artwork->delete();

    return redirect()->route('artworks');

}
}


