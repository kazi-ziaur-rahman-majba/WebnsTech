<style>
    .wn-contact { --line: #dfe6ef; --ink: #111f33; padding-top: 28px; color: var(--ink); overflow-wrap: anywhere; }
    .wn-contact, .wn-contact :is(a,span,h1,h2,p,strong,label,input,textarea,button) { font-family: Inter, "Segoe UI", sans-serif !important; }
    .wc-main { background: linear-gradient(115deg, #fffbf1, #fff6de 45%, #f6f8fb 90%); padding-block: clamp(28px,3vw,44px); border-bottom: 1px solid var(--line); }
    .wc-wrap { width: min(90%,1180px); margin-inline: auto; }
    .wc-columns { display: grid; grid-template-columns: 4fr 6fr; grid-template-rows: auto 1fr; column-gap: clamp(28px,5vw,76px); }
    .wn-contact :is(h1,h2) { margin: 0; color: var(--ink); font-weight: 700; letter-spacing: -.04em; line-height: 1.2; }
    .wn-contact h1 { font-size: clamp(36px,3.6vw,50px); margin: 12px 0 6px; }
    .wn-contact h2 { font-size: clamp(22px,2vw,28px); }
    .wn-contact a { color: inherit !important; text-decoration: none !important; }
    .wc-info { display: flex; flex-direction: column; }
    .wc-info nav { display: flex; gap: 10px; font-size: 13px; color: #53627a; }
    .wc-info nav span { font-weight: 620; color: var(--ink); }
    .wc-info p { font-size: 16px; color: #42536a; margin: 0; line-height: 1.55; }
    .wc-info address { display: grid; gap: 16px; margin: 22px 0; }
    .wc-info address a { display: flex; gap: 13px; align-items: flex-start; font-size: 15px; line-height: 1.5; color: #394c64 !important; }
    .wc-info address span { display: grid; place-items: center; flex: 0 0 42px; height: 42px; border-radius: 12px; background: #ffe6a4; color: var(--ink); }
    .wc-info address strong { display: block; color: var(--ink); font-weight: 660; }
    .wc-info address a:hover span { background: #ffc343; }
    .wc-info a:hover { text-decoration: underline !important; }
    .wc-map { position: relative; min-height: 160px; }
    .wc-map > div { position: absolute !important; inset: 0; padding: 0 !important; height: 100% !important; }
    .wc-map iframe { position: absolute; inset: 0; width: 100%; height: 100%; min-height: 160px; border: 1px solid #e4dece; border-radius: 16px; background: white; }
    @media(min-width: 993px) {
        .wc-columns form { grid-area: 1 / 2 / 3 / 3; }
    }
    .wc-columns form { background: white; border-radius: 20px; border: 1px solid var(--line); padding: clamp(20px,2.3vw,32px); margin: 0; }
    .wc-fields { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 15px 18px; margin: 22px 0 18px; }
    .wc-wide { grid-column: 1/-1; }
    .wc-fields label { display: grid; gap: 6px; font-size: 14px; font-weight: 590; color: var(--ink); text-transform: none; letter-spacing: 0; margin: 0; }
    .wc-fields :is(input,textarea) { width: 100%; min-width: 0; border: 1px solid #d5deea; border-radius: 9px; background: #fbfcfe; padding: 11px 13px; font-size: 15px; font-weight: 400; color: var(--ink); line-height: 1.45; }
    .wc-fields :is(input,textarea):focus { outline: 2px solid #efae23; outline-offset: 1px; background: white; }
    .wc-fields textarea { min-height: 106px; resize: vertical; }
    .wc-fields small { font-size: 12px; font-weight: 450; color: #586b82; }
    .wc-columns button, .wc-heading a { display: inline-flex; align-items: center; gap: 10px; color: var(--ink); font-size: 15px; font-weight: 640; }
    .wc-columns button { background: #ffc343; border: 0; padding: 12px 22px; border-radius: 9px; justify-content: center; }
    .wc-columns button:hover { background: #ffb51a; }
    .wc-success { background: #e5faf1; color: #126442; margin: 12px 0 0; padding: 12px; border-radius: 8px; }
    .wc-news { padding-block: 30px; }
    .wc-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
    .wc-heading a { white-space: nowrap; border-bottom: 2px solid #ffc343; }
    .wc-posts { display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 32px)/3); gap: 16px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 12px; scrollbar-width: thin; }
    .wc-posts a { scroll-snap-align: start; display: flex; gap: 14px; align-items: center; padding: 12px; border-radius: 14px; border: 1px solid var(--line); font-size: 15px; font-weight: 620; line-height: 1.5; }
    .wc-posts a:hover { border-color: #e6a72a; }
    .wc-posts img { width: 32%; height: 80px; object-fit: cover; border-radius: 8px; }
    .wc-posts span { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    @media(max-width: 992px) {
        .wc-columns { grid-template-columns: 1fr; grid-template-rows: auto; }
        .wc-map { height: 210px; margin-top: 20px; }
        .wc-info address { grid-template-columns: repeat(2,1fr); }
        .wc-info address a:last-child { grid-column: 1/-1; }
        .wc-posts { grid-auto-columns: calc(50% - 8px); }
    }
    @media(max-width: 620px) {
        .wc-wrap { width: calc(100% - 32px); }
        .wc-main { padding-block: 22px; }
        .wc-fields, .wc-info address { grid-template-columns: 1fr; gap: 14px; margin-block: 16px; }
        .wc-fields :is(input,textarea) { font-size: 16px; }
        .wc-columns form { padding: 18px 16px; }
        .wc-columns button { width: 100%; }
        .wc-posts { grid-auto-columns: 92%; }
    }
</style>
