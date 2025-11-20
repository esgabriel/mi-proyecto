@extends('layouts.admin')
@section('content')
    <admin-users-edit :admin_users= " {{ json_encode( $admin_users ) }} "
    end_point="{{ route('api.console.home') }}"
    views_url="{{route('console.home')}}"></admin-users-edit>
@endsection