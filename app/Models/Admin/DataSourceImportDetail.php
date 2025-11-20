<?php

namespace App\Models\Admin;

use App\Helpers\Utils;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSourceImportDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_name',
        'fields_details',
        'status',
        'data_source_id',
        'company_id',
        'preview_data',
        'datasource_import_id',

    ];
 }