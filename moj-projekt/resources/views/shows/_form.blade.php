<label for="author_id">Avtor</label>
<select id="author_id" name="author_id"
        @error('author_id') aria-invalid="true" @enderror>
    <option value="">– izberite avtorja –</option>
    @foreach ($authors as $author)
        <option value="{{ $author->id }}" @selected(old('author_id', $show->author_id) == $author->id)>
            {{ $author->last_name }}, {{ $author->first_name }}
        </option>
    @endforeach
</select>
@error('author_id')
    <small>{{ $message }}</small>
@enderror

<label for="title">Naslov</label>
<input type="text" id="title" name="title"
       value="{{ old('title', $show->title) }}"
       @error('title') aria-invalid="true" @enderror>
@error('title')
    <small>{{ $message }}</small>
@enderror

<label for="subtitle">Podnaslov</label>
<input type="text" id="subtitle" name="subtitle"
       value="{{ old('subtitle', $show->subtitle) }}"
       @error('subtitle') aria-invalid="true" @enderror>
@error('subtitle')
    <small>{{ $message }}</small>
@enderror

<label for="director">Režija</label>
<input type="text" id="director" name="director"
       value="{{ old('director', $show->director) }}"
       @error('director') aria-invalid="true" @enderror>
@error('director')
    <small>{{ $message }}</small>
@enderror

<div class="grid">
    <div>
        <label for="genre">Zvrst</label>
        <select id="genre" name="genre"
                @error('genre') aria-invalid="true" @enderror>
            @foreach (\App\Models\Show::GENRES as $code => $label)
                <option value="{{ $code }}" @selected(old('genre', $show->genre) === $code)>{{ $label }}</option>
            @endforeach
        </select>
        @error('genre')
            <small>{{ $message }}</small>
        @enderror
    </div>
    <div>
        <label for="stage">Oder</label>
        <select id="stage" name="stage"
                @error('stage') aria-invalid="true" @enderror>
            @foreach (\App\Models\Show::STAGES as $code => $label)
                <option value="{{ $code }}" @selected(old('stage', $show->stage) === $code)>{{ $label }}</option>
            @endforeach
        </select>
        @error('stage')
            <small>{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="duration">Trajanje (minute)</label>
        <input type="number" id="duration" name="duration" min="1"
               value="{{ old('duration', $show->duration) }}"
               @error('duration') aria-invalid="true" @enderror>
        @error('duration')
            <small>{{ $message }}</small>
        @enderror
    </div>
    <div>
        <label for="ticket_price">Cena vstopnice (€)</label>
        <input type="number" id="ticket_price" name="ticket_price" min="0" step="0.01"
               value="{{ old('ticket_price', $show->ticket_price) }}"
               @error('ticket_price') aria-invalid="true" @enderror>
        @error('ticket_price')
            <small>{{ $message }}</small>
        @enderror
    </div>
    <div>
        <label for="premiere_at">Datum premiere</label>
        <input type="date" id="premiere_at" name="premiere_at"
               value="{{ old('premiere_at', $show->premiere_at?->format('Y-m-d')) }}"
               @error('premiere_at') aria-invalid="true" @enderror>
        @error('premiere_at')
            <small>{{ $message }}</small>
        @enderror
    </div>
</div>

<input type="hidden" name="is_on_program" value="0">
<label for="is_on_program">
    <input type="checkbox" id="is_on_program" name="is_on_program" value="1"
           @checked(old('is_on_program', $show->is_on_program))>
    Na sporedu
</label>
@error('is_on_program')
    <small>{{ $message }}</small>
@enderror
