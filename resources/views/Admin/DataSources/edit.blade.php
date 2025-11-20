@extends('layouts.admin-company')
@section('title')
    {{ $company->name }}
@endsection
@section('content')

    <div class="card">
        <div class="card-body">

           
            <data-source-edit-main
                :data_source   = " {{ json_encode( $data_source ) }} "
                :custom_fields = " {{ json_encode( $company->InputFields()->get() ) }} "
                :brands        = " {{ json_encode( $company->Brands()->get() ) }} "
                :company_id    = {{$company->id}}
                :company_integrations = "{{json_encode($company->integrations)}}"
                end_point="{{ route('api.console.home') }}"
                base_url="{{ route('console.home') }}"
                end_point_type_form = {{route('api.webhook.company.data-source.typeform.store', ['company'=>$company->id, 'data_source'=> $data_source->id])}}
                end_point_aiwifi= {{route('api.webhook.aiwifi.store')}}

            ></data-source-edit-main>
        </div>
    </div>

@endsection
@section('scripts')
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            let activeTab = localStorage.getItem('activeTab');
            if(activeTab){
                $('#myTabVertical a[href="' + activeTab + '"]').tab('show');
            }
        });

    </script>
    <!-- include summernote css/js -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
@stop

