<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Offre;

class OffreController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titre_offre' => 'required|string|max:255',
            'format_offre' => 'required|in:texte,affiche',
        ]);

        $offre = new Offre();
        $offre->entreprise_id = Auth::id(); // ← entreprise_id
        $offre->titre_offre = $request->titre_offre;

        if ($request->format_offre === 'affiche' && $request->hasFile('affiche_file')) {
            $request->validate([
                'affiche_file' => 'required|image|max:2048',
            ]);
            $path = $request->file('affiche_file')->store('offres', 'public');
            $offre->affiche_path = $path;
            $offre->desc_offre = null;
        } else {
            $offre->desc_offre = $request->desc_offre;
            $offre->affiche_path = null;
        }

        $offre->save();

        return redirect()->back()->with('success', '✅ Offre publiée avec succès !');
    }
}