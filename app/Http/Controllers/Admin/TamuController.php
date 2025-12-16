<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Http\Request;



class TamuController extends Controller
{
    public function index()
    {
        $tamus = Tamu::latest()->get();
        return view('admin.tamu.index', compact('tamus'));
    }

    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);
        return view('admin.tamu.edit', compact('tamu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'status_hadir' => 'required'
        ]);

        $tamu = Tamu::findOrFail($id);
        $tamu->update($request->all());

        return redirect()->route('admin.tamu.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        Tamu::destroy($id);
        return back()->with('success', 'Data berhasil dihapus');
    }
    

}


