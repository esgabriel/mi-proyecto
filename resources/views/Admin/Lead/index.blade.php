@extends('layouts.admin-company')
@section('title')
    {{ $company->name }} <small class="text-muted">
        Lista de leads
    </small>
@endsection
@section('content')
<companies-leads-table   end_point="{{ route('api.console.home') }}"   :company_id={{$company->id}}  ></companies-leads-table>
@endsection
