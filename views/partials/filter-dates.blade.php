@foreach(['dari' => $from, 'sampai' => $to] as $name => $label)
    <label>{{ $label }}
        <input type="date" name="{{ $name }}" class="form-control" value="{{ is_string(request($name)) ? request($name) : '' }}">
    </label>
@endforeach
