@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
<companies-input-fields-table   end_point="{{ route('api.console.home') }}"   :company_id={{$company->id}}  ></companies-input-fields-table>
@endsection
