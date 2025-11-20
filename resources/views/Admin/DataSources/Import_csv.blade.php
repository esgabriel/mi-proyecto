@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')

    <div class="card">
        <div class="card-body">


            <data-source-edit-main
                :data_source   = " {{ json_encode( $data_source ) }} "
                :custom_fields = " {{ json_encode( $company->InputFields()->get() ) }} "
                :brands        = " {{ json_encode( $company->Brands()->get() ) }} "
                :company_id    = {{$company->id}}
                end_point="{{ route('api.console.home') }}"
                base_url="{{ route('console.home') }}"
                end_point_type_form = {{route('api.webhook.company.data-source.typeform.store', ['company'=>$company->id, 'data_source'=> $data_source->id])}}
                end_point_aiwifi= {{route('api.webhook.aiwifi.store')}}

            ></data-source-edit-main>
        </div>
    </div>

@endsection


