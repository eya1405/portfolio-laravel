<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // On récupère le premier Hero ou on en crée un vide
        $hero = Hero::firstOrCreate([]);
        return view('admin.hero.index', compact('hero'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.hero.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'slogan' => 'required|string',
            'btn_link' => 'required|string',
            'btn_content' => 'required|string',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = Storage::putFile('hero', $request->file('image'));
        }

        Hero::create($data);

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hero $hero)
    {
        return view('admin.hero.show', compact('hero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hero $hero)
    {
        return view('admin.hero.edit', compact('hero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hero $hero)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'slogan' => 'required|string',
            'btn_link' => 'required|string',
            'btn_content' => 'required|string',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si elle existe
            if ($hero->image) {
                Storage::delete($hero->image);
            }
            $data['image'] = Storage::putFile('hero', $request->file('image'));
        }

        $hero->update($data);

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hero $hero)
    {
        if ($hero->image) {
            Storage::delete($hero->image);
        }
        $hero->delete();

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero deleted successfully.');
    }
}