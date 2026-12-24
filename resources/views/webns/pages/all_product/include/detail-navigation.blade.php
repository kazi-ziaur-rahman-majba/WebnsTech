<script>
    (() => {
        const article = document.querySelector('.ws-article');
        const nav = document.querySelector('.ws-contents');
        const toggle = nav.querySelector('button');
        const links = nav.querySelector('#ws-links');
        // The rich text editor inserts non-breaking spaces between blocks.
        article.querySelectorAll('.ws-copy p').forEach(paragraph => {
            if (!paragraph.textContent.trim() && !paragraph.querySelector('img, video, iframe, svg, a, [id]')) {
                paragraph.hidden = true;
            }
        });
        const headings = [...article.querySelectorAll('h2, h3')].filter(el => el.textContent.trim());
        if (headings.length < 2) return;

        const labels = [
            [/^Usability\b/i, 'Usability'],
            [/^Features?\b/i, 'Features'],
            [/^Modules?\b/i, 'Modules'],
            [/^Who can use\b/i, 'Who can use it?'],
            [/^(Customer )?Support\b/i, 'Customer support'],
        ];
        const items = headings.map((heading, index) => {
            const text = heading.textContent.trim().replace(/\s+/g, ' ');
            const label = labels.find(([pattern]) => pattern.test(text))?.[1] || text;
            if (!heading.id) heading.id = 'software-section-' + index;
            const link = document.createElement('a');
            link.href = '#' + heading.id;
            link.textContent = index ? label : 'Overview';
            links.append(link);
            return link;
        });
        nav.hidden = false;
        let current;
        const update = () => {
            const index = headings.reduce((active, heading, i) =>
                heading.getBoundingClientRect().top <= 180 ? i : active, 0);
            if (index === current) return;
            items[current]?.removeAttribute('aria-current');
            items[index].setAttribute('aria-current', 'location');
            toggle.querySelector('span').textContent = items[index].textContent;
            current = index;
        };
        toggle.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') !== 'true'));
        });
        links.addEventListener('click', () => toggle.setAttribute('aria-expanded', 'false'));
        nav.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
        window.addEventListener('scroll', update, {passive: true});
        window.addEventListener('resize', update);
        window.addEventListener('load', update);
        update();
    })();
</script>
