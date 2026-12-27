@if(!empty($screens['is_active']) && !empty($screens['items']))
    <section class="pl-section pl-section-alt" id="screens">
        <div class="container">
            <h2 class="pl-title">{{ $screens['title'] }}</h2>
            <p class="pl-subtitle">{{ $screens['subtitle'] }}</p>
            <div class="pl-tour">
                <div class="pl-tour-buttons" role="group" aria-label="{{ $screens['title'] }}">
                    @foreach($screens['items'] as $screen)
                        <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="screen-{{ $loop->index }}">
                            <span>{{ sprintf('%02d', $loop->iteration) }}</span>{{ $screen['title'] }}
                        </button>
                    @endforeach
                </div>
                <div aria-live="polite">
                    @foreach($screens['items'] as $screen)
                        <figure class="pl-screen" id="screen-{{ $loop->index }}" @unless($loop->first) hidden @endunless>
                            <a href="{{ asset($screen['image']) }}" aria-label="Enlarge {{ $screen['title'] }}">
                                <img src="{{ asset($screen['image']) }}" alt="{{ $screen['title'] }}" loading="lazy">
                                <i class="fa-solid fa-expand" aria-hidden="true"></i>
                            </a>
                            <figcaption>{{ $screen['desc'] ?? '' }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
            <dialog class="pl-lightbox" aria-label="{{ $screens['title'] }}">
                <form method="dialog"><button aria-label="Close preview"><i class="fa-solid fa-xmark"></i></button></form>
                <img alt="">
            </dialog>
        </div>
    </section>
    <script>
        (() => {
            const tour = document.querySelector('#screens');
            const buttons = tour.querySelectorAll('.pl-tour-buttons button');
            const dialog = tour.querySelector('dialog');
            buttons.forEach(button => button.addEventListener('click', () => {
                buttons.forEach(other => {
                    other.setAttribute('aria-pressed', String(other === button));
                    document.getElementById(other.getAttribute('aria-controls')).hidden = other !== button;
                });
            }));
            tour.querySelectorAll('.pl-screen a').forEach(link => link.addEventListener('click', event => {
                if (!dialog.showModal) return;
                event.preventDefault();
                const preview = dialog.querySelector('img');
                preview.src = link.href;
                preview.alt = link.querySelector('img').alt;
                dialog.showModal();
            }));
            dialog.addEventListener('click', event => {
                if (event.target === dialog) dialog.close();
            });
        })();
    </script>
@endif

@if(!empty($sections['clients']['is_active']) && !empty($sections['clients']['items']))
    <section class="pl-section">
        <div class="container">
            <h2 class="pl-title">{{ $sections['clients']['title'] }}</h2>
            <p class="pl-subtitle">{{ $sections['clients']['subtitle'] }}</p>
            <x-client-marquee>
                @foreach($sections['clients']['items'] as $client)
                    <span>
                        <img src="{{ asset($client['image']) }}" width="150" height="100"
                             alt="{{ $client['name'] }}" title="{{ $client['name'] }}">
                    </span>
                @endforeach
            </x-client-marquee>
        </div>
    </section>
@endif

@if(!empty($sections['technical']['is_active']))
    <section class="pl-section pl-section-alt">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h2 class="pl-title">{{ $sections['technical']['title'] }}</h2>
                    <p class="pl-subtitle">{{ $sections['technical']['subtitle'] }}</p>
                </div>
                <div class="col-lg-8">
                    <dl class="pl-specs">
                        @foreach($sections['technical']['items'] as $spec)
                            <div><dt>{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>
@endif
