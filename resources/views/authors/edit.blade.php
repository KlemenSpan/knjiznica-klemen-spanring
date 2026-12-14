@extends('layouts.app')
@section('title', 'Uredi avtorja')
@section('content')
<h1>Uredi avtorja</h1>
<form action="{{ route('authors.update', $author) }}" method="POST">
    @csrf
    @method('PUT')
    @include('authors._form')
</form>
@endsection
