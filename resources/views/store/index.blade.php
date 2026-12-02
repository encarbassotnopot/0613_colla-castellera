@extends('layouts.app')
@section('title', 'FakeStore')
@section('content')
<table>
    <thead>
        <tr>
            <th>Nom de l'article</th>
            <th>Preu</th>
            <th>Descripció</th>
            <th>Imatge</th>
            <th>Categoria</th>
            <th>Puntuació</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productes as $p)
        <tr>
            <td>{{ $p['title'] }}</td>
            <td>{{ $p['price'] }}</td>
            <td>{{ $p['description'] }}</td>
            <td> <img src="{{ $p['image'] }}"> </td>
            <td>{{ $p['category'] }}</td>
            <td>Valorat amb un {{ $p['rate'] }}/5 amb {{ $p['count'] }} valoracions</td>
        </tr>
        @endforeach
    </tbody>

</table>
@endsection
