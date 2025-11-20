@extends('layouts.admin')
@section('content')
    <log-registers-table end_point="{{ route('api.console.home') }}" ></log-registers-table>
@endsection
