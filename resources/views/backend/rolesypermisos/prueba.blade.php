@extends('adminlte::page')

@section('title', 'Mi Página')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                {{-- Tu contenido aquí --}}
                @yield('page_content')
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- CSS adicional --}}
@stop

@section('js')
    {{-- JS adicional --}}
@stop
