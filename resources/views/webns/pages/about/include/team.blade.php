<section id="team">
    <div class="wa-wrap">
        <div class="wa-team-heading">
            <span class="wa-label">Our people</span>
            <h2>Meet the <span>team</span></h2>
        </div>
        @if($activeDepartments->isNotEmpty())
            <div class="wa-filters" role="group" aria-label="Filter by department" hidden>
                <button type="button" data-filter="all" aria-pressed="true">
                    <x-webns-icon name="Users" size="17" /> All teams
                    <span aria-hidden="true">{{ $activeDepartments->sum(fn($dept) => $groupedMembers->get($dept->name)->count()) }}</span>
                </button>
                @foreach($activeDepartments as $dept)
                    <button type="button" data-filter="{{ $dept->id }}" aria-pressed="false">
                        {{ $dept->name }}
                        <span aria-hidden="true">{{ $groupedMembers->get($dept->name)->count() }}</span>
                    </button>
                @endforeach
            </div>
            @foreach($activeDepartments as $dept)
                <section class="wa-department" data-group="{{ $dept->id }}" aria-labelledby="wa-dept-{{ $dept->id }}">
                    <h3 id="wa-dept-{{ $dept->id }}">{{ $dept->name }}</h3>
                    <div class="wa-members">
                        @foreach($groupedMembers->get($dept->name) as $member)
                            <button type="button" class="wa-person"
                                    data-department="{{ $dept->name }}" data-bio="{{ $member->bio }}" aria-haspopup="dialog">
                                @if($member->image)
                                    <x-team-photo loading="lazy" :src="asset($member->image)" alt="" />
                                @else
                                    <span class="wa-initial">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                                @endif
                                <span class="wa-name">
                                    <strong>{{ $member->name }}</strong>
                                    <span>{{ $member->designation }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <dialog aria-labelledby="wa-name">
                <form method="dialog"><button aria-label="Close profile"><x-webns-icon name="X" size="22" /></button></form>
                <div class="wa-profile">
                    <div class="wa-avatar"></div>
                    <div>
                        <span class="wa-label"></span>
                        <h3 id="wa-name"></h3>
                        <strong></strong>
                        <p></p>
                    </div>
                </div>
            </dialog>
            <script>
                (() => {
                    const team = document.querySelector('.wa #team');
                    const filters = team.querySelector('.wa-filters');
                    const departments = team.querySelectorAll('.wa-department');
                    const people = team.querySelectorAll('.wa-person');
                    const dialog = team.querySelector('dialog');
                    filters.hidden = false;
                    filters.querySelectorAll('button').forEach(button => {
                        button.addEventListener('click', () => {
                            filters.querySelector('[aria-pressed="true"]').setAttribute('aria-pressed', 'false');
                            button.setAttribute('aria-pressed', 'true');
                            const group = button.dataset.filter;
                            departments.forEach(row => row.hidden = group !== 'all' && row.dataset.group !== group);
                        });
                    });
                    people.forEach(person => person.addEventListener('click', () => {
                        dialog.querySelector('.wa-avatar').replaceChildren(person.firstElementChild.cloneNode(true));
                        dialog.querySelector('.wa-label').textContent = person.dataset.department;
                        dialog.querySelector('h3').textContent = person.querySelector('strong').textContent;
                        dialog.querySelector('strong').textContent = person.querySelector('.wa-name span').textContent;
                        dialog.querySelector('p').textContent = person.dataset.bio;
                        dialog.showModal();
                    }));
                    dialog.addEventListener('click', event => {
                        if (event.target === dialog) dialog.close();
                    });
                })();
            </script>
        @else
            @include('webns.pages.about.include.team.directors')
            @include('webns.pages.about.include.team.management')
            @include('webns.pages.about.include.team.business_development')
            @include('webns.pages.about.include.team.software_development')
            @include('webns.pages.about.include.team.digital_marketing')
        @endif
    </div>
</section>
