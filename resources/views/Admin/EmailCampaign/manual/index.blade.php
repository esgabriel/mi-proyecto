@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <email-campaign-manual-table
        end_point="{{ route('api.console.home') }}"
        :company_id={{$company->id}}
        edit_url="{{route('console.companies.email-campaigns.manual.index', ['company' => $company->id])}}"
        campaigns_url="{{route('console.companies.email-campaigns.home', ['company'=>$company->id])}}"
    ></email-campaign-manual-table>
@endsection