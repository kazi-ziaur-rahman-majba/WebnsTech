<style>
    .wa {
        --ink: #111f33;
        --gold: #ffc343;
        --line: #e1e7ee;
        --space: clamp(30px,3.5vw,54px);
        color: var(--ink);
        padding-top: 28px;
        background: white;
    }
    .wa, .wa :is(section,h1,h2,h3,strong,button,a,p,span,summary) { font-family: Inter, "Segoe UI", sans-serif !important; }
    .wa :is(h1,h2,h3,p,figure,form) { margin: 0; }
    .wa :is(h1,h2,h3) { color: var(--ink); font-weight: 720; letter-spacing: -.04em; line-height: 1.15; text-transform: none; }
    .wa h2 { font-size: clamp(28px,2.65vw,40px); }
    .wa p { font-size: 15px; line-height: 1.65; color: #4c5e73; }
    .wa a { color: inherit; text-decoration: none; }
    .wa :is(button,summary) { cursor: pointer; }
    .wa :focus-visible { outline: 3px solid #2571b4; outline-offset: 3px; }
    .wa [hidden] { display: none !important; }
    .wa-wrap { width: min(1180px,90%); margin-inline: auto; }
    .wa .wa-label { display: flex; align-items: center; gap: 16px; font-size: 12px; text-transform: uppercase; letter-spacing: .1em; color: #546176; font-weight: 700; margin-bottom: 10px; }
    .wa-label::before { content: ''; width: 6px; height: 13px; background: #ffbb26; transform: skew(-24deg); box-shadow: 8px 0 #ffdb82; margin-left: 3px; }
    .wa-hero { position: relative; isolation: isolate; background: linear-gradient(110deg,#fff 20%,#fff8e8 65%,#ffe4a4); }
    .wa-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; background: repeating-radial-gradient(circle at 76% 55%,transparent 0 32px,#b17b192b 33px,transparent 34px); mask-image: linear-gradient(90deg,transparent 35%,black); }
    .wa-hero .wa-wrap { display: flex; justify-content: space-between; align-items: center; gap: 28px; padding-block: 30px; }
    .wa-lead { max-width: 610px; }
    .wa-lead nav { display: flex; align-items: center; gap: 9px; color: #66758a; font-size: 13px; margin-bottom: 24px; }
    .wa-lead nav a:hover { text-decoration: underline; }
    .wa h1 { font-size: clamp(40px,4.6vw,66px); line-height: 1.04; letter-spacing: -.055em; }
    .wa-lead p { max-width: 540px; font-size: clamp(16px,1.3vw,18px); margin-block: 16px 20px; }
    .wa-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .wa .wa-button { background: var(--gold); color: var(--ink); display: inline-flex; gap: 10px; align-items: center; justify-content: center; padding: 11px 18px; min-height: 44px; border-radius: 9px; font-size: 15px; font-weight: 640; }
    .wa .wa-outline { background: white; border: 1px solid #cdd3da; }
    .wa .wa-button:hover { background: var(--ink); color: white; }
    .wa-hero figure { position: relative; flex: none; width: clamp(250px,26vw,340px); margin-right: 8%; }
    .wa-hero figure img { display: block; width: 100%; aspect-ratio: 4/4.55; object-fit: cover; object-position: 50% 30%; border-radius: 22px 70px 22px 22px; border: 4px solid white; }
    .wa-hero figcaption { position: absolute; bottom: 22px; left: -30px; display: grid; gap: 2px; background: var(--ink); color: white; border-left: 5px solid var(--gold); padding: 12px 20px; border-radius: 10px; font-size: 17px; }
    .wa-hero figcaption span { color: #e4ebf5; font-size: 13px; }
    .wa-company { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 16px; padding-block: var(--space); align-items: stretch; }
    .wa-company article { display: flex; flex-direction: column; padding: clamp(14px,1.5vw,20px); border: 1px solid var(--line); border-radius: 16px; }
    .wa-section-title { display: flex; gap: 13px; align-items: center; margin-bottom: 12px; }
    .wa-section-title h2 { font-size: clamp(21px,1.8vw,26px); }
    .wa-section-title :is(img,span) { width: 44px; height: 44px; object-fit: contain; }
    .wa-section-title span { display: grid; place-items: center; border-radius: 12px; background: #fff2d1; }
    .wa-company .wa-summary { flex: 1; }
    .wa-company details { margin-top: 12px; }
    .wa-company summary { display: inline-flex; gap: 7px; align-items: center; color: #805200; font-size: 14px; font-weight: 650; }
    .wa-company summary::-webkit-details-marker { display: none; }
    .wa-company details[open] summary span:first-child, .wa-company details:not([open]) summary span:nth-child(2), .wa-company article:has(details[open]) .wa-summary { display: none; }
    .wa-company details[open] svg { transform: rotate(180deg); }
    .wa-company article:has(details[open]) { grid-column: 1/-1; border-color: #edc772; scroll-margin-top: 105px; }
    .wa-body { margin-top: 12px; max-width: 84ch; overflow-wrap: anywhere; }
    .wa-body, .wa-body :is(div,p,span,strong) { font: 400 16px/1.7 Inter,sans-serif !important; color: #405369 !important; text-align: left !important; }
    .wa-body :is(p,div) { margin-block: 10px !important; }
    .wa-body img { max-width: 100%; height: auto !important; }
    .wa-body a { text-decoration: underline; }
    .wa #team { scroll-margin-top: 96px; padding-block: var(--space); background: #f5f7fa; }
    .wa-team-heading { text-align: center; }
    .wa-team-heading .wa-label { justify-content: center; gap: 10px; margin-bottom: 7px; letter-spacing: .14em; }
    .wa-team-heading .wa-label::before, .wa-team-heading .wa-label::after {
        content: ''; width: 28px; height: 2px; background: var(--gold); box-shadow: none; transform: none; margin: 0;
    }
    .wa-team-heading h2 span { position: relative; color: inherit !important; letter-spacing: inherit; }
    .wa-team-heading h2 span::after {
        content: ''; position: absolute; left: 0; right: 0; bottom: -.19em; height: .23em;
        border-top: .11em solid var(--gold); border-radius: 50%; transform: rotate(-2deg);
    }
    .wa-filters {
        display: flex; justify-content: center; gap: 4px; flex-wrap: wrap;
        width: fit-content; max-width: 100%; margin: 22px auto 0; padding: 5px;
        background: white; border: 1px solid var(--line); border-radius: 16px;
    }
    .wa-filters button {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        background: transparent; border: none; border-radius: 11px; color: #344358;
        font-size: 14px; font-weight: 570; padding: 9px 13px; min-height: 42px;
    }
    .wa-filters button span {
        display: grid; place-items: center; background: #edf1f6; color: #495b73;
        font-size: 12px; font-weight: 650; min-width: 21px; height: 21px; border-radius: 20px; padding-inline: 5px;
    }
    .wa-filters button:hover { background: #fff5dc; }
    .wa-filters button[aria-pressed=true] { background: var(--ink); color: white; }
    .wa-filters button[aria-pressed=true] span { background: var(--gold); color: var(--ink); }
    .wa-filters button[aria-pressed=true] svg { color: var(--gold); }
    @media (max-width: 1040px) {
        .wa-filters { width: 100%; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .wa-filters button:first-child { grid-column: 1/-1; }
        .wa-filters button:not([aria-pressed=true]) { background: #f5f7fa; }
    }
    .wa-department { margin-top: 28px; }
    .wa-department h3 { display: flex; align-items: center; gap: 16px; font-size: clamp(19px,1.7vw,24px); letter-spacing: -.025em; text-align: center; }
    .wa-department h3::before, .wa-department h3::after { content: ''; flex: 1; height: 1px; background: #d7dfe8; }
    .wa-members { --columns: 5; --gap: 16px; display: flex; flex-wrap: wrap; justify-content: center; gap: var(--gap); margin-top: 14px; }
    .wa-person { width: calc((100% + var(--gap)) / var(--columns) - var(--gap)); display: flex; flex-direction: column; background: white; border-radius: 16px; overflow: hidden; padding: 0; border: 1px solid var(--line); }
    .wa-person:hover { border-color: #d69d22; }
    .wa-person img, .wa-initial { width: 100%; aspect-ratio: 7/8; object-fit: cover; object-position: center top; }
    .wa-initial { display: grid; place-items: center; background: #fff2d1; color: var(--ink); font-size: 55px; }
    .wa-name { display: grid; width: 100%; gap: 4px; padding: 9px 8px; text-align: center; border-top: 3px solid var(--gold); }
    .wa-name strong { overflow-wrap: anywhere; font-size: 16px; line-height: 1.3; color: var(--ink); }
    .wa-name span { font-size: 13px; color: #526176; }
    .wa dialog { width: min(660px,92vw); background: white; padding: 0; border: none; border-radius: 18px; margin: auto; }
    .wa dialog::backdrop { background: #0b1b31b8; }
    .wa dialog button { position: absolute; top: 10px; right: 10px; width: 36px; height: 36px; border: none; border-radius: 50%; background: #f5f7fa; }
    .wa-profile { display: grid; grid-template-columns: 38% 1fr; align-items: center; gap: 22px; padding: 32px; }
    .wa-profile h3 { font-size: 25px; margin-bottom: 8px; }
    .wa-profile p:not(:empty) { margin-top: 12px; white-space: pre-line; }
    .wa-avatar img { width: 100%; border-radius: 14px; }
    .wa-contact { background: var(--gold); padding-block: 28px; }
    .wa-contact .wa-wrap { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
    .wa-contact .wa-button { background: var(--ink); color: white; }
    .wa-contact .wa-button:hover { background: white; color: var(--ink); }
    @media (max-width: 1000px) {
        .wa-members { --columns: 3; }
        .wa-hero figure { margin-right: 0; }
    }
    @media (max-width: 760px) {
        .wa-wrap { width: calc(100% - 36px); }
        .wa-hero .wa-wrap { flex-direction: column; align-items: start; gap: 22px; padding-block: 22px; }
        .wa-hero figure { align-self: center; width: min(86%,310px); }
        .wa-hero figure img { aspect-ratio: 1.16; object-position: 50% 23%; }
        .wa-hero figcaption { left: -14px; bottom: 10px; font-size: 15px; padding: 8px 13px; }
        .wa-hero figcaption span { font-size: 12px; }
        .wa-lead nav { margin-bottom: 18px; }
        .wa h1 { font-size: clamp(35px,9.7vw,50px); }
        .wa-actions { gap: 7px; }
        .wa .wa-button { padding-inline: 10px; gap: 5px; font-size: 13px; }
        .wa-company, .wa-profile { grid-template-columns: 1fr; gap: 12px; }
        .wa-profile { padding: 23px; }
        .wa-avatar { max-width: 175px; }
        .wa-department { margin-top: 22px; }
        .wa-members { --columns: 2; --gap: 12px; }
        .wa-name strong { font-size: 14px; }
        .wa-name span { font-size: 12px; }
        .wa-filters { margin-top: 18px; }
        .wa-filters button { padding: 7px 4px; font-size: 13px; line-height: 1.3; }
    }
    @media (max-width: 480px) {
        .wa-filters button:not(:first-child) span { display: none; }
    }
</style>
