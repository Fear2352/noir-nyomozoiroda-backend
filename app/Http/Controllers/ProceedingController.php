<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proceeding;

class ProceedingController extends Controller
{
    public function index() {
        return response()->json([
            'data' => Proceeding::with('suspects')->get()
        ]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255|min:5',
            'description' => 'required|string|min:10|max:255',
            'is_solved' => 'sometimes|boolean'
        ], [
            'string' => 'A(z) :attribute-nak szöveges formátumúnak kell lennie.',
            'max' => 'A(z) :attribute :max karakternél hosszabb.',
            'min' => 'A(z) :attribute :min karakternél rövidebb.',
            'required' => 'A(z) :attribute megadása kötelező.',
            'boolean' => 'A(z) :attribute logikai értékkel kell bírjon.'
        ]);

        Proceeding::create($validatedData);

        return response()->json([
            'uzenet' => 'Akta sikeresen létrehozva.'
        ], 201);
    }

    public function update(string $id) {
        $case = Proceeding::find($id);
        if (!$case) {
            return response()->json([
                'uzenet' => 'Nem található az akta.'
            ], 404);
        }

        if ($case->is_solved) {
            return response()->json([
                'uzenet' => 'Már megoldott ügy.'
            ], 409);
        }

        $case->update([
            'is_solved' => true
        ]);

        return response()->json([
            'uzenet' => 'Akta lezárva.'
        ]);
    }
}
