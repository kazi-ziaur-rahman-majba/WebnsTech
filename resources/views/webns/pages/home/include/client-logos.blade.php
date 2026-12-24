@if(($heading = $homeSections->get('clients_header')) && isset($clients) && $clients->isNotEmpty())
<section class="wn-clients" aria-label="{{ $heading->title }}">
    <div class="wn-wrap">
        <div class="wn-client-label">
            <strong>{{ $heading->title === 'Clients' ? 'Our clients' : $heading->title }}</strong>
            <div>
                <button type="button" data-scroll="-1" aria-label="Previous clients"><x-webns-icon name="ArrowLeft" /></button>
                <button type="button" data-scroll="1" aria-label="Next clients"><x-webns-icon name="ArrowRight" /></button>
            </div>
        </div>
        <div class="wn-logos">
            @foreach($clients as $client)
                @if($client->website_url)
                    <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                    </a>
                @else
                    <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
