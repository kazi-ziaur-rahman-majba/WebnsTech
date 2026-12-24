<style>
    .cr-detail-hero .cr-wrap { grid-template-columns: 1.35fr 1fr; padding-block: 12px; }
    .cr-detail-hero h1 { margin: 7px 0; }
    .cr-workspace { width: 100%; max-width: 400px; justify-self: center; }
    .cr-meta, .cr-meta li { display: flex; align-items: center; }
    .cr-meta { margin: 0; padding: 0; list-style: none; gap: 6px 0; flex-wrap: wrap; }
    .cr-meta li { gap: 6px; font-size: 15px; font-weight: 500; color: #374a61; }
    .cr-meta li + li::before { content: ""; height: 15px; width: 1px; background: #d9cfb7; margin: 0 6px 0 12px; }
    .cr-detail-hero .cr-actions { gap: 8px 14px; margin-top: 14px; }
    .cr-detail-hero .cr-actions p { font-size: 14px; }
    .cr-detail-hero time { font-weight: 650; color: var(--ink); }
    .cr-detail-hero .cr-button { min-width: 144px; }
    .cr-detail-hero nav a:hover { text-decoration: underline !important; }

    .cr-detail { display: grid; grid-template-columns: minmax(0, 1fr) minmax(350px, 32%); align-items: start; gap: 24px; padding-block: 28px 48px; }
    .cr-main { display: grid; grid-template-columns: 100%; gap: 24px; }
    .cr-main > *, .cr-summary { background: white; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 4px 14px #172e4a05; }
    .cr-summary { grid-column: 2; grid-row: 1; padding: 24px; }
    .cr-summary h2 { font-size: 22px; margin-bottom: 10px; }
    .cr-summary dl { margin: 0; }
    .cr-summary dl > div, .cr-share { display: flex; justify-content: space-between; gap: 12px; align-items: center; }
    .cr-summary dl > div { padding-block: 13px; font-size: 14px; border-bottom: 1px solid #e9edf2; }
    .cr-summary dt { display: flex; align-items: center; gap: 9px; color: #52647b; font-weight: 460; flex-shrink: 0; }
    .cr-summary dd { margin: 0; text-align: right; font-weight: 620; color: var(--ink); }
    .cr-media { overflow: hidden; }
    .cr-media :is(iframe, video, .cr-video-cover) { display: block; width: 100%; aspect-ratio: 16 / 9; border: 0; background: #0f2036; }
    .cr-media :is(.cr-video-cover, .cr-poster) { display: grid; position: relative; place-items: center; }
    .cr-media img { display: block; width: 100%; }
    .cr-poster { isolation: isolate; overflow: hidden; background: #111f33; }
    .cr-poster img:not(.cr-poster-backdrop) { height: auto; max-height: clamp(320px, 60vh, 400px); object-fit: contain; }
    .cr-poster .cr-poster-backdrop { position: absolute; inset: 0; z-index: -1; height: 100%; object-fit: cover; filter: blur(24px) brightness(.68); transform: scale(1.15); }
    .cr-media .cr-video-cover { background: radial-gradient(ellipse at top right, #365579, #10243f 75%); }
    .cr-video-cover img, .cr-youtube-preview { position: absolute; inset: 0; height: 100%; object-fit: cover; background-position: center; background-size: cover; }
    .cr-video-cover::after { content: ""; position: absolute; inset: 0; background: #07162955; }
    .cr-video-cover span, .cr-poster span { position: absolute; z-index: 1; display: flex; align-items: center; gap: 9px; border-radius: 30px; box-shadow: 0 3px 14px #0002; }
    .cr-video-cover span { background: var(--gold); color: var(--ink); padding: 12px 22px 12px 16px; }
    .cr-video-cover:hover span { background: #ffdb86; }
    .cr-poster span { right: 12px; top: 12px; background: #fff; color: var(--ink); padding: 7px 12px; font-size: 13px; }
    .cr-media-links { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 18px; font-size: 14px; }
    .cr-media-links a:hover { text-decoration: underline !important; }
    .cr-media a:focus-visible { outline: 3px solid var(--gold); outline-offset: -3px; }
    .cr-share { padding-top: 19px; gap: 6px; flex-wrap: wrap; font-size: 14px; font-weight: 600; }
    .cr-share span { margin-right: auto; }
    .cr-share a { display: grid; place-items: center; width: 34px; height: 34px; background: #f1f5f9; border-radius: 50%; }
    .cr-share a:hover { background: #ffe5a3; }

    .cr-description { padding: clamp(22px,2.5vw,36px); }
    .cr-copy, .cr-copy :is(p,li) { font-size: 16px; color: #42546b; line-height: 1.75; }
    .cr-copy > * + p { margin-top: 12px; }
    .cr-copy :is(strong,b) { font-weight: 650; color: var(--ink); }
    .cr-copy > :is(h1,h2,h3,h4,h5,h6) {
        color: var(--ink); font-size: 22px; font-weight: 680; line-height: 1.35;
        margin: 28px 0 12px; letter-spacing: -.025em; border-left: 4px solid var(--gold); padding-left: 12px;
    }
    .cr-copy > :first-child { margin-top: 0; }
    .cr-copy :is(ul,ol) { padding-left: 1.25em; }
    .cr-copy li { padding-left: 4px; }
    .cr-copy li + li { margin-top: 8px; }
    .cr-copy ul li::marker { color: #dda11a; }
    .cr-copy :is(img,video,iframe) { max-width: 100%; }
    .cr-copy :is(figure,pre,table) { display: block; max-width: 100%; overflow-x: auto; }
    .cr-description .cr-copy a { color: #235c91 !important; text-decoration: underline !important; }
    .cr-description .cr-actions { border-top: 1px solid var(--line); margin-top: 26px; padding-top: 22px; justify-content: space-between; }

    @media(min-width: 901px) and (min-height: 640px) {
        .cr-summary { position: sticky; top: 120px; }
    }
    @media(max-width: 900px) {
        .cr-detail { grid-template-columns: 100%; gap: 16px; padding-block: 18px 28px; }
        .cr-main { display: contents; }
        .cr-description { order: 1; }
        .cr-summary { grid-column: 1; grid-row: auto; padding: 18px; }
        .cr-summary dl { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 0 18px; }
        .cr-summary dl > div { padding-block: 9px; }
        .cr-summary dl > .cr-deadline { display: none; }
        .cr-summary h2 { margin-bottom: 6px; }
        .cr-share { padding-top: 14px; }
    }
    @media(max-width: 800px) {
        .cr-detail-hero .cr-wrap { grid-template-columns: 100%; padding-block: 14px; }
        .cr-workspace { display: none; }
        .cr-detail-hero .cr-actions { margin-top: 12px; gap: 8px 10px; }
        .cr-detail-hero .cr-button { min-width: 120px; }
        .cr-meta li, .cr-detail-hero .cr-actions p { font-size: 13px; }
        .cr-meta li + li::before { margin: 0 3px 0 10px; }
    }
    @media(max-width: 640px) {
        .cr-summary dl { gap: 0 10px; }
        .cr-summary dl > div { display: block; font-size: 13px; }
        .cr-summary dt { gap: 5px; font-size: 12px; }
        .cr-summary dt svg { width: 15px; }
        .cr-summary dd { text-align: left; margin-top: 3px; font-size: 14px; }
        .cr-video-cover span { bottom: 12px; font-size: 13px; padding: 6px 14px 6px 9px; }
        .cr-video-cover span svg { width: 21px; }
        .cr-media-links { font-size: 13px; padding: 10px 12px; }
        .cr-poster span { position: static; border-radius: 0; width: 100%; justify-content: center; box-shadow: none; }
        .cr-description { padding: 19px; }
        .cr-copy, .cr-copy :is(p,li) { font-size: 15px; line-height: 1.65; }
        .cr-copy > :is(h1,h2,h3,h4,h5,h6), .cr-summary h2 { font-size: 20px; }
    }
    @media(max-width: 365px) {
        .cr-share span { flex-basis: 100%; }
        .cr-detail-hero .cr-button { min-width: 0; }
        .cr-description .cr-actions { gap: 7px; }
        .cr-description .cr-actions a { gap: 4px; font-size: 13px; }
    }
</style>
