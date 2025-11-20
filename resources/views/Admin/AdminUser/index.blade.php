@extends('layouts.admin')
@section('content')
    <admin-users-table end_point="{{ route('api.console.admin-users.home') }}" ></admin-users-table>
@endsection
