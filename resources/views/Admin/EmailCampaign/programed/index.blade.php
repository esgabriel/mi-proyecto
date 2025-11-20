@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <email-campaign-programed-table
        end_point="{{ route('api.console.home') }}"
        :company_id={{$company->id}}
        edit_url="{{route('console.companies.email-campaigns.programed.index', ['company'=>$company->id])}}"
        campaigns_url="{{route('console.companies.email-campaigns.home', ['company'=>$company->id])}}"
    ></email-campaign-programed-table>
@endsection
