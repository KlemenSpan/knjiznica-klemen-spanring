@extends('layouts.app')
@section('title', $author->first_name . ' ' . $author->last_name)
@section('content')
<h1>{{ $author->first_name }} {{ $author->last_name }}</h1>
<dl>
    <dt>E-pošta</dt><dd>{{ $author->email ?? '—' }}</dd>
    <dt>Leto rojstva</dt><dd>{{ $author->birth_year ?? '—' }}</dd>
    <dt>Življenjepis</dt><dd>{{ $author->bio ?? '—' }}</dd>
    <dt>Aktiven</dt><dd>{{ $author->is_active ? 'Da' : 'Ne' }}</dd>
</dl>
<h2>Knjige</h2>
<ul>
    @forelse ($author->books as $book)
        <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
    @empty
        <li>Avtor še nima knjig.</li>
    @endforelse
</ul>
<p><a href="{{ route('authors.edit', $author) }}">Uredi</a></p>
<form action="{{ route('authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Izbrišem avtorja?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="secondary">Izbriši</button>
</form>
@endsection
