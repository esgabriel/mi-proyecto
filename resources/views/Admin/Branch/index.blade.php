@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <companies-branches-table  end_point="{{ route('api.console.home') }}"   :company_id={{$company->id}} ></companies-branches-table>
@endsection
