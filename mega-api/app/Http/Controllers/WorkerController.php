<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index()
    {
        return response()->json(Worker::orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'position' => 'nullable|string',
            'salary' => 'nullable|numeric|min:0',
            'phone' => 'nullable|string',
        ]);

        $worker = Worker::create($data);
        return response()->json($worker, 201);
    }

    public function update(Request $request, Worker $worker)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'position' => 'sometimes|string',
            'salary' => 'sometimes|numeric|min:0',
            'phone' => 'sometimes|string',
        ]);
        $worker->update($data);
        return response()->json($worker);
    }

    public function destroy(Worker $worker)
    {
        $worker->delete();
        return response()->json(['message' => 'Ishchi o‘chirildi']);
    }
}
