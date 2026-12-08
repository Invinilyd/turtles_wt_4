<?php

namespace App\Http\Controllers;

use App\Models\Habitat;
use App\Models\Turtle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HabitatController extends Controller
{
    public function index(Turtle $turtle): View
    {
        $habitats = $turtle->habitats()->with('user')->orderByDesc('id')->get();

        return view('habitats.index', compact('turtle', 'habitats'));
    }

    public function create(Turtle $turtle): View
    {
        return view('habitats.create', compact('turtle'));
    }

    public function store(Request $request, Turtle $turtle): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Введите название места обитания.',
            'name.string' => 'Название места обитания должно быть строкой.',
            'name.max' => 'Название места обитания не должно превышать 255 символов.',
            'description.required' => 'Введите описание места обитания.',
            'description.string' => 'Описание места обитания должно быть строкой.',
        ]);

        $habitat = new Habitat($data);
        $habitat->user()->associate($request->user());
        $turtle->habitats()->save($habitat);

        return to_route('habitats.index', $turtle)
            ->with('success', 'Место обитания добавлено.');
    }
}
