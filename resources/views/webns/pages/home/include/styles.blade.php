<style>
    .wn-home {
        --ink: #111f33;
        --muted: #4c5e73;
        --gold: #ffc343;
        --line: #e4e7eb;
        --space: clamp(31px, 3.5vw, 56px);
        color: var(--ink);
        font: 16px/1.6 Inter, "Segoe UI", Arial, sans-serif;
        padding-top: 28px;
        background: white;
    }
    .wn-home :is(section,h1,h2,h3,p,a,button,span,strong,summary) { font-family: Inter, "Segoe UI", sans-serif !important; letter-spacing: normal; margin: 0; }
    .wn-home :is(h1,h2,h3) { color: var(--ink); font-weight: 700; letter-spacing: -.043em; line-height: 1.15; text-wrap: balance; }
    .wn-home h2 { font-size: clamp(29px, 2.7vw, 42px); white-space: pre-line; }
    .wn-home h3 { font-size: 20px; letter-spacing: -.028em; font-weight: 670; }
    .wn-home p { font-size: 16px; line-height: 1.7; color: var(--muted); text-wrap: pretty; }
    .wn-home a { color: inherit; text-decoration: none; }
    .wn-home button { cursor: pointer; }
    .wn-home :is(a, button, video):focus-visible { outline: 3px solid #1980c7; outline-offset: 3px; }
    .wn-wrap { width: min(1180px, 90%); margin-inline: auto; }
    .wn-block { padding-block: var(--space); scroll-margin-top: 90px; }
    .wn-split { display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 5%; }
    .wn-home .wn-kicker { display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700; letter-spacing: .11em; text-transform: uppercase; color: #546176; margin-bottom: 9px; }
    .wn-kicker::before { content: ''; width: 6px; height: 13px; background: #ffbb26; transform: skew(-24deg); box-shadow: 8px 0 #ffdb82; margin: 0 9px 0 3px; }
    .wn-home .wn-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 10px;
        min-height: 46px; padding: 9px 18px; border-radius: 9px; border: 1px solid transparent;
        background: var(--gold); color: var(--ink); font-size: 15px; line-height: 1.35;
        font-weight: 640; letter-spacing: -.015em; box-shadow: inset 0 1px #ffffff45, 0 3px 6px #3925000c; transition: background .2s, color .2s, box-shadow .2s;
    }
    .wn-home .wn-outline { background: white; border-color: #cdd3da; }
    .wn-home .wn-btn:hover { background: var(--ink); color: white; }
    .wn-btn span[aria-hidden], .wn-link span[aria-hidden] { font-size: 21px; line-height: 1; }
    .wn-home .wn-link { display: inline-flex; gap: 10px; align-items: center; font-size: 15px; font-weight: 650; border-bottom: 2px solid var(--gold); padding-block: 4px; }
    .wn-link:hover { border-color: var(--ink); }

    /* Introduction */
    .wn-hero { position: relative; isolation: isolate; overflow: hidden; background: radial-gradient(ellipse at 90% 70%,#ffebba,transparent 52%),linear-gradient(105deg,#fff 22%,#fff9ec); padding-block: var(--space); }
    .wn-hero::before { content: ''; position: absolute; inset: 0; z-index: -1; background: repeating-radial-gradient(circle at 84% 54%, transparent 0 38px,#cd922624 39px,transparent 40px); mask-image: linear-gradient(100deg,transparent 38%,black); }
    .wn-copy .wn-since { color: #65738a; font-size: 11px; letter-spacing: .085em; padding-left: 12px; border-left: 1px solid #c7cdd5; line-height: 1.15; font-weight: 550; }
    .wn-copy .wn-kicker { color: #344358; margin-bottom: 14px; }
    .wn-actions .wn-btn:first-child { box-shadow: 0 4px 14px #c58d1f24, inset 0 0 0 1px #f8b82d; }
    .wn-hero .wn-split { grid-template-columns: 1fr 1.06fr; gap: 4%; }
    .wn-hero h1 { font-size: clamp(33px, 3.95vw, 54px); line-height: 1.12; letter-spacing: -.057em; font-weight: 730; }
    .wn-hero h1 span { position: relative; letter-spacing: inherit; color: inherit !important; }
    .wn-hero h1 svg { position: absolute; left: 0; bottom: -4px; width: 100%; height: .22em; color: var(--gold); }
    .wn-copy p { margin-top: 17px; max-width: 490px; letter-spacing: -.012em; font-size: clamp(16px, 1.29vw, 18px); line-height: 1.6; }
    .wn-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 19px; }
    .wn-photo { position: relative; isolation: isolate; --corner: 24px 68px; border-radius: var(--corner); box-shadow: 0 20px 42px -15px #45311242; }
    .wn-photo::before { content: ''; position: absolute; inset: 9px -9px -9px 9px; border-radius: var(--corner); background: linear-gradient(120deg,#ffe39b,#ffb719); z-index: -1; transform: rotate(1.25deg); }
    .wn-photo::after { content: ''; position: absolute; inset: 0; border-radius: inherit; box-shadow: inset 0 0 0 1px #ffffff66; background: linear-gradient(18deg,#0c19345e,transparent 34%); pointer-events: none; }
    .wn-photo img { width: 100%; height: auto; display: block; border-radius: inherit; }
    .wn-photo button { position: absolute; z-index: 1; bottom: 22px; left: 32px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px; border: 1px solid #ffffff55; padding: 5px 17px 5px 5px; border-radius: 30px; color: white; background: #0d1b30cf; backdrop-filter: blur(12px); box-shadow: 0 4px 18px #161e2c25; }
    .wn-photo button:hover { background: var(--ink); }
    .wn-home dialog { border: 0; border-radius: 16px; background: var(--ink); width: min(90vw,900px); margin: auto; padding: 0; }
    .wn-home dialog::backdrop { background: #0d1421cb; }
    .wn-home dialog form { margin: 0; text-align: right; }
    .wn-home dialog button { background: none; border: none; color: white; font-size: 28px; width: 48px; }
    .wn-home dialog video { width: 100%; max-height: 75vh; display: block; }

    /* Client logos */
    .wn-clients { border-block: 1px solid var(--line); }
    .wn-clients .wn-wrap { display: flex; align-items: center; gap: 18px; padding-block: 13px; }
    .wn-client-label { border-right: 1px solid var(--line); padding-right: 22px; }
    .wn-client-label strong { display: block; font-size: 17px; letter-spacing: -.03em; line-height: 1.3; margin-bottom: 7px; }
    .wn-client-label button { border: 1px solid #cdd3da; border-radius: 50%; background: white; color: var(--ink); width: 32px; height: 32px; padding: 0; font-size: 18px; }
    .wn-client-label button:hover { background: var(--gold); border-color: var(--gold); }
    .wn-logos { display: flex; flex: 1; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
    .wn-logos a { flex: 0 0 calc(100% / 6); min-width: 0; display: grid; grid-template-columns: 100%; place-items: center; scroll-snap-align: start; }
    .wn-logos img { max-width: 90%; height: 82px; object-fit: contain; }
    @media (prefers-reduced-motion: no-preference) { .wn-logos { scroll-behavior: smooth; } }

    /* Products, services and company */
    #software { background: #f5f7fa; }
    .wn-heading, .wn-contact .wn-wrap { display: flex; align-items: end; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
    .wn-heading { margin-bottom: 19px; }
    .wn-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 14px; }
    .wn-product {
        display: grid;
        grid-template-columns: clamp(68px, 6.2vw, 84px) minmax(0, 1fr);
        align-content: center;
        align-items: center;
        column-gap: 10px;
        padding: 10px 8px 10px 6px;
        border: 1px solid #dfe5ec;
        border-radius: 16px;
        background: white;
    }
    .wn-product-art {
        grid-row: 1 / 4;
        width: 100%;
        color: #203856;
        pointer-events: none;
    }
    .wn-tile {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        border-radius: 14px;
        color: #865400;
        background: #fff2d1;
    }
    .wn-product .wn-product-arrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
        font-size: 13px;
        font-weight: 630;
        color: #293e58;
    }
    .wn-product-arrow svg { color: var(--ink); width: 22px; height: 22px; padding: 3px; background: var(--gold); border-radius: 50%; }
    .wn-home img.wn-product-art { aspect-ratio: 144/132; object-fit: contain; }
    .wn-home .wn-product h3 { min-width: 0; overflow-wrap: anywhere; font-size: clamp(19px,1.55vw,22px); letter-spacing: -.035em; }
    .wn-home .wn-product-title { display: block; max-width: 100%; width: auto; height: 28px; object-fit: contain; object-position: left; }
    @include('webns.pages.home.include.software-logo-styles')
    .wn-home .wn-product p { margin: 4px 0 0; line-height: 1.4; min-height: 0; font-size: clamp(11.5px, 0.88vw, 12.5px); color: #43556d; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .wn-home [data-results] { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin-bottom: 19px; overflow-wrap: anywhere; }
    .wn-home [hidden] { display: none !important; }
    .wn-product:hover { border-color: #e6ae32; }
    @media (prefers-reduced-motion: no-preference) {
        .wn-product, .wn-product-art, .wn-product-arrow svg, .wn-link svg, .wn-btn svg, .wn-services summary svg { transition: transform .22s ease, border-color .22s, box-shadow .22s; }
        .wn-product:hover .wn-product-art { transform: translateY(-3px); }
        .wn-product:hover { transform: translateY(-3px); }
        .wn-product:hover .wn-product-arrow svg { transform: translateX(4px); }
        .wn-link:hover svg, .wn-btn:hover svg { transform: translateX(3px); }
        .wn-actions .wn-btn:first-child:hover svg { transform: translateY(2px); }
    }
    .wn-grid p, .wn-benefits p { margin-top: 9px; font-size: 15px; }
    .wn-home .wn-more { display: flex; margin: 17px auto 0; }
    .wn-more[aria-expanded="true"] svg { transform: rotate(180deg); }

    /* Benefits */
    .wn-why-layout {
        display: grid;
        grid-template-columns: minmax(0, .92fr) minmax(0, 1.65fr);
        gap: clamp(22px, 3.5vw, 52px);
        align-items: stretch;
    }
    .wn-why-intro {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: start;
        flex-direction: column;
        justify-content: center;
        padding: clamp(23px, 2.65vw, 39px);
        color: white;
        background: linear-gradient(128deg,#0e1d34,#1b3656);
        border-radius: 22px;
    }
    .wn-why-intro::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        background: repeating-radial-gradient(circle at 108% 110%,transparent 0 14px,#ffcd6538 15px,transparent 16px);
        mask-image: linear-gradient(135deg,transparent 53%,black);
    }
    .wn-why-intro .wn-kicker { color: #d7e2f1; margin-bottom: 14px; }
    .wn-why-intro h2 { white-space: normal; color: white; font-size: clamp(31px, 3vw, 44px); line-height: 1.12; }
    .wn-why-intro h2 em { font-family: inherit !important; font-style: normal; letter-spacing: inherit; color: var(--gold); }
    .wn-why-intro p { margin-top: 14px; color: #d6e0ed; line-height: 1.6; max-width: 40ch; }
    .wn-why-intro .wn-link { margin-top: 20px; color: white; }
    .wn-why-intro .wn-link:hover { border-color: white; }
    .wn-why-intro .wn-link svg { color: var(--gold); }
    .wn-benefits { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); align-content: center; }
    .wn-benefits:only-child { grid-column: 1/-1; }
    .wn-benefits article { padding: 19px clamp(16px, 2vw, 30px); }
    .wn-benefits article:nth-child(odd) { padding-left: 0; }
    .wn-benefits article:nth-child(even) { padding-right: 0; border-left: 1px solid var(--line); }
    .wn-benefits article:nth-child(n+3) { border-top: 1px solid var(--line); }
    .wn-benefits .wn-tile { width: 42px; height: 42px; margin-bottom: 11px; color: #754900; background: #fff1ca; border-radius: 12px; }
    .wn-benefits img { object-fit: contain; }
    .wn-benefits p { margin-top: 7px; line-height: 1.55; }
    .wn-service-section { border-top: 1px solid var(--line); }
    .wn-services { align-items: stretch; }
    .wn-services article {
        padding: 9px 9px 16px;
        border-radius: 20px;
        border: 1px solid var(--line);
        background: white;
    }
    .wn-services article > :is(h3, p, details) { margin-inline: 10px; }
    .wn-services article > p { line-height: 1.55; }
    .wn-services article:has(details[open]) { border-color: #efbe5a; }
    .wn-services summary:hover { text-decoration: underline; text-underline-offset: 4px; }

    @media (min-width: 1001px) {
        .wn-services article { display: flex; flex-direction: column; }
        .wn-services article > p { flex: 1; }
    }
    .wn-service-art { background: linear-gradient(145deg,#f8f9fc,#edf1f7); border-radius: 12px; padding: 12px; margin-bottom: 14px; }
    .wn-service-art img { width: 100%; height: clamp(135px,12vw,190px); object-fit: contain; mix-blend-mode: multiply; }
    .wn-services details { margin-top: 12px; padding-top: 10px; border-top: 1px solid var(--line); }
    .wn-services summary { cursor: pointer; display: inline-flex; align-items: center; gap: 6px; color: #805200; font-size: 14px; font-weight: 650; }
    .wn-services summary::-webkit-details-marker { display: none; }
    .wn-services details[open] summary span:first-child, .wn-services details:not([open]) summary span:nth-child(2) { display: none; }
    .wn-services details[open] svg { transform: rotate(180deg); }
    .wn-soft { background: #f6f8fb; }
    .wn-block .wn-split p { margin-block: 11px; }
    .wn-split:has(> div:only-child) { grid-template-columns: 1fr; }
    .wn-block video { width: 100%; aspect-ratio: 16/9; object-fit: contain; border-radius: 18px; border: 5px solid white; background: white; box-shadow: none; }
    .wn-reverse video { order: -1; }
    .wn-contact { padding: 29px 0; background: repeating-radial-gradient(circle at 83% 140%,transparent 0 32px,#ffffff26 33px,transparent 34px),linear-gradient(108deg,#ffcf64,#ffbc2b); }
    .wn-contact .wn-wrap { align-items: center; }
    .wn-contact p { color: var(--ink); margin-top: 7px; }
    .wn-contact .wn-btn { color: white; background: var(--ink); }
    .wn-contact .wn-btn:hover { background: white; color: var(--ink); }

    @media (max-width: 1000px) {
        .wn-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        .wn-logos a { flex-basis: 25%; }
        .wn-actions .wn-btn { padding-inline: 14px; }
    }
    @media (min-width: 621px) and (max-width: 1000px) {
        .wn-services { grid-template-columns: 1fr; gap: 19px; }
        .wn-services article { display: grid; grid-template-columns: 35% 1fr; column-gap: 12px; padding-block: 14px; }
        .wn-services .wn-service-art { grid-row: 1 / 4; margin: 0; display: grid; align-items: center; }
    }
    @media (max-width: 900px) {
        .wn-why-layout { grid-template-columns: 1fr; gap: 10px; }
        .wn-why-intro p { max-width: 55ch; margin-top: 12px; }
        .wn-why-intro .wn-link { margin-top: 14px; }
        .wn-why-intro h2 br { display: none; }
    }
    @media (max-width: 820px) {
        .wn-split, .wn-hero .wn-split { grid-template-columns: 1fr; gap: 21px; }
        .wn-hero h1 { font-size: clamp(35px, 8.7vw, 54px); }
        .wn-hero { padding-block: 26px 32px; }
        .wn-photo { margin-right: 14px; }
        .wn-reverse video { order: initial; }
        .wn-logos a { flex-basis: 33.333%; }
    }
    @media (max-width: 620px) {
        .wn-hero h1 { font-size: clamp(27px, 8.55vw, 48px); }
        .wn-wrap { width: calc(100% - 36px); }
        .wn-home .wn-kicker { font-size: 10px; letter-spacing: .08em; margin-bottom: 10px; }
        .wn-copy p { font-size: 16px; margin-top: 13px; }
        .wn-actions { gap: 8px; margin-top: 14px; }
        .wn-actions .wn-btn { padding-inline: 10px; font-size: 14px; gap: 6px; min-height: 44px; }
        .wn-photo button { bottom: 12px; left: 18px; font-size: 13px; }
        .wn-photo { --corner: 16px 42px; }
        .wn-copy .wn-since { font-size: 9px; }
        .wn-clients .wn-wrap { display: block; padding-block: 10px 4px; }
        .wn-client-label { border: 0; padding: 0; display: flex; align-items: center; justify-content: space-between; }
        .wn-client-label strong { margin: 0; }
        .wn-logos img { height: 70px; }
        .wn-grid { grid-template-columns: 1fr; gap: 10px; }
        .wn-benefits { grid-template-columns: 1fr; }
        .wn-benefits article:nth-child(n) { padding: 15px 0; border-left: 0; display: grid; grid-template-columns: 42px 1fr; column-gap: 14px; }
        .wn-benefits article + article { border-top: 1px solid var(--line); }
        .wn-benefits article:last-child { padding-bottom: 0; }
        .wn-benefits .wn-tile { grid-row: span 2; margin: 0; }
        .wn-benefits h3 { font-size: 18px; }
        .wn-benefits p { font-size: 14px; margin-top: 5px; }
        .wn-why-intro { padding: 20px; }
        .wn-why-intro h2 { font-size: 28px; }
        .wn-why-intro h2 br { display: initial; }
        .wn-product { grid-template-columns: clamp(68px, 22vw, 90px) 1fr; padding: 12px 14px 12px 10px; gap: 0 12px; }
        .wn-home .wn-product p { margin: 4px 0 0; min-height: 0; }
        .wn-product .wn-product-arrow { margin-top: 8px; }
        .wn-services article > :is(h3, p, details) { margin-inline: 6px; }
    }
    @media (max-width: 380px) {
        .wn-actions .wn-btn { flex: 1; padding-inline: 6px; font-size: 13px; }
        .wn-actions .wn-btn span { display: none; }
    }
</style>
