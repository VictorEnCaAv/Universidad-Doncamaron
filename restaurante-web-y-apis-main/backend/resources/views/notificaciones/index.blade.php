@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Notificaciones</h2>

    @if($notificaciones->isEmpty())
        <div class="alert alert-info">No hay notificaciones.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Mensaje</th>
                    <th>Tipo</th>
                    <th>Leída</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notificaciones as $n)
                    <tr>
                        <td>{{ $n->orden_id }}</td>
                        <td>{{ $n->mensaje }}</td>
                        <td>{{ $n->tipo }}</td>
                        <td>{{ $n->leida ? 'Sí' : 'No' }}</td>
                        <td>{{ $n->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection
