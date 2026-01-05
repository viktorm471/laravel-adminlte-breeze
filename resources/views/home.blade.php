@extends('adminlte::page')

@section('title', 'Home')

@section('usermenu_header', 'Home')

{{-- @section('content_top_nav_left')
    <h1>otro</h1>
@stop --}}

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Welcome to this beautiful admin panel.</p>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop