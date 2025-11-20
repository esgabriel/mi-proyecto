<?php $hide_header = true; ?>
@extends('layouts.admin-company')
@section('content')
    <div class="page-header no-gutters has-tab">
        <h2 class="font-weight-normal">Configuración</h2>
        <ul class="nav nav-tabs" >
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#tab-account">Datos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#tab-network">Integraciones</a>
            </li><!--
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#tab-notification">Notification</a>
            </li>-->
        </ul>
    </div>
    <div class="container">
        <div class="tab-content m-t-15">
            <div class="tab-pane fade show active" id="tab-account" >
                <companies-edit-data
                    :company   = " {{ json_encode( $company ) }} "
                    end_point="{{ route('api.console.home') }}"
                    views_url="{{route('console.home')}}"
                ></companies-edit-data>
            </div>
            <div class="tab-pane fade" id="tab-network">
                <companies-edit-integrations
                    :company   = " {{ json_encode( $company ) }} "
                    end_point="{{ route('api.console.home') }}"
                ></companies-edit-integrations>
            </div>
        </div>
    </div>
@endsection
