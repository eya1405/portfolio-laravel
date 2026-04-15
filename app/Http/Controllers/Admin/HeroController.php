<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        $hero = Hero::firstOrCreate(
            [],
            [
                'title' => 'Welcome',
                'slogan' => 'Your slogan here',
                'btn_link' => '#',
                'btn_content' => 'Start',
                'image' => 'hero/default.jpg',
            ]
        );

        return view('admin.hero.index', compact('hero'));
    }

    public function create()
    {
        $hero = Hero::firstOrCreate(
            [],
            [
                'title' => 'Welcome',
                'slogan' => 'Your slogan here',
                'btn_link' => '#',
                'btn_content' => 'Start',
                'image' => 'hero/default.jpg',
            ]
        );

        return redirect()->route('admin.hero.edit', $hero);
    }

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
            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        Hero::create($data);

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero created successfully.');
    }

    public function show(Hero $hero)
    {
        return redirect()->route('admin.hero.edit', $hero);
    }

    public function edit(Hero $hero)
    {
        return view('admin.hero.edit', compact('hero'));
    }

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

            // delete old image
            if ($hero->image && Storage::disk('public')->exists($hero->image)) {
                Storage::disk('public')->delete($hero->image);
            }

            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        $hero->update($data);

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero updated successfully.');
    }

    public function destroy(Hero $hero)
    {
        if ($hero->image && Storage::disk('public')->exists($hero->image)) {
            Storage::disk('public')->delete($hero->image);
        }

        $hero->delete();

        return redirect()->route('admin.hero.index')
                         ->with('success', 'Hero deleted successfully.');
    }
}