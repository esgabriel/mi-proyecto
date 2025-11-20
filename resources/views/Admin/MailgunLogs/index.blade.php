@extends('layouts.admin')
@section('content')
    <log-mailgun-table end_point="{{ route('api.console.home') }}" views_url="{{route('console.home')}}"> </log-mailgun-table>
@endsection
