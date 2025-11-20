<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Company;
use App\Models\Admin\DataSource;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\DataSourceRegisterDetail;
use App\Models\Admin\LogRegisters;
use Dflydev\DotAccessData\Data;
use Illuminate\Http\Request;

class DataSourceRegisterController extends Controller {

    public function destroy(Company $company, DataSourceRegister $dataSourceRegister ) {

        //remove datasource registers detail
        $datasource_registers_detail = DataSourceRegisterDetail::where('data_source_register_id', $dataSourceRegister->id)->delete();
        $datasource_log_registers    = LogRegisters::where('data_source_register_id', $dataSourceRegister->id)->delete();
        $dataSourceRegister->delete();
        return array(
            'datasource_register_details' => $datasource_registers_detail,
            'log_registers' => $datasource_log_registers,
            'datasource_register' => $dataSourceRegister
        );
        //return $dataSourceRegister;

    }
}
