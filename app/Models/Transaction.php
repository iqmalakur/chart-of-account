<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ["coa_code", "description", "debit", "credit"];

    public function masterCoa() {
        return $this->belongsTo(MasterCoa::class);
    }
}
