<style>
    .wn-career { --ink: #111f33; --gold: #ffc343; --line: #dfe6ef; background: #f5f7fa; color: var(--ink); padding-top: 28px; overflow-wrap: anywhere; }
    .wn-career, .wn-career :is(h1,h2,h3,p,span,li,a) { font-family: Inter, "Segoe UI", sans-serif !important; }
    .cr-wrap { width: min(92%,1440px); margin: auto; }
    .wn-career :is(h1,h2,h3) { font-weight: 690; color: var(--ink); line-height: 1.17; letter-spacing: -.035em; margin: 0; }
    .wn-career p { color: #495c73; line-height: 1.6; margin: 0; }
    .wn-career a:not(.page-link) { color: var(--ink) !important; text-decoration: none !important; font-weight: 590; }
    .cr-hero { background: linear-gradient(110deg,#fffcf6,#fff1cf); border-bottom: 1px solid #f3e6cc; }
    .cr-hero .cr-wrap { display: grid; grid-template-columns: 1.1fr 1fr; align-items: center; gap: 4%; padding-block: clamp(16px,1.85vw,26px); }
    .cr-hero nav { display: flex; align-items: center; gap: 7px; font-size: 13px; color: #51627a; }
    .cr-hero nav svg { transform: rotate(-90deg); color: #896311; }
    .cr-hero h1 { font-size: clamp(33px,3vw,42px); line-height: 1.12; margin: 13px 0 11px; }
    .cr-hero p { max-width: 490px; font-size: 15px; text-wrap: pretty; }
    .cr-photo { position: relative; isolation: isolate; }
    .cr-photo::before { content: ""; position: absolute; z-index: -1; inset: 28% -6px -6px 48%; background: var(--gold); border-radius: 20px; }
    .cr-hero img { display: block; width: 100%; height: clamp(275px,22vw,315px); object-fit: cover; object-position: center 40%; border-radius: 20px; }
    .cr-actions, .cr-actions a, .cr-head, .cr-head nav, .cr-job, .cr-job ul, .cr-job li, .cr-button { display: flex; align-items: center; flex-wrap: wrap; }
    .cr-actions { gap: 12px; margin-top: 20px; }
    .cr-hero .cr-actions { gap: 11px; margin-top: 18px; }
    .cr-actions a, .cr-button { font-size: 15px; gap: 9px; }
    .cr-button { background: var(--gold); padding: 11px 18px; border-radius: 9px; justify-content: center; }
    .cr-button:hover { background: #ffb31e; }
    .cr-actions a { min-height: 44px; padding: 0 17px; border-radius: 9px; justify-content: center; flex-wrap: nowrap; }
    .cr-actions a:not(.cr-button) { background: #fff; border: 1px solid #d2dbe6; }
    .cr-actions a:not(.cr-button):hover { border-color: #e5ac2b; background: #fff8e5; }
    .wn-career #jobs { scroll-margin-top: 106px; padding-block: clamp(20px,2vw,28px); }
    .cr-head { justify-content: space-between; gap: 11px; margin-bottom: 14px; }
    .cr-head h2 { font-size: clamp(25px,2.25vw,32px); }
    .cr-head h2 span { display: inline-block; vertical-align: middle; background: #ffe5a3; color: var(--ink) !important; font-size: 15px; padding: 5px 10px; border-radius: 9px; letter-spacing: 0; }
    .cr-head nav { gap: 3px; background: #e8edf4; padding: 4px; border-radius: 12px; }
    .cr-head nav a { background: transparent; border: 1px solid transparent; padding: 7px 12px; font-size: 14px; border-radius: 10px; }
    .cr-head nav a:hover { background: white; }
    .cr-job:hover { border-color: #ecb438; }
    .wn-career .cr-head nav a[aria-current] { color: #fff !important; background: var(--ink); border-color: var(--ink); }
    .cr-job { background: #fff; padding: 17px 20px; border-radius: 16px; border: 1px solid var(--line); justify-content: space-between; gap: 16px; }
    .cr-job + .cr-job, .cr-job + nav { margin-top: 11px; }
    .cr-job > div:first-child { flex: 1 1 380px; min-width: 0; }
    .cr-role { display: grid; align-items: center; grid-template-columns: 60px minmax(0,1fr); gap: 9px 18px; }
    .cr-symbol { width: 100%; grid-row: 1/3; }
    .cr-role ul { grid-column: 2; }
    .cr-job h3 { font-size: clamp(21px,1.7vw,25px); margin: 3px 0 0; }
    .cr-tag { display: block; color: #526681; font-weight: 610; font-size: 13px; }
    .cr-job ul { padding: 0; margin: 0; gap: 8px 18px; list-style: none; }
    .cr-job li, .cr-end p { color: #495c73; font-size: 14px; }
    .cr-job li { gap: 7px; flex-wrap: nowrap; }
    .cr-job li svg { flex-shrink: 0; }
    .cr-end { display: flex; align-items: center; gap: 24px; }
    .cr-end time { display: block; }
    @media (min-width: 801px) and (max-width: 1050px) {
        .cr-end { flex-direction: column; gap: 8px; }
        .cr-end time { display: inline; }
    }
    .cr-end time { font-weight: 610; color: var(--ink); }
    @media(max-width: 800px) {
        .cr-wrap { width: calc(100% - 34px); }
        .cr-hero .cr-wrap { grid-template-columns: 1fr; gap: 15px; }
        .cr-hero img { height: clamp(165px,48vw,275px); border-radius: 14px; }
        .cr-hero h1 { font-size: 32px; }
        .cr-actions { margin-top: 16px; gap: 9px; }
        .cr-hero .cr-actions { margin-top: 15px; gap: 8px; }
        .cr-actions a { padding-inline: 11px; gap: 6px; }

        .cr-job { display: block; padding: 14px; }
        .cr-role { grid-template-columns: 46px minmax(0,1fr); gap: 12px; }
        .cr-symbol { grid-row: 1; }
        .cr-job ul { grid-column: 1/-1; display: grid; grid-template-columns: 1.2fr 1fr; gap: 8px; }
        .cr-job li { font-size: 13px; gap: 5px; }
        .cr-job li svg { width: 16px; }
        .cr-end p { font-size: 13px; }
        .cr-head nav a { font-size: 13px; padding: 8px; }
        .cr-photo { margin-right: 5px; }
        .cr-end { display: flex; align-items: center; flex-wrap: wrap; justify-content: space-between; gap: 10px; border-top: 1px solid var(--line); padding-top: 11px; margin-top: 12px; }
        .cr-button, .cr-actions a { font-size: 14px; }
        .cr-button { padding: 10px 13px; }
    }
    @media(max-width: 360px) {
        .cr-head nav a { font-size: 12px; padding: 8px 5px; }
        .cr-actions a { font-size: 13px; gap: 4px; padding-inline: 6px; }
        .cr-hero h1 { font-size: 28px; }
    }
</style>
