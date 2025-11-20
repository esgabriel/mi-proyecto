@extends('layouts.admin-company')
@section('title')
Compañia: {{$company->name}}
<br><br> 
Lead: {{$lead->name}}
<br><br>
Registros: {{sizeof($registers)}}
@endsection
@section('content')
<div class="accordion" id="accordion-default">
@foreach ($registers as $register)
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <a data-toggle="collapse" class="collapsed" href="#collapse{{$loop->index+1}}">
                    <span><b>Registro {{$loop->index+1}}:</b> {{ ($register->created_at->format('d/m/Y h:i')) }} </span>
                </a>
            </h5>
        </div>
        <div id="collapse{{$loop->index+1}}" class="collapse" data-parent="#accordion-default">
            <div class="card-body">
                @foreach ( $detalle_preguntas as $detalle_respuesta)
                <p>
                    <b>Label Pregunta: </b> {{ $custom_field[$loop->index]  }}<br>
                    <b>Respuesta : </b> {{$detalle_respuesta->value}}<br>
                </p>
                @endforeach
            </div>
        </div>
</div>
@endforeach

@endsection