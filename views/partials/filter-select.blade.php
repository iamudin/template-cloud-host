<label>{{ $label }}
    <select name="{{ $name }}" class="form-control">
        <option value="">{{ $empty ?? 'Semua' }}</option>
        @foreach($options as $value => $text)
            <option value="{{ $value }}" {{ (string) request($name) === (string) $value ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
</label>
