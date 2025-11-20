@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')
    <data-source-table views_url="{{route('console.home')}}"
                       end_point="{{ route('api.console.home') }}"
                       :company_id={{$company->id}}></data-source-table>
@endsection
@section('scripts')
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            localStorage.setItem('activeTab', '#form-content-tab');
        });
    </script>
@stop
