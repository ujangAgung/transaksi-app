<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'master_chart_id',
        'desc',
        'is_debit',
        'nilai',
        'tanggal_transaksi'
    ];

    protected $dates = ['deleted_at'];

    public function masterChart(): BelongsTo {
        return $this->belongsTo(MasterChart::class);
    }
}
