<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'application_id',
        'file_path',
        'description'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function grade()
    {
        return $this->hasOne(Grade::class);
    }
}