@if(($heading = $homeSections->get('clients_header')) && isset($clients) && $clients->isNotEmpty())
    <x-client-marquee :label="$heading->title === 'Clients' ? 'Our clients' : $heading->title">
        @foreach($clients as $client)
            @if($client->website_url)
                <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                </a>
            @else
                <span>
                    <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                </span>
            @endif
        @endforeach
    </x-client-marquee>
@endif
