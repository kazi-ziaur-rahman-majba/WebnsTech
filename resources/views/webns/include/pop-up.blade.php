<style>
    .popup {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 999999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        padding-top: 60px;
        background-color: rgb(0,0,0);
        background-color: rgb(0,0,0,0.4);
        backdrop-filter: blur(3px); /* Initial backdrop blur set to 0 */
    }

    .popup-content {
        /*background-color: #fefefe;*/
        margin: 5% auto;
        animation: zoomInOut 0.5s ease-in-out;
    }

    .popup-content img {
        margin: auto;
        @media screen and (max-width: 768px) {
            margin-top: 100px;
        }
        @media screen and (max-width: 1380px) {
            height: 400px;
        }
        @media screen and (max-width: 1600px) {
            height: 400px;
        }
        height: 600px;
    }

    @keyframes zoomInOut {
         0% {
            transform: scale(0);
        }
         100% {
            transform: scale(1);
        }
    }

    @keyframes zoomOut {
        0% {
            transform: scale(1);
        }
        100% {
            transform: scale(0);
        }
    }

    .popup.hide .popup-content {
        animation: zoomOut 0.5s ease-in-out forwards;
    }

    .close {
        color: #F8C243;
        font-size: 40px;
        font-weight: bold;
        position: absolute;
        top: 50px;
        right: 50px;
    }

    .close:hover,
    .close:focus {
        color: #F8C243;
        text-decoration: none;
        cursor: pointer;
    }

    .pop-btn {
        color: #ffffff;
        position: absolute;
        z-index: 999999;
        margin-top: -50px;
        margin-left: -50px;
    }

    .pop-btn-multiple {
        color: #ffffff;
        position: relative;
        z-index: 999999;
        margin-top: 150px !important;
        margin-left: 0 !important;
    }

</style>

{{--@foreach($pop_categories as $category)--}}
{{--    @if($category->status == 'active')--}}
{{--        @foreach($pop_ups->where('pop_category_id', $category)->sortByDesc('created_at')->take(1) as $pop)--}}
{{--            @if($pop->status == 'Publish')--}}
{{--                <div id="popup" class="popup">--}}
{{--                    <div class="popup-content">--}}
{{--                        <div class="float-end me-4">--}}
{{--                            <span class="close">&times;</span>--}}
{{--                        </div>--}}
{{--                        <div class="text-center">--}}
{{--                            <img class="img-fluid" src="{{ asset($pop->image) }}" alt="{{ $pop->alt }}" >--}}
{{--                        </div>--}}
{{--                        @if($pop->btn_name)--}}
{{--                            <div class="text-center">--}}
{{--                                <a class="btn back-gradient-yellow pop-btn btn-sm" href="{{ $pop->slug }}">--}}
{{--                                    {{ $pop->btn_name }}--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        @endforeach--}}

{{--        <div id="popup" class="popup overflow-hidden">--}}
{{--            <div class="float-top">--}}
{{--                <span class="close">&times;</span>--}}
{{--            </div>--}}
{{--            <div class="">--}}

{{--                <div id="carouselExampleInterval" class="carousel slide popup-content" data-bs-ride="carousel">--}}

{{--                    <div class="carousel-inner">--}}
{{--                        @foreach($pop_multiples->where('pop_category_id', $category)->sortByDesc('created_at')->take(5) as $multiple)--}}
{{--                            @if($multiple->status == 'Publish')--}}
{{--                                <div class="carousel-item {{ $multiple->first_status }}" data-bs-interval="2000">--}}
{{--                                    <img src="{{ asset($multiple->image) }}" class="d-block img-fluid" alt="{{ $multiple->alt }}">--}}
{{--                                    @if($multiple->btn_name )--}}
{{--                                        <div class="carousel-caption">--}}
{{--                                            <div class="text-center">--}}
{{--                                                <a class="btn back-gradient-yellow pop-btn-multiple btn-sm" href="{{ $multiple->slug }}">--}}
{{--                                                    {{ $multiple->btn_name }}--}}
{{--                                                </a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        @endforeach--}}

{{--                    </div>--}}
{{--                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">--}}
{{--                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>--}}
{{--                        <span class="visually-hidden">Previous</span>--}}
{{--                    </button>--}}
{{--                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">--}}
{{--                        <span class="carousel-control-next-icon" aria-hidden="true"></span>--}}
{{--                        <span class="visually-hidden">Next</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    @endif--}}
{{--@endforeach--}}

@foreach($pop_categories as $category)
    @if($category->status == 'active')
        @php
            $pop = $pop_ups->where('pop_category_id', $category->id)->where('status', 'Publish')->sortByDesc('created_at')->first();
            $popMultiples = $pop_multiples->where('pop_category_id', $category->id)->where('status', 'Publish')->sortByDesc('created_at')->take(5);
        @endphp

        @if($pop)
            <div id="popup" class="popup">
                <div class="popup-content">
                    <div class="float-end me-4">
                        <span class="close">&times;</span>
                    </div>
                    <div class="text-center">
                        <img class="img-fluid" src="{{ asset($pop->image) }}" alt="{{ $pop->alt }}">
                    </div>
                    @if($pop->btn_name)
                        <div class="text-center">
                            <a target="_blank" rel="noopener noreferrer" class="btn back-gradient-yellow pop-btn btn-sm" href="{{ $pop->slug }}">
                                {{ $pop->btn_name }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if($popMultiples->count() > 0)
            <div id="popup" class="popup overflow-hidden">
                <div class="float-top">
                    <span class="close">&times;</span>
                </div>
                <div id="carouselExampleInterval" class="carousel slide popup-content" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($popMultiples as $multiple)
                            <div class="carousel-item {{ $multiple->first_status }}" data-bs-interval="2000">
                                <img src="{{ asset($multiple->image) }}" class="d-block img-fluid" alt="{{ $multiple->alt }}">
                                @if($multiple->btn_name)
                                    <div class="carousel-caption">
                                        <div class="text-center">
                                            <a target="_blank" rel="noopener noreferrer" class="btn back-gradient-yellow pop-btn-multiple btn-sm" href="{{ $multiple->slug }}">
                                                {{ $multiple->btn_name }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        @endif
    @endif
@endforeach


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Function to show the popup
        if (!document.getElementById("popup")) return;
        function showPopup() {
            var popup = document.getElementById("popup");
            popup.style.display = "block";

            // Remove the hide class if present to reset the animation
            popup.classList.remove("hide");

            // Hide the popup after 5 seconds with a zoom-out effect
            // setTimeout(function() {
            //     popup.classList.add("hide");
            //     setTimeout(function() {
            //         popup.style.display = "none";
            //     }, 100); // Duration of the zoom-out effect
            // }, 8000);
        }

        // Check if the user arrived directly
        if (document.referrer === "" || document.referrer.indexOf(window.location.hostname) === -1) {
            setTimeout(showPopup, 7000);
        }

        // Close the popup when the close button is clicked
        var closeBtn = document.querySelector("#popup .close");
        closeBtn?.addEventListener("click", function() {
            var popup = document.getElementById("popup");
            popup.classList.add("hide");
            setTimeout(function() {
                popup.style.display = "none";
            }, 100); // Duration of the zoom-out effect
        });
    });

</script>
