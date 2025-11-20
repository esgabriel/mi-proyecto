@extends('layouts.admin')
@section('content')
    <dashboard-companies-table
        end_point="{{ route('api.console.dashboard.companies_data') }}"
        path_url = "{{route('console.companies.index')}}"></dashboard-companies-table>
@endsection
