@extends('layouts.app')
@section('title', $book->title)
@section('content')
<h1>{{ $book->title }}</h1>
<dl>
    <dt>Podnaslov</dt><dd>{{ $book->subtitle ?? '—' }}</dd>
    <dt>Avtor</dt>
    <dd>
        @if ($book->author)
            <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
        @else
            —
        @endif
    </dd>
    <dt>ISBN</dt><dd>{{ $book->isbn }}</dd>
    <dt>Jezik</dt><dd>{{ ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'][$book->language] ?? $book->language }}</dd>
    <dt>Strani</dt><dd>{{ $book->pages }}</dd>
    <dt>Izvodi</dt><dd>{{ $book->copies }}</dd>
    <dt>Na voljo</dt><dd>{{ $book->is_available ? 'Da' : 'Ne' }}</dd>
    <dt>Datum izida</dt><dd>{{ $book->published_at?->format('d. m. Y H:i') ?? '—' }}</dd>
</dl>
<p><a href="{{ route('books.edit', $book) }}">Uredi</a></p>
<form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Izbrišem knjigo?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="secondary">Izbriši</button>
</form>
@endsection
