@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$email_campaign->name}} <br> <span class=" small text-muted">Editar los datos de tu campaña</span></h3>
        </div>
        <div class="card-body">
        <email-campaign-programed-edit
                end_point="{{ route('api.console.home') }}"
                end_point_update="{{ route('api.console.home') }}"
                :company_id={{$company->id}}
                :email_campaign="{{json_encode($email_campaign)}}"
                :data_sources="{{json_encode($company->DataSources)}}"
                :fields="{{json_encode($fields)}}"
            >
            </email-campaign-programed-edit>
        </div>
    </div>
@endsection
@section('scripts')
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js" defer></script>
@endsection
