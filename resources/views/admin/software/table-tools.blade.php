<style>
    .software-list { container-type: inline-size; }
    .software-list .sw-tools {
        display: grid;
        grid-template-columns: auto auto minmax(180px, 1fr);
        align-items: center;
        gap: 12px 16px;
        margin-bottom: 12px;
    }
    .software-list .sw-tools label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 !important;
        font-size: 13px;
        font-weight: 500;
    }
    .software-list .sw-tools :is(select, input, button.btn) {
        height: 38px;
        margin: 0;
        border: 1px solid #d8e1ed;
        border-radius: 8px;
        font-size: 13px;
        color: #263d5e !important;
        background-color: white;
        box-shadow: 0 1px 2px #132e5006;
    }
    .software-list .sw-tools .dataTables_length select {
        width: 76px !important;
        padding: 0 27px 0 12px;
        cursor: pointer;
    }
    .software-list .sw-tools .dt-buttons { display: flex; gap: 8px; margin: 0; }
    .software-list .sw-tools .dt-buttons > .btn-group { margin: 0; }
    .software-list .sw-tools button.btn {
        padding: 0 12px;
        margin: 0 !important;
        font-weight: 500;
        border-radius: 8px !important;
        background: #f8faff;
    }
    .software-list .sw-tools button.btn span { display: inline-flex; align-items: center; gap: 6px; vertical-align: middle; }
    .software-list .sw-tools i { font-size: 17px; line-height: 1; }
    .software-list .sw-tools button.buttons-copy { background: #f1f6ff; border-color: #d6e4fd; color: #285cb2 !important; }
    .software-list .sw-tools button.buttons-excel { background: #edf9f3; border-color: #cdecdc; color: #10754b !important; }
    .software-list .sw-tools button.buttons-pdf { background: #fff4f3; border-color: #ffdbd7; color: #b43634 !important; }
    .software-list .sw-tools .buttons-colvis { width: 100%; }
    .software-list .ri-layout-column-line { color: #556481; }
    .software-list .sw-tools button.btn:hover, .software-list .sw-tools button[aria-expanded="true"] {
        border-color: currentColor;
        box-shadow: 0 2px 5px #18365a10;
    }
    .software-list .dt-button-collection { min-width: 180px; }
    .software-list .dt-button-collection .dropdown-menu { min-width: 180px; padding: 6px; border-radius: 10px; box-shadow: 0 6px 20px #1b35551c; }
    .software-list .dt-button-collection .dropdown-item { display: flex; align-items: center; justify-content: space-between; border-radius: 6px; padding: 7px 10px; font-size: 13px; }
    .software-list .dt-button-collection .dropdown-item.active { color: #1b4468 !important; background: white; }
    .software-list .dt-button-collection .dropdown-item:hover { background: #f0f6ff; }
    .software-list .dt-button-collection .dropdown-item.active::after { content: '✓'; color: #138456; }
    .software-list .sw-tools :is(select, input, button.btn):focus-visible {
        border-color: #6285b6;
        box-shadow: 0 0 0 3px #5988ce24;
    }
    .software-list .sw-tools .dataTables_filter { justify-self: end; width: min(100%, 270px); }
    .software-list .sw-tools .dataTables_filter label { position: relative; width: 100%; }
    .software-list .sw-tools .ri-search-line { position: absolute; left: 12px; color: #6c809b; pointer-events: none; }
    .software-list .sw-tools .dataTables_filter input { width: 100%; margin: 0; padding-left: 37px; }
    @container (max-width: 770px) {
        .software-list .sw-tools { grid-template-columns: auto minmax(0, 1fr); gap: 10px; }
        .software-list .sw-tools .dataTables_filter { width: 100%; grid-area: 1 / 2; }
        .software-list .sw-tools .dt-buttons { grid-column: 1 / -1; width: 100%; }
        .software-list .sw-tools .dt-button-collection { left: auto !important; right: 0; }
    }
    @container (max-width: 430px) {
        .software-list .sw-tools .dt-buttons { display: grid; grid-template-columns: 1fr 1fr; }
        .software-list .sw-tools .dataTables_length label { font-size: 0; gap: 0; }
        .software-list .sw-tools button.btn { padding: 0 6px; }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        $('#software-table').DataTable({
            responsive: true,
            pageLength: 25,
            search: { search: new URLSearchParams(window.location.search).get('q') || '' },
            columnDefs: [{ targets: 2, responsivePriority: 1 }],
            dom: "<'sw-tools'lBf><'table-responsive'tr><'row'<'col-md-5'i><'col-md-7'p>>",
            language: {
                lengthMenu: 'Rows _MENU_',
                search: '<i class="ri-search-line" aria-hidden="true"></i><span class="visually-hidden">Search software</span>',
                searchPlaceholder: 'Search software…'
            },
            buttons: {
                dom: { button: { className: 'btn' } },
                buttons: [
                    { extend: 'copy', text: '<i class="ri-file-copy-line" aria-hidden="true"></i>Copy' },
                    { extend: 'excel', text: '<i class="ri-file-excel-line" aria-hidden="true"></i>Excel' },
                    { extend: 'pdf', text: '<i class="ri-file-pdf-line" aria-hidden="true"></i>PDF' },
                    { extend: 'colvis', text: '<i class="ri-layout-column-line" aria-hidden="true"></i>Columns' }
                ]
            }
        });
    });
</script>
