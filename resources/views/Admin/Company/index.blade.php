@extends('layouts.admin')
@section('content')
    <companies-table end_point="{{ route('api.console.companies.home') }}" views_url="{{route('console.home')}}" ></companies-table>
@endsection
