<style>
    .sw-editor {
        --sw-line: #dee5ef;
        --sw-ink: #192d4a;
        --sw-space: clamp(14px, 1.6vw, 24px);
        max-width: 1190px;
        margin: 0 auto;
        padding: 14px 0 24px;
        container-type: inline-size;
        color: var(--sw-ink);
    }
    .sw-editor > form { background: #fff; border: 1px solid var(--sw-line); border-radius: 14px; box-shadow: 0 3px 12px #20385608; }
    .sw-editor .sw-heading, .sw-editor .sw-actions { display: flex; align-items: center; gap: 10px; padding: 14px var(--sw-space); flex-wrap: wrap; }
    .sw-editor .sw-heading { border-bottom: 1px solid var(--sw-line); }
    .sw-editor .sw-actions { border-top: 1px solid var(--sw-line); justify-content: flex-end; }
    .sw-editor .sw-back { display: grid; place-items: center; color: #405577; border: 1px solid var(--sw-line); border-radius: 8px; width: 34px; height: 34px; }
    .sw-editor .sw-back:hover { background: #f1f5fb; }
    .sw-editor h1, .sw-editor h2 { margin: 0; font-size: 20px; font-weight: 700; color: var(--sw-ink); }
    .sw-editor h2 { font-size: 16px; }
    .sw-editor .sw-id { color: #556880; font-size: 12px; padding: 2px 8px; background: #eef3f9; border-radius: 6px; }
    .sw-editor .sw-heading .sw-submit { margin-left: auto; }
    .sw-editor .sw-submit { border-radius: 8px; padding: 8px 16px; color: #322000; background: #ffb226; font-weight: 600; font-size: 14px; }
    .sw-editor .sw-submit:hover { background: #ffa20b; }
    .sw-editor .sw-body { display: grid; grid-template-columns: minmax(0,1fr); gap: 16px; padding: var(--sw-space); }
    .sw-editor .sw-grid { display: grid; gap: 14px 16px; grid-template-columns: minmax(0,1fr); }
    .sw-editor .sw-grid > * { min-width: 0; }
    .sw-editor .sw-media { align-items: end; }
    .sw-editor .sw-media img { height: 60px; width: 90px; object-fit: contain; }
    .sw-editor .form-label { display: block; margin: 0 0 6px; font-size: 13px; line-height: 18px; font-weight: 600; color: #2d405c; }
    .sw-editor .sw-body :is(input.form-control, textarea.form-control, .form-select) { font-size: 14px; border-radius: 8px; border: 1px solid #d7dfeb; color: var(--sw-ink); background-color: #fff; min-height: 39px; }
    .sw-editor .sw-body :is(input.form-control, textarea.form-control, .form-select):focus { border-color: #809cca; box-shadow: 0 0 0 3px #658dcc1c; }
    .sw-editor .sw-body .form-control::placeholder { color: #75859b; }
    .sw-editor .note-editor { margin-bottom: 0; }
    @container (min-width: 630px) {
        .sw-editor .sw-names { grid-template-columns: 1fr 2fr; }
        .sw-editor .sw-media { grid-template-columns: 1fr 1fr auto; }
        .sw-editor .sw-features { grid-template-columns: repeat(3, 1fr); }
    }
    @container (max-width: 490px) {
        .sw-editor .sw-heading { gap: 8px; }
        .sw-editor .sw-id { display: none; }
        .sw-editor h1 { font-size: 16px; }
        .sw-editor .sw-submit { padding: 8px 10px; font-size: 13px; }
        .sw-editor .sw-body { gap: 14px; }
    }
</style>
