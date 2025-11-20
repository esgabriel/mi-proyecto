<?php

namespace App\Models\Admin;

use App\Helpers\CustomFieldService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSourceRegisterDetail extends Model {
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'data_source_register_id',
        'id_field',
        'value',
        'created_at'
    ];
}
