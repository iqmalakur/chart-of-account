<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        "coa_code",
        "coa_name_snapshot",
        "category_name_snapshot",
        "description",
        "debit",
        "credit",
        "date",
    ];

    public $timestamps = false;

    public function masterCoa()
    {
        return $this->belongsTo(MasterCoa::class);
    }
}
