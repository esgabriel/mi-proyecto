@extends('layouts.admin')
@section('content')
    <log-emails-table end_point="{{ route('api.console.home') }}" ></log-emails-table>
@endsection
