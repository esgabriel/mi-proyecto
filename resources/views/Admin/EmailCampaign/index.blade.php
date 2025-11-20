@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
 <email-campaign-emails-table
     end_point="{{ route('api.console.home') }}"
     :company_id={{$company->id}}
    :campaign="{{json_encode($email_campaign)}}"
 >

 </email-campaign-emails-table>
@endsection
