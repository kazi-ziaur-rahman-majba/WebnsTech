<style>
    #wrapper, #wrapper :is(#nav, .top-navbar-bar, footer) :is(a, button, p, input, span) { font-family: Inter, "Segoe UI", sans-serif !important; }
    /* The header is sticky and already occupies its own row. */
    #wrapper .top-navbar-bar { background: #111f33; padding-inline: max(5%, (100% - 1180px)/2); }
    #wrapper .top-bar-contact { gap: 20px !important; }
    #wrapper .top-bar-contact a { color: #f4f7fb !important; font-weight: 500; }
    #wrapper .top-bar-contact-icon { color: #ffc343; background: transparent; }
    #wrapper .top-social-circle { color: #edf2fc !important; background: transparent; width: 24px; height: 24px; }
    #wrapper .top-social-circle:hover { background: #ffffff1a; color: #ffc343 !important; }
    #wrapper #nav .nav-links > li > :is(a,button) { font-size: clamp(13px,1.05vw,15px); font-weight: 530; color: #1b2a3d !important; }
    #wrapper #nav .get-demo-btn { box-shadow: 0 2px 4px #a977131f, inset 0 1px 0 #ffffff50; border-radius: 8px; background: #ffc343 !important; color: #161e2c !important; border: none !important; padding: 9px 16px !important; }
    #wrapper #nav .nav-links > li > .get-demo-btn:hover { color: white !important; background: #161e2c !important; }
    #wrapper #nav .searchbutton { display: grid; place-items: center; background: #f4f6f9; border: none; border-radius: 8px; color: #161e2c; }
    #wrapper #nav .nav-links > li > a[aria-current="page"] { box-shadow: inset 0 -2px #ffc343; }
    #wrapper #nav { background: #fff !important; box-shadow: 0 1px 0 #161e2c12; backdrop-filter: none !important; }
    @media (min-width: 1200px) {
        #wrapper #nav { padding-inline: max(5%, (100% - 1180px)/2) !important; }
        #wrapper #nav .nav-links { gap: clamp(14px, 1.45vw, 22px); }
    }
    @media (max-width: 992px) {
        #wrapper #nav { height: 66px !important; padding: 0 18px !important; top: 28px !important; }
        #wrapper #nav .logo { height: auto; padding: 0; }
        #wrapper #nav .nav-links { height: 100dvh; max-width: min(84vw, 300px); overflow-y: auto; padding: 64px 24px 32px; }
        #wrapper #nav .navOpenBtn, #wrapper #nav #searchIcon { margin: 0; width: 34px; }
        #wrapper #nav .nav-links { background: white; box-shadow: 6px 0 30px #19233420; gap: 6px !important; }
        #wrapper #nav .nav-links > li { width: 100%; }
        #wrapper #nav .nav-links > li > a { display: inline-block; padding-block: 9px; }
        #wrapper #nav .navCloseBtn { color: #161e2c; }
        #wrapper #nav .header-social-icon { margin: 14px 0 0 !important; border-top: 1px solid #e4e7eb; }
        #wrapper #nav .header-social-icon ul { padding: 12px 0; justify-content: flex-start; gap: 5px; }
        #wrapper #nav .menu-copyright { margin: 8px 0 0 !important; }
        #wrapper #nav .search-box form { position: relative; }
        #wrapper #nav .search-box button { position: absolute; top: 15px; right: 0; height: 42px; width: 44px; }
        #wrapper #nav .search-box input { padding: 8px 44px 8px 12px; height: 42px; }
        #wrapper #nav .search-box svg { position: static; padding: 0; transform: none; color: #161e2c; }
        #wrapper .top-bar-social { display: none !important; }
        #wrapper .top-navbar-bar { height: 28px; padding: 0 6px; font-size: clamp(11px, 3vw, 13px); }
        #wrapper .top-bar-contact { margin: auto; gap: 14px !important; }
    }
    .wn-icon { display: inline-block; vertical-align: middle; flex-shrink: 0; pointer-events: none; }
    /* Footer */
    #wrapper .wn-back { display: none; }
    #wrapper footer .footer-subscribe > div:last-child { display: flex; align-items: center; gap: 10px; }
    #wrapper footer .footer-subscribe > div:last-child img { height: auto !important; max-height: 54px; }
    #wrapper footer .footer-subscribe > div:last-child a { min-width: 0; }
    #gotoTop { background: #161e2c !important; color: white !important; }
    #wrapper footer .container { width: min(1180px,90%); max-width: none; padding-inline: 0; }
    #wrapper footer .footer-widgets-wrap { padding-block: 31px !important; }
    #wrapper footer .footer-contact { font-size: 14px; line-height: 1.75 !important; }
    #wrapper footer .footer-contact .black-text { font-size: 17px !important; margin: 14px 0 4px; }
    #wrapper footer .footer-widgets-wrap .nav-item { align-items: center; }
    #wrapper footer .nav-item img, #wrapper footer hr { display: none; }
    #wrapper footer .nav-item a:hover { color: #875900 !important; }
    #wrapper footer .subscription .input-group { border: 1px solid #d7dde4; border-radius: 9px; overflow: hidden; }
    #wrapper footer .subscription :is(.form-control,.input-group-text) { border: 0; background: white; }
    #wrapper footer .subscription button { background: #ffc343 !important; color: #161e2c !important; border-radius: 0; padding: 11px 14px; font-weight: 600; }
    #wrapper footer #top-bar, #wrapper footer #top-bar .container { background: transparent; margin: 0; width: 100%; }
    #wrapper footer #top-social { display: flex; gap: 10px; }
    #wrapper footer #top-social li { border: 0; }
    #wrapper footer #top-social a, #wrapper footer #top-social .ts-icon { width: 30px !important; height: 30px; display: grid; place-items: center; color: #243042; border-radius: 50%; }
    #wrapper footer #top-social a:hover .ts-icon { color: white; background: #161e2c; }
    #wrapper footer #top-social .ts-text { position: absolute; clip-path: inset(50%); }
    #wrapper footer .footer-term, #wrapper footer .footer-copyright { font-size: 13px !important; }
    @media (max-width: 992px) {
        #gotoTop { display: none !important; }
        #wrapper .wn-back { display: flex; justify-content: center; align-items: center; gap: 8px; color: #161e2c; background: #fff5dc; padding-block: 12px; font-size: 14px; font-weight: 600; }
    }
    @media (max-width: 767px) {
        #wrapper footer .footer-subscribe > div:last-child { justify-content: center; }
        #wrapper footer .footer-widgets-wrap { padding-block: 19px !important; }
        #wrapper footer .gutter-50 > div:nth-child(-n+2) { width: 50%; }
        #wrapper footer .gutter-50 { --bs-gutter-x: 12px; --bs-gutter-y: 0; row-gap: 17px; margin-top: 17px; }
        #wrapper footer .gutter-50 > div, #wrapper footer .gutter-50 .widget, #wrapper footer .footer-subscribe { padding-block: 0 !important; margin-block: 0 !important; }
        #wrapper footer .nav-item { justify-content: center; }
        #wrapper footer .footer-widgets-wrap .navbar-nav { padding: 0; margin: 0; }
        #wrapper footer .gutter-50 .widget > p { margin-bottom: 6px; }
        #wrapper footer .bottom-footer-terms { text-align: center; }
        #wrapper footer .subscription .input-group-text { padding-inline: 6px; }
        #wrapper footer .subscription button { padding-inline: 10px; }
    }

</style>
