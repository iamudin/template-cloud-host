@if(preg_match('#^https?://#i', $client->domain))
    <a href="{{ $client->domain }}" target="_blank" rel="noopener noreferrer"><strong>{{ $client->host }}</strong></a>
@else
    <strong>{{ $client->host }}</strong>
@endif
@if($withKey)
    @if($client->verified_at)
        <i class="fa fa-check-circle text-success" title="Domain terbukti {{ $client->verified_at->translatedFormat('d M Y') }}" aria-label="Domain terbukti"></i>
    @endif
    <br><small class="text-muted"><code>{{ Str::limit($client->api_key, 6, '••••••') }}</code></small>
    <button type="button" class="btn btn-link btn-sm p-0 ml-1" data-cloud-salin="{{ $client->api_key }}" title="Salin API key" aria-label="Salin API key {{ $client->host }}"><i class="fa fa-clone"></i></button>
@endif
