<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CoaController extends Controller
{
    public function index()
    {
        return Inertia::render('Coa/index', [
            'title' => 'Kategori Coa',
            'coa' => Coa::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Coa::create($request->all());

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        $coa = Coa::findOrFail($id);
        $coa->update($request->all());

        return redirect()->back();
    }

    public function destroy($id)
    {
        Coa::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
