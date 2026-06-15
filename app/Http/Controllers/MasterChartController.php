<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\MasterChart;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MasterChartController extends Controller
{
    public function index()
    {
        return Inertia::render('MasterChart/index', [
            'title' => 'Master Charts',
            'masterChart' => MasterChart::with('coa')->orderBy('kode', 'asc')->get(),
            'coa' => Coa::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:master_charts,kode',
            'coa_id' => 'required'
        ]);

        MasterChart::create($request->all());

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kode' => 'required',
            'coa_id' => 'required'
        ]);

        $data = MasterChart::findOrFail($id);
        $data->update($request->all());

        return redirect()->back();
    }

    public function destroy($id)
    {
        MasterChart::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
