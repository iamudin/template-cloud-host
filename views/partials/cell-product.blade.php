<div class="cloud-produk">
    <span class="gambar"><i class="fa {{ $row->type === 'plugin' ? 'fa-plug' : 'fa-paint-brush' }}"></i>@if($row->thumbnail_url)<img src="{{ $row->thumbnail_url }}" alt="" onerror="this.remove()">@endif</span>
    <span>
        <a wire:navigate href="{{ route('template-cloud-host.edit', $row->id) }}"><strong>{{ $row->name }}</strong></a><br>
        <small class="text-muted">{{ ucfirst($row->type) }}{{ $row->version ? ' · Versi ' . ltrim($row->version, 'vV') : '' }}{{ $row->author ? ' · ' . $row->author : '' }}<br>{{ $row->slug }}</small>
    </span>
</div>
