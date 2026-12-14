<label for="first_name">Ime</label>
<input id="first_name" name="first_name" type="text" value="{{ old('first_name', $author->first_name) }}">
@error('first_name')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="last_name">Priimek</label>
<input id="last_name" name="last_name" type="text" value="{{ old('last_name', $author->last_name) }}">
@error('last_name')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="email">E-pošta</label>
<input id="email" name="email" type="email" value="{{ old('email', $author->email) }}">
@error('email')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="birth_year">Leto rojstva</label>
<input id="birth_year" name="birth_year" type="number" value="{{ old('birth_year', $author->birth_year) }}">
@error('birth_year')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="bio">Življenjepis</label>
<textarea id="bio" name="bio">{{ old('bio', $author->bio) }}</textarea>
@error('bio')
    <small role="alert">{{ $message }}</small>
@enderror

<label for="is_active">Aktiven</label>
<input type="hidden" name="is_active" value="0">
<input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $author->is_active))>
@error('is_active')
    <small role="alert">{{ $message }}</small>
@enderror
<button type="submit">Shrani</button>
