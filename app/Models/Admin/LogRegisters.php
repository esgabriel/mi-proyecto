<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogRegisters extends Model {
    use HasFactory;

    ////0:started, 1:queue, 2:processing, 3:success, 4:fail, 5:incomplete_data
    protected $fillable = [
        'status_code',
        'source',
        'status_text',
        'data_source_id',
        'request',
        'lead_id',
        'data_source_register_id',
        'error'
    ];

    public function data_source(){
        return $this->belongsTo(DataSource::class);
    }

    public function lead(){
        return $this->belongsTo(Lead::class);
    }
}
