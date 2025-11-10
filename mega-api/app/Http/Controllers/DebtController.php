<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function index()
    {
        return response()->json(Debt::orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'debtor_name' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $debt = Debt::create($data);
        return response()->json($debt, 201);
    }

    public function update(Request $request, Debt $debt)
    {
        $data = $request->validate([
            'debtor_name' => 'sometimes|string',
            'amount' => 'sometimes|numeric|min:0',
            'reason' => 'sometimes|string',
            'is_paid' => 'sometimes|boolean',
        ]);
        $debt->update($data);
        return response()->json($debt);
    }

    public function destroy(Debt $debt)
    {
        $debt->delete();
        return response()->json(['message' => 'Qarz o‘chirildi']);
    }
}
