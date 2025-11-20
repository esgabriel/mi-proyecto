@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <email-campaign-trigger-table
        end_point="{{ route('api.console.home') }}"
        :company_id={{$company->id}}
        edit_url="{{route('console.companies.email-campaigns.triggers.index', ['company'=>$company->id])}}"
        campaigns_url="{{route('console.companies.email-campaigns.home', ['company'=>$company->id])}}"
    ></email-campaign-trigger-table>
@endsection
