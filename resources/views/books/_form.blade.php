<label for="author_id">Avtor</label>
<select id="author_id" name="author_id">
    <option value="">Izberi avtorja</option>
    @foreach ($authors as $author)
        <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->last_name }}, {{ $author->first_name }}</option>
    @endforeach
</select>
@error('author_id')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="title">Naslov</label>
<input id="title" name="title" type="text" value="{{ old('title', $book->title) }}">
@error('title')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="subtitle">Podnaslov</label>
<input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $book->subtitle) }}">
@error('subtitle')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="isbn">ISBN</label>
<input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn) }}">
@error('isbn')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="language">Jezik</label>
<select id="language" name="language">
    @foreach (['sl' => 'Slovenščina', 'hr' => 'Hrvaščina', 'en' => 'Angleščina', 'de' => 'Nemščina', 'it' => 'Italijanščina'] as $code => $label)
        <option value="{{ $code }}" @selected(old('language', $book->language) === $code)>{{ $label }}</option>
    @endforeach
</select>
@error('language')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="pages">Strani</label>
<input id="pages" name="pages" type="number" value="{{ old('pages', $book->pages) }}">
@error('pages')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="copies">Izvodi</label>
<input id="copies" name="copies" type="number" value="{{ old('copies', $book->copies) }}">
@error('copies')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="published_at">Datum izida</label>
<input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}">
@error('published_at')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="is_available">Na voljo za izposojo</label>
<input type="hidden" name="is_available" value="0">
<input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $book->is_available))>
@error('is_available')
    <small role="alert">{{ $message }}</small>
@enderror

<button type="submit">Shrani</button>
