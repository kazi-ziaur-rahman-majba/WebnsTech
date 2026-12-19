{{-- Blog add/edit: open the first language tab on load and show the whole form on one page,
     so the Meta Title / Meta Description fields are visible without the old Next/Previous steps.
     !important is needed because the step script in admin/js/custom-js.js hides parts with inline styles. --}}
<style>
    #form-two, #form-four { display: block !important; }
    #previous-one, #next-one, #previous-two, #next-two { display: none !important; }
    #submit-one, #submit-two { display: block !important; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var hasActive = document.querySelector('.tab-content > .tab-pane.active');
        var firstTab = document.querySelector('.tabs-menu1 a[data-bs-toggle="tab"]');
        if (hasActive || !firstTab) {
            return;
        }
        var pane = document.querySelector(firstTab.getAttribute('href'));
        firstTab.classList.add('active');
        if (pane) {
            pane.classList.add('active', 'show');
        }
    });
</script>
