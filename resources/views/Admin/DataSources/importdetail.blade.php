@extends('layouts.admin')
@section('content')
<h1>hola</h1>
<data-detail-table end_point="{{ route('api.console.home') }}"
:company_id={{$company->id}}></data-detail-table>
@endsection