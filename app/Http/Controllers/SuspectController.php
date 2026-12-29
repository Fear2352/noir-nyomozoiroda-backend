<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suspect;

class SuspectController extends Controller
{
    public function index() {
        return response()->json([
            'data' => Suspect::all()
        ]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'string|max:255|min:3|required',
            'danger_level' => 'string|required|min:4|max:255',
            'proceeding_id' => 'integer|required|exists:proceedings,id'
        ], [
            'string' => 'A(z) :attribute-nak szöveges formátumúnak kell lennie.',
            'max' => 'A(z) :attribute :max karakternél hosszabb.',
            'min' => 'A(z) :attribute :min karakternél rövidebb.',
            'required' => 'A(z) :attribute megadása kötelező.',
            'exists' => 'A(z) :attribute-nak léteznie kell.',
            'integer' => 'A(z) :attribute-nak szám értéknek kell lennie.'
        ]);

        Suspect::create($validatedData);

        return response()->json([
            'uzenet' => 'Gyanusított hozzáadva.'
        ], 201);
    }
}
