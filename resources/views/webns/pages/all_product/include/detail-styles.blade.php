<style>
    .ws-detail {
        --ink: #111f33;
        --gold: #ffc343;
        --muted: #4c5e73;
        --line: #e1e7ee;
        --space: clamp(24px, 2.6vw, 38px);
        padding-top: 28px;
        color: var(--ink);
        background: #fff;
    }
    .ws-detail, .ws-detail :is(h1,h2,h3,h4,p,section,span,strong,button,a,ul,ol,li) { font-family: Inter, "Segoe UI", sans-serif !important; }
    .ws-detail :is(h1,h2,h3,p,ul,ol) { margin: 0; }
    .ws-detail :is(h1,h2,h3) { font-weight: 710; color: var(--ink); letter-spacing: -.04em; line-height: 1.17; text-transform: none; text-wrap: balance; }
    .ws-detail h2 { font-size: clamp(26px,2.3vw,34px); }
    .ws-detail a { text-decoration: none; color: inherit; }
    .ws-detail :focus-visible { outline: 3px solid #297abd; outline-offset: 3px; }
    .ws-detail [hidden] { display: none !important; }
    .ws-wrap { width: min(1180px,90%); margin-inline: auto; }
    .ws-hero { background: linear-gradient(110deg,#fff 10%,#fffaf0 60%,#fff0ca); border-bottom: 1px solid #efe7d5; padding-block: 18px var(--space); }
    .ws-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 18px; }
    .ws-crumb a:hover { text-decoration: underline; }
    .ws-crumb span { color: var(--ink); font-weight: 650; }
    .ws-intro { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1.12fr); gap: 4%; align-items: center; }
    .ws-intro > :only-child { grid-column: 1/-1; max-width: 760px; }
    .ws-detail h1 { font-size: clamp(42px,4.4vw,64px); line-height: 1.08; letter-spacing: -.055em; overflow-wrap: anywhere; }
    .ws-intro .ws-title { margin-top: 10px; padding-left: 13px; border-left: 4px solid var(--gold); font-size: clamp(18px,1.6vw,23px); line-height: 1.3; color: #2d405a; font-weight: 610; letter-spacing: -.025em; }
    .ws-intro .ws-summary { margin-block: 13px; font-size: clamp(16px,1.23vw,18px); color: var(--muted); line-height: 1.65; text-wrap: pretty; }
    .ws-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .ws-intro .ws-actions { margin-top: 16px; }
    .ws-detail .ws-button { display: inline-flex; gap: 10px; align-items: center; justify-content: center; min-height: 45px; padding: 10px 18px; background: var(--gold); color: var(--ink); border: 1px solid transparent; border-radius: 9px; font-weight: 640; font-size: 15px; }
    .ws-detail .ws-outline { background: white; border-color: #d3dce7; }
    .ws-hero .ws-button:hover { background: var(--ink); color: white; }
    .ws-preview { background: white; border: 1px solid #eae1cf; border-radius: 20px; padding: 8px; }
    .ws-preview img { display: block; border-radius: 13px; width: 100%; height: auto; aspect-ratio: 3 / 1; object-fit: cover; object-position: center; }
    .ws-preview ul { list-style: none; padding: 13px 10px 7px; display: flex; gap: 12px; }
    .ws-preview li { display: flex; align-items: flex-start; gap: 7px; font-size: 13px; line-height: 1.45; font-weight: 570; color: #31445e; flex: 1; overflow-wrap: anywhere; }
    .ws-preview svg { color: #774b00; background: #fff1c7; padding: 3px; border-radius: 50%; flex-shrink: 0; }
    .ws-layout { display: grid; grid-template-columns: minmax(210px,24%) minmax(0,1fr); gap: 4%; padding-block: var(--space); align-items: start; }
    .ws-contents { position: sticky; top: 118px; border-radius: 16px; background: #f6f8fb; border: 1px solid var(--line); padding: 10px; max-height: calc(100dvh - 136px); overflow: auto; }
    .ws-contents strong { display: block; padding: 5px 12px 10px; color: #51627a; font-size: 12px; letter-spacing: .09em; text-transform: uppercase; }
    .ws-contents button { display: none; }
    .ws-contents a { display: flex; align-items: center; gap: 11px; padding: 9px 12px; border-radius: 9px; color: #38506c; font-size: 14px; font-weight: 560; }
    .ws-contents a::before { content: ''; width: 6px; height: 6px; border-radius: 50%; flex: none; background: #bdc9d8; }
    .ws-contents a:hover { background: #e7edf5; }
    .ws-contents a[aria-current] { background: var(--ink); color: white; }
    .ws-contents a[aria-current]::before { background: var(--gold); }
    .ws-article { min-width: 0; overflow-wrap: anywhere; }
    .ws-contents[hidden] + .ws-article { grid-column: 1/-1; max-width: 870px; margin-inline: auto; }
    .ws-article :is(h2,h3) { clear: both; scroll-margin-top: 125px; margin-bottom: 12px; }
    .ws-article h2::before { content: ''; display: inline-block; width: 7px; height: .72em; margin: 0 17px 0 5px; transform: skew(-22deg); background: #ffbf34; box-shadow: 9px 0 #ffe093; }
    .ws-copy { display: flow-root; font-size: 16px; color: #405269; line-height: 1.75; }
    .ws-copy :is(div,p,ol,ul,li,h2,h3,h4,span) { text-align: left !important; line-height: inherit !important; color: inherit !important; font-size: inherit !important; margin-inline: 0 !important; }
    .ws-copy :is(p,li) { margin-bottom: 10px !important; }
    .ws-copy li > p:last-child { margin-bottom: 0 !important; }
    .ws-copy li > :is(ol,ul) { margin-top: 8px; }
    .ws-copy :is(ol,ul) { padding-inline-start: 24px !important; margin-bottom: 13px; }
    .ws-copy li::marker { color: #946000; font-weight: 650; }
    .ws-copy strong { color: #1b314d; font-weight: 650; }
    .ws-copy a { color: #775000; text-decoration: underline; text-decoration-color: #ebaf32; text-underline-offset: 3px; }
    .ws-copy :is(h2,h3) { margin-top: 22px !important; padding-top: 18px; border-top: 1px solid var(--line); font-size: clamp(21px,1.9vw,28px) !important; line-height: 1.3 !important; letter-spacing: -.03em; }
    .ws-copy :is(h2,h3) :is(u,strong,span) { text-decoration: none !important; letter-spacing: inherit; font-weight: 680; }
    .ws-copy img { max-width: 100% !important; height: auto !important; border-radius: 12px; }
    .ws-copy img:not([style*="float"]) { display: block; margin: 16px auto !important; }
    .ws-copy img[style*="float"] { max-width: 45% !important; margin: 6px 0 15px 20px !important; }
    .ws-contact { padding-block: 25px; background: var(--ink); }
    .ws-contact .ws-wrap { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 18px; }
    .ws-contact h2 { color: white; }
    .ws-contact p { color: #d5dfeb; font-size: 15px; margin-top: 7px; }
    .ws-contact .ws-outline { color: white; background: transparent; border-color: #768497; }
    .ws-contact .ws-button:hover { background: white; color: var(--ink); }
    @media (max-width: 1040px) {
        .ws-preview ul { flex-direction: column; gap: 8px; }
    }
    @media (max-width: 820px) {
        .ws-intro, .ws-layout { grid-template-columns: minmax(0,1fr); gap: 17px; }
        .ws-layout { padding-top: 15px; }
        .ws-contents { top: 96px; z-index: 5; padding: 0; background: white; border-radius: 10px; }
        .ws-contents button { display: flex; width: 100%; padding: 12px 15px; align-items: center; gap: 10px; background: var(--ink); border: 0; color: white; font-size: 15px; font-weight: 600; }
        .ws-contents button svg { color: var(--gold); }
        .ws-contents button svg:last-child { margin-left: auto; }
        .ws-contents strong, .ws-contents button[aria-expanded=false] ~ #ws-links { display: none; }
        #ws-links { padding: 6px; }
        .ws-article :is(h2,h3) { scroll-margin-top: 155px; }
    }
    @media (max-width: 620px) {
        .ws-copy :is(ol,ul) { padding-inline-start: 20px !important; }
        .ws-wrap { width: calc(100% - 36px); }
        .ws-hero { padding-block: 15px 18px; }
        .ws-crumb { margin-bottom: 14px; gap: 7px; }
        .ws-detail h1 { font-size: clamp(35px,10vw,44px); }
        .ws-intro .ws-summary { margin-block: 12px; }
        .ws-intro .ws-actions { margin-top: 13px; }
        .ws-actions { width: 100%; gap: 7px; }
        .ws-detail .ws-button { font-size: 13px; padding: 9px 6px; gap: 5px; flex: auto; }
        .ws-preview ul { padding: 11px 7px 5px; }
        .ws-copy img[style] { float: none !important; display: block; width: 100% !important; max-width: 100% !important; margin: 16px auto !important; }
    }
</style>
