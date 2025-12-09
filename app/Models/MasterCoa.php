<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCoa extends Model
{
    protected $primaryKey = "code";
    protected $keyType = "string";
    protected $fillable = ["code", "category_id", "name"];

    public $incrementing = false;
    public $timestamps = false;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
