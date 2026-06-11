<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanApi extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        if (!$jurusan) {
            return response()->json([
                'message' => 'No jurusan data found.',
                'status' => 404,
                'success' => false
            ]);
        }
        return response()->json([
            'message' => 'Hello, this is the Jurusan API endpoint.',
            'status' => 200,
            'success' => true,
            'results' => $jurusan
        ]);
    }

    public function show($id)
    {
        $jurusan = Jurusan::find($id);
        if (!$jurusan) {
            return response()->json([
                'message' => 'Jurusan not found.',
                'status' => 404,
                'success' => false
            ]);
        }
        return response()->json([
            'message' => 'Jurusan details retrieved successfully.',
            'status' => 200,
            'success' => true,
            'results' => $jurusan
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required',
            'akreditasi' => 'required'
        ]);

        $jurusan = Jurusan::create($request->all());

        return response()->json([
            'message' => 'Jurusan created successfully.',
            'status' => 201,
            'success' => true,
            'results' => $jurusan
        ]);
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::find($id);
        if (!$jurusan) {
            return response()->json([
                'message' => 'Jurusan not found.',
                'status' => 404,
                'success' => false
            ]);
        }

        $request->validate([
            'nama_jurusan' => 'required'
        ]);

        $jurusan->update($request->all());

        return response()->json([
            'message' => 'Jurusan updated successfully.',
            'status' => 200,
            'success' => true,
            'results' => $jurusan
        ]);
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::find($id);
        if (!$jurusan) {
            return response()->json([
                'message' => 'Jurusan not found.',
                'status' => 404,
                'success' => false
            ]);
        }

        $jurusan->delete();

        return response()->json([
            'message' => 'Jurusan deleted successfully.',
            'status' => 200,
            'success' => true
        ]);
    }
}
