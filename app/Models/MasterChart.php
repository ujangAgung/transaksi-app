<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterChart extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'coa_id'
    ];

    protected $dates = ['deleted_at'];

    public function coa(): BelongsTo {
        return $this->belongsTo(Coa::class);
    }
}
