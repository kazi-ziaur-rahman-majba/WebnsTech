@php
    $status = session('status');
    $notices = [
        'error' => session('error'),
        'success' => session('success'),
        'message' => session('message'),
        'status' => match ($status) {
            'password-updated' => __('Password updated successfully.'),
            'profile-updated' => __('Profile updated successfully.'),
            'verification-link-sent' => __('A new verification link has been sent to your email address.'),
            default => $status,
        },
    ];
    $notices = array_unique(array_filter($notices, fn ($text) => is_string($text) && trim($text) !== ''));
@endphp
@if($notices || ($interactive ?? false))
    <style>
        #app-toasts {
            position: fixed;
            top: max(9px, env(safe-area-inset-top));
            right: 16px;
            z-index: 1000000;
            display: grid;
            justify-items: end;
            gap: 8px;
            width: min(420px, calc(100% - 32px));
            pointer-events: none;
        }
        #app-toasts .app-toast {
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 100%;
            box-sizing: border-box;
            padding: 12px 10px 12px 14px;
            border: 1px solid #cce9db;
            border-left: 4px solid #169663;
            border-radius: 12px;
            background: #fff;
            color: #18334a;
            box-shadow: 0 8px 28px #142e4c24;
            font-size: 14px;
            line-height: 1.5;
            font-weight: 500;
            pointer-events: auto;
        }
        #app-toasts span { min-width: 0; overflow-wrap: anywhere; }
        #app-toasts svg { flex: none; box-sizing: border-box; padding: 6px; background: #e3f7ed; border-radius: 50%; color: #08794b; }
        #app-toasts .app-toast-error { border-color: #f7d4d4; border-left-color: #d33939; }
        #app-toasts .app-toast-error svg { background: #fff0ef; color: #be3030; }
        #app-toasts button { flex: none; width: 32px; height: 32px; padding: 0; border: 0; border-radius: 8px; background: transparent; color: #52677b; font-size: 22px; line-height: 1; cursor: pointer; }
        #app-toasts button:hover, #app-toasts button:focus-visible { background: #edf2f7; color: #142e4c; }
    </style>
    <div id="app-toasts">
        @foreach($notices as $key => $text)
            @include('include.toast', ['type' => $key === 'error' ? 'error' : 'success', 'text' => $text])
        @endforeach
    </div>
    @if($interactive ?? false)
        @foreach(['success', 'error'] as $type)
            <template id="app-toast-{{ $type }}">
                @include('include.toast', ['type' => $type, 'text' => ''])
            </template>
        @endforeach
    @endif
    <script>
        (() => {
            const stack = document.getElementById('app-toasts');
            function bind(toast) {
                let timer;
                const pause = () => clearTimeout(timer);
                const dismiss = () => {
                    pause();
                    toast.remove();
                };
                const start = () => {
                    pause();
                    if (!toast.matches(':hover, :focus-within')) timer = setTimeout(dismiss, 4000);
                };
                toast.querySelector('button').addEventListener('click', dismiss);
                toast.addEventListener('mouseenter', pause);
                toast.addEventListener('mouseleave', start);
                toast.addEventListener('focusin', pause);
                toast.addEventListener('focusout', start);
                start();
            }
            // Start after the admin loading overlay clears.
            window.addEventListener('load', () => Array.from(stack.children).forEach(bind), { once: true });
            @if($interactive ?? false)
                document.addEventListener('app:toast', ({ detail }) => {
                    const type = detail.type === 'error' ? 'error' : 'success';
                    const toast = document.getElementById('app-toast-' + type).content.firstElementChild.cloneNode(true);
                    toast.querySelector('span').textContent = detail.message;
                    stack.append(toast);
                    if (document.readyState === 'complete') bind(toast);
                });
            @endif
        })();
    </script>
@endif
