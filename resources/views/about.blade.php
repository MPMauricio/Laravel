@extends('app')
@section ('title', 'Home')

@section ('sidebar')
@parent
<p>Este es un código en el ABOUT sidebar.</p>
@endsection
@section('content')
<h1>Bienvenido a la página de inicio</h1>
<p>Este es el contenido de la página ABOUT de inicio.</p>
@endsection
