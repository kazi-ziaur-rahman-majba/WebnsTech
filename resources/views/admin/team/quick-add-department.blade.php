<style>
    #quickDeptOpen {
        display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px;
        border: 1px solid #f6d6aa; border-radius: 6px; background: #fff8ed;
        color: #914608; font-size: 13px; font-weight: 600;
    }
    #quickDeptOpen:hover { background: #ffedce; }
    #quickAddDeptModal:not([open]) { display: none; }
    #quickAddDeptModal {
        width: min(440px, calc(100% - 32px)); max-height: calc(100% - 32px);
        margin: auto; padding: 0; border: 0; border-radius: 16px;
        background: #fff; color: #172339; box-shadow: 0 20px 70px #07122340;
        overflow: auto; overscroll-behavior: contain;
    }
    #quickAddDeptModal::backdrop { background: rgba(15, 23, 42, .46); backdrop-filter: blur(2px); }
    #quickAddDeptForm { margin: 0; }
    #quickAddDeptForm header, #quickAddDeptForm footer {
        display: flex; align-items: center; gap: 12px; padding: 18px 22px;
    }
    #quickAddDeptForm header { border-bottom: 1px solid #e6eaf0; }
    #quickAddDeptForm h2 { margin: 0; font-size: 18px; font-weight: 700; line-height: 1.3; }
    #quickAddDeptForm .fe-users {
        display: grid; place-items: center; flex: none; width: 38px; height: 38px;
        color: #ae5606; background: #fff1d9; border-radius: 11px; font-size: 19px;
    }
    #quickAddDeptForm .quick-dept-close {
        margin-left: auto; background: transparent; color: #526176;
        border: 0; border-radius: 8px; padding: 8px; font-size: 18px; line-height: 1;
    }
    #quickAddDeptForm .quick-dept-close:hover { background: #f1f5f9; }
    #quickAddDeptForm .quick-dept-fields { display: grid; gap: 16px; padding: 22px; }
    #quickAddDeptForm label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; }
    #quickAddDeptForm input[type="text"] {
        display: block; width: 100%; height: 42px; padding: 8px 12px; border: 1px solid #cad3de;
        border-radius: 8px; background: white; color: #172339; font-size: 14px;
    }
    #quickAddDeptForm input:focus { outline: 3px solid #ffeed6; border-color: #df8415; }
    #quickDeptError { margin: 0; color: #a52121; font-size: 14px; }
    #quickAddDeptForm footer { justify-content: flex-end; background: #f8fafc; border-top: 1px solid #e6eaf0; }
    #quickAddDeptForm footer button {
        min-height: 40px; padding: 8px 16px; border: 1px solid #d3dae4;
        border-radius: 8px; background: white; color: #334155; font-weight: 600; font-size: 14px;
    }
    #quickAddDeptForm footer button:hover { background: #edf1f6; }
    #quickAddDeptForm #quickDeptSaveBtn { background: #f9a027; color: #291b07; border-color: #f9a027; }
    #quickAddDeptForm #quickDeptSaveBtn:hover { background: #f7941d; }
    #quickAddDeptForm button:disabled { opacity: .65; cursor: wait; }
    @media (max-width: 480px) {
        #quickAddDeptForm header, #quickAddDeptForm footer, #quickAddDeptForm .quick-dept-fields { padding: 16px; }
        #quickAddDeptForm input[type="text"] { font-size: 16px; }
    }
</style>

<dialog id="quickAddDeptModal" aria-labelledby="quickDeptTitle">
    <form id="quickAddDeptForm" action="{{ route('team-departments.store', [], false) }}" method="POST">
        @csrf
        <header>
            <i class="fe fe-users" aria-hidden="true"></i>
            <h2 id="quickDeptTitle">Quick Add Department</h2>
            <button type="button" class="quick-dept-close" aria-label="Close" data-dismiss-dept>
                <i class="fe fe-x" aria-hidden="true"></i>
            </button>
        </header>
        <div class="quick-dept-fields">
            <div>
                <label for="quickDeptName">Department Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="quickDeptName" placeholder="e.g. Support Team" maxlength="255" required autofocus>
            </div>
            <div>
                <label for="quickDeptSubtitle">Section Subtitle <span class="text-muted fw-normal">(optional)</span></label>
                <input type="text" name="subtitle" id="quickDeptSubtitle" value="OUR TEAM MEMBERS" maxlength="255">
            </div>
            <p id="quickDeptError" role="alert" hidden></p>
        </div>
        <footer>
            <button type="button" data-dismiss-dept>Cancel</button>
            <button type="submit" id="quickDeptSaveBtn">Add &amp; Select</button>
        </footer>
    </form>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('quickAddDeptModal');
        const form = document.getElementById('quickAddDeptForm');
        const select = document.getElementById('departmentSelect');
        const error = document.getElementById('quickDeptError');
        const save = document.getElementById('quickDeptSaveBtn');
        const fallbackError = 'Could not add the department. Please try again.';

        document.getElementById('quickDeptOpen').addEventListener('click', () => {
            form.reset();
            error.hidden = true;
            dialog.showModal();
        });
        dialog.addEventListener('click', event => {
            if (!save.disabled && (event.target === dialog || event.target.closest('[data-dismiss-dept]'))) {
                dialog.close();
            }
        });
        dialog.addEventListener('cancel', event => {
            if (save.disabled) event.preventDefault();
        });

        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (save.disabled) return;
            const body = new FormData(form);
            error.hidden = true;
            for (const control of form.elements) control.disabled = true;
            save.textContent = 'Adding…';
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                    signal: AbortSignal.timeout?.(15000),
                });
                const data = await response.json();
                if (!response.ok || !data.department?.name) {
                    error.textContent = data.errors?.name?.[0] || data.errors?.subtitle?.[0] || fallbackError;
                    error.hidden = false;
                    return;
                }
                const name = data.department.name;
                select.add(new Option(name, name, false, true));
                select.dispatchEvent(new Event('change', { bubbles: true }));
                dialog.close();
                select.focus();
                document.dispatchEvent(new CustomEvent('app:toast', {
                    detail: { type: 'success', message: 'Department "' + name + '" added and selected.' }
                }));
            } catch {
                error.textContent = fallbackError;
                error.hidden = false;
            } finally {
                for (const control of form.elements) control.disabled = false;
                save.textContent = 'Add & Select';
                if (dialog.open) form.elements.namedItem('name').focus();
            }
        });
    })();
</script>
