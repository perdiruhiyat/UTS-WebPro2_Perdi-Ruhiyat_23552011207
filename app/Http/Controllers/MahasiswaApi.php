<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaApi extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();
        if (!$mahasiswa) {
            return response()->json([
                'message' => 'No mahasiswa data found.',
                'status' => 404,
                'success' => false
            ]);
        }
        return response()->json([
            'message' => 'Hello, this is the Mahasiswa API endpoint.',
            'status' => 200,
            'success' => true,
            'results' => $mahasiswa
        ]);
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with('jurusan')->find($id);
        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Mahasiswa not found.',
                'status' => 404,
                'success' => false
            ]);
        }
        return response()->json([
            'message' => 'Mahasiswa details retrieved successfully.',
            'status' => 200,
            'success' => true,
            'results' => $mahasiswa
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'id_jurusan' => 'required'
        ]);

        $mahasiswa = Mahasiswa::create($request->all());

        return response()->json([
            'message' => 'Mahasiswa created successfully.',
            'status' => 201,
            'success' => true,
            'results' => $mahasiswa
        ]);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Mahasiswa not found.',
                'status' => 404,
                'success' => false
            ]);
        }

        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'id_jurusan' => 'required'
        ]);

        $mahasiswa->update($request->all());

        return response()->json([
            'message' => 'Mahasiswa updated successfully.',
            'status' => 200,
            'success' => true,
            'results' => $mahasiswa
        ]);
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json([
                'message' => 'Mahasiswa not found.',
                'status' => 404,
                'success' => false
            ]);
        }

        $mahasiswa->delete();

        return response()->json([
            'message' => 'Mahasiswa deleted successfully.',
            'status' => 200,
            'success' => true
        ]);
    }
}
