
<style>
    body.loading {
        overflow: hidden;
    }

    #global-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #FFFFFF; /* Change background color if needed */
        z-index: 9999999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .spinner {
        width: 80px;
        height: 80px;
        display: grid;
        border: 4.5px solid #0000;
        border-radius: 50%;
        border-color: #ffffff #fba000;
        animation: spinner-e04l1k 1s infinite linear;
    }

    .spinner::before,
    .spinner::after {
        content: "";
        grid-area: 1/1;
        margin: 2.2px;
        border: inherit;
        border-radius: 50%;
    }

    .spinner::before {
        border-color: #ffffff #ffb400;
        animation: inherit;
        animation-duration: 0.5s;
        animation-direction: reverse;
    }

    .spinner::after {
        margin: 8.9px;
    }

    @keyframes spinner-e04l1k {
        100% {
            transform: rotate(1turn);
        }
    }
</style>

<!-- GLOBAL-LOADER -->
<div id="global-loader">
    <div class="spinner">
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        // Check if the page is the home page
        if (window.location.pathname === '/' || window.location.pathname === '/index.html') {
            // Hide the preloader after 5 seconds on the home page
            setTimeout(function(){
                document.getElementById('global-loader').style.display = 'none';
                document.body.classList.remove('loading'); // Re-enable scrolling
            }, 3000); // 3000 milliseconds = 5 seconds

            // Disable scrolling while preloader is displayed
            document.body.classList.add('loading');
        } else {
            // If it's not the home page, immediately hide the preloader
            document.getElementById('global-loader').style.display = 'none';
        }
    });
</script>

