<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function create()
    {
        return view('tamu.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'status_hadir' => 'required'
        ]);

        Tamu::create($request->all());

        return back()->with('success', 'Terima kasih telah mengisi buku tamu');
    }
}
