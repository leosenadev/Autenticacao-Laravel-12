@extends('app.layouts.header')


@section("conteudo")
<div class="container">
    <a href="{{ route("app.sair") }}" class="btn btn-sm btn-primary">Logout </a>
    <h1>Hello, world!</h1>
</div>
@endsection
