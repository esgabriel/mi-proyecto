@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')

<data-error-table views_url="{{route('console.home')}}"
                       end_point="{{ route('api.console.home') }}"
                       :company_id="{{$company->id}}"
                       :datasource_imports="{{$datasource_imports->id}}"
                       >
                    </data-error-table>


   

@endsection
