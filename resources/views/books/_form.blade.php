@php
    $languages = [
        'sl' => 'slovenščina',
        'hr' => 'hrvaščina',
        'en' => 'angleščina',
        'de' => 'nemščina',
        'it' => 'italijanščina',
    ];
@endphp

<label for="author_id">Avtor</label>
<select id="author_id" name="author_id"
        @error('author_id') aria-invalid="true" @enderror>
    <option value="">– izberite avtorja –</option>
    @foreach ($authors as $author)
        <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>
            {{ $author->last_name }}, {{ $author->first_name }}
        </option>
    @endforeach
</select>
@error('author_id')
    <small>{{ $message }}</small>
@enderror

<label for="title">Naslov</label>
<input type="text" id="title" name="title"
       value="{{ old('title', $book->title) }}"
       @error('title') aria-invalid="true" @enderror>
@error('title')
    <small>{{ $message }}</small>
@enderror

<label for="subtitle">Podnaslov</label>
<input type="text" id="subtitle" name="subtitle"
       value="{{ old('subtitle', $book->subtitle) }}"
       @error('subtitle') aria-invalid="true" @enderror>
@error('subtitle')
    <small>{{ $message }}</small>
@enderror

<label for="isbn">ISBN (13 števk)</label>
<input type="text" id="isbn" name="isbn"
       value="{{ old('isbn', $book->isbn) }}"
       @error('isbn') aria-invalid="true" @enderror>
@error('isbn')
    <small>{{ $message }}</small>
@enderror

<label for="language">Jezik</label>
<select id="language" name="language"
        @error('language') aria-invalid="true" @enderror>
    @foreach ($languages as $code => $label)
        <option value="{{ $code }}" @selected(old('language', $book->language) === $code)>
            {{ $label }}
        </option>
    @endforeach
</select>
@error('language')
    <small>{{ $message }}</small>
@enderror

<label for="pages">Število strani</label>
<input type="number" id="pages" name="pages"
       value="{{ old('pages', $book->pages) }}"
       @error('pages') aria-invalid="true" @enderror>
@error('pages')
    <small>{{ $message }}</small>
@enderror

<label for="copies">Število izvodov</label>
<input type="number" id="copies" name="copies"
       value="{{ old('copies', $book->copies) }}"
       @error('copies') aria-invalid="true" @enderror>
@error('copies')
    <small>{{ $message }}</small>
@enderror

<label for="published_at">Datum izida</label>
<input type="datetime-local" id="published_at" name="published_at"
       value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}"
       @error('published_at') aria-invalid="true" @enderror>
@error('published_at')
    <small>{{ $message }}</small>
@enderror

<input type="hidden" name="is_available" value="0">
<label for="is_available">
    <input type="checkbox" id="is_available" name="is_available" value="1"
           @checked(old('is_available', $book->is_available))>
    Na voljo za izposojo
</label>
@error('is_available')
    <small>{{ $message }}</small>
@enderror
