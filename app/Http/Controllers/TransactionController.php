<?php

namespace App\Http\Controllers;

use App\Models\MasterChart;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        return Inertia::render('Transaction/index', [
            'title' => 'Transactions',
            'transactions' => Transaction::with('masterChart')->latest()->get(),
            'masterChart' => MasterChart::with('coa')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required',
            'master_chart_id' => 'required',
            'desc' => 'required',
            'nilai' => 'required|numeric',
            'is_debit' => 'required|boolean'
        ]);

        Transaction::create($request->all());

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_transaksi' => 'required',
            'master_chart_id' => 'required',
            'desc' => 'required',
            'nilai' => 'required|numeric',
            'is_debit' => 'required|boolean'
        ]);

        $data = Transaction::findOrFail($id);
        $data->update($request->all());

        return redirect()->back();
    }

    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    public function laporan(Request $request)
    {
        $startMonth = $request->start_month ?? now()->format('Y-m');
        $endMonth   = $request->end_month ?? now()->format('Y-m');

        $start = Carbon::createFromFormat('Y-m', $startMonth)->startOfMonth();
        $end   = Carbon::createFromFormat('Y-m', $endMonth)->endOfMonth();

        $months = [];
        $current = $start->copy()->startOfMonth();

        while ($current <= $end) {
            $months[] = $current->format('Y-m');
            $current->addMonth();
        }

        $data = DB::table('transactions as t')
            ->join('master_charts as mc', 'mc.id', '=', 't.master_chart_id')
            ->join('coas as c', 'c.id', '=', 'mc.coa_id')
            ->select(
                'c.nama as category',
                DB::raw("TO_CHAR(t.tanggal_transaksi, 'YYYY-MM') as bulan"),
                DB::raw("SUM(CASE WHEN t.is_debit = true THEN -t.nilai ELSE t.nilai END) as amount")
            )
            ->whereBetween('t.tanggal_transaksi', [$start, $end])
            ->groupBy('c.nama', 'bulan')
            ->get();

        $result = [];
        foreach ($data as $row) {
            $result[$row->category][$row->bulan] = $row->amount;
        }

        return Inertia::render('Dashboard', [
            'months' => $months,
            'data' => $result,
            'filters' => [
                'start_month' => $startMonth,
                'end_month' => $endMonth,
            ]
        ]);
    }
}
