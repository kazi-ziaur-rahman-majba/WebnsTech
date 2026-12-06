<div class="container-fluid pb-3 mb-2">
    <div class="row">
        <div class="col-md-12 p-0 text-center">
            <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                <p class="fw-900 text-uppercase heading-down-style">Tools & Platform</p>
                <p class="fw-900 top-contact text-capitalize heading-top-style">Display</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a></li>
                        <li class="breadcrumb-item active">
                            <span style="font-size: 14px; position: relative; z-index: 3;">
                                Tools & Platform
                            </span>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div id="tools_and_Platform" class="container-fluid">
    <div class="row">
        <div class="col-md-12 p-0 mb-5">
            <div id="bs-carousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators w-100 m-0">
                    <button type="button" class="active carousel-dots" data-bs-target="#bs-carousel" data-bs-slide-to="0"
                            aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" class="carousel-dots" data-bs-target="#bs-carousel" data-bs-slide-to="1"
                            aria-label="Slide 2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img class="img-fluid d-block w-100"
                             src="{{ asset('/') }}company/images/section/section-images/new_project2.jpg" alt="First slide">
                        <div class="carousel-caption" style="position: absolute; top: 0 !important; display: flex; flex-direction: column; justify-content: center;">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <section class="section-container">
                                        <p class="service-h1 swift-up-text text-uppercase text-start fw-900" style="color: #F8C243 !important;">Database Language</p>
                                    </section>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 feature-options-full">
                                    <div class="slide-right">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> Oracle Database 10g </p>
                                    </div>
                                    <div class="slide-right-two">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> Oracle Database 12c </p>
                                    </div>
                                    <div class="slide-right-three">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> MS SQL Server 2012 </p>
                                    </div>
                                    <div class="slide-right-four">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> My SQL </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img class="img-fluid d-block w-100"
                             src="{{ asset('/') }}company/images/section/section-images/new_project2.jpg" alt="Second slide">
                        <div class="carousel-caption" style="position: absolute; top: 0 !important; display: flex; flex-direction: column; justify-content: center;">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <section class="section-container">
                                        <p class="service-h1 swift-up-text-two text-uppercase text-start fw-900" style="color: #F8C243 !important;">Frontend Design & Development</p>
                                    </section>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 feature-options-full">
                                    <div class="slide-right">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> Developer 6i/12c </p>
                                    </div>
                                    <div class="slide-right-two">
                                        <p class="feature-options fw-700"><i class="fa-regular fa-square-check"></i> VB.Net </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /*dots*/
    .carousel-indicators{
        margin-bottom: -10px !important;
        padding: 0 !important;
    }
    .carousel-indicators button.carousel-dots {
        height: 5px !important;
        width: 650px !important;
        border-radius: 0 !important;
        background-color: #e7e6e6; /* Set default inactive color */
    }

    .carousel-indicators button.carousel-dots.active {
        background-color: #F8C243 !important; /* Set active color */
    }

    /*left side*/
    .service-h1 {
        margin: 0;
        letter-spacing: 1px;
        @media screen and (max-height: 768px){
            font-size: 14px;
            line-height: 20px;
        }
        @media screen and (min-width: 769px){
            font-size: 40px;
            line-height: 38px;
        }
    }

    .section-container {
        width: 55%;
        padding-left: 150px;
        @media screen and (max-width: 768px){
            padding-top: 45px !important;
            padding-left: 250px !important;
        }
    }

    .carousel-caption span{
        display: inline-block;
        overflow: hidden;
        animation: swift-up 0.3s ease-in-out forwards;
    }

    .section-container i {
        font-style: normal;
        position: relative;
        animation: swift-up 0.5s ease-in-out forwards;
        @media screen and (min-width: 100px) and (max-height: 400px){
            top: 10px; /* Adjusted this value */
        }
        @media screen and (min-width: 401px) and (max-height: 576px){
            top: 10px; /* Adjusted this value */
        }
        @media screen and (min-width: 567px) and (max-height: 768px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 769px) and (max-height: 992px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 993px) and (max-height: 1200px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 1201px) and (max-height: 1380px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 1381px) and (max-height: 1600px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 1601px) and (max-height: 1800px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 1801px) and (max-height: 1900px){
            top: 45px; /* Adjusted this value */
        }
        @media screen and (min-width: 1901px){
            top: 45px; /* Adjusted this value */
        }
    }

    @keyframes swift-up {
        to {
            top: 0;
        }
    }

    @media screen and (max-width: 1000px) {
        .section-container {
            width: 40%;
            /*margin: 0 10%;*/
            margin: -10% 10% 0 -10%;
        }

        :root {
            --headingSize: 45px;
        }

        i {
            top: var(--headingSize);
        }
    }

    /* right side */
    .feature-options-full{
        margin-top: -50px;
    }

    .feature-options{
        color: rgb(255, 255, 255);
        background-image: linear-gradient(rgba(251, 160, 0), rgba(255, 180, 0));
        border: none;
        text-align: start;
        border-radius: 5px;
        @media screen and (max-height: 768px){
            padding: 5px 5px 5px 5px;
            margin-left: 10px;
            font-size: 10px;
            width: 70%;
        }
        @media screen and (min-width: 769px) and (max-height: 992px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 993px) and (max-height: 1200px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 1201px) and (max-height: 1380px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 1381px) and (max-height: 1600px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 1601px) and (max-height: 1800px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 1801px) and (max-height: 1900px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
        @media screen and (min-width: 1901px){
            padding: 5px 15px 5px 15px;
            margin-left: 10px;
            font-size: 20px;
            width: 100%;
        }
    }

    /* Global Slide */
    .slide-right,
    .slide-right-two,
    .slide-right-three,
    .slide-right-four {
        width: 80%;
        opacity: 0;
    }

    /* Slide Left */
    .slide-right {
        animation: 1s slide-right 1s forwards;
    }

    .slide-right-two {
        animation: 1s slide-right-two 2s forwards; /* Start after 2s delay */
    }

    .slide-right-three {
        animation: 1s slide-right-three 3s forwards; /* Start after 6s delay */
    }

    .slide-right-four {
        animation: 1s slide-right-three 4s forwards; /* Start after 6s delay */
    }

    @media screen and (max-width: 768px){
        @keyframes slide-right {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 55%;
            }
        }
    }
    @media screen and (min-width: 769px){
        @keyframes slide-right {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 20%;
            }
        }
    }

    @media screen and (max-width: 768px){
        @keyframes slide-right-two {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 55%;
            }
        }
    }
    @media screen and (min-width: 769px){
        @keyframes slide-right-two {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 20%;
            }
        }
    }

    @media screen and (max-width: 768px){
        @keyframes slide-right-three {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 55%;
            }
        }
    }
    @media screen and (min-width: 769px){
        @keyframes slide-right-three {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 20%;
            }
        }
    }

    @media screen and (max-width: 768px){
        @keyframes slide-right-four {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 55%;
            }
        }
    }
    @media screen and (min-width: 769px){
        @keyframes slide-right-four {
            from {
                margin-left: 100%;
                opacity: 0;
            }
            to {
                opacity: 1;
                margin-left: 20%;
            }
        }
    }

</style>

<script>
    const swiftUpElements = document.querySelectorAll('.swift-up-text'); // Changed class name to 'swift-up'
    const swiftUpElementsTwo = document.querySelectorAll('.swift-up-text-two'); // Changed class name to 'swift-up'

    swiftUpElements.forEach(elem => {
        const words = elem.textContent.split(' ');
        elem.innerHTML = '';
        words.forEach((el, index) => {
            words[index] = `<span><i>${words[index]}</i></span>`;
        });
        elem.innerHTML = words.join(' ');
        const children = document.querySelectorAll('.swift-up-text span > i');
        children.forEach((node, index) => {
            node.style.animationDelay = `${index * 1}s`;
        });
    });

    swiftUpElementsTwo.forEach(elem => {
        const words = elem.textContent.split(' ');
        elem.innerHTML = '';
        words.forEach((el, index) => {
            words[index] = `<span><i>${words[index]}</i></span>`;
        });
        elem.innerHTML = words.join(' ');
        const children = document.querySelectorAll('.swift-up-text-two span > i');
        children.forEach((node, index) => {
            node.style.animationDelay = `${index * 1}s`;
        });
    });


</script>
