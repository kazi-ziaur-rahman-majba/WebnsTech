@extends('webns.master')

@section('meta-info')
    <meta name="title" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Support
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

{{--    <section class="py-3">--}}
{{--        <div class="container">--}}

{{--            <div class="container-fluid pb-3 mb-2">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-md-12 p-0 text-center">--}}
{{--                        <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">--}}
{{--                            <p class="fw-900 text-uppercase heading-down-style">Get Support</p>--}}
{{--                            <p class="fw-900 top-contact text-capitalize heading-top-style">Support</p>--}}
{{--                            <nav aria-label="breadcrumb">--}}
{{--                                <ol class="breadcrumb justify-content-center p-0 m-0">--}}
{{--                                    <li class="breadcrumb-item">--}}
{{--                                        <a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a>--}}
{{--                                    </li>--}}
{{--                                    <li class="breadcrumb-item active">--}}
{{--                                        <span style="font-size: 14px; position: relative; z-index: 3;">--}}
{{--                                            Support--}}
{{--                                        </span>--}}
{{--                                    </li>--}}
{{--                                </ol>--}}
{{--                            </nav>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            @if(session()->has('message'))--}}
{{--                <div class="row">--}}
{{--                    <div class="col-6 mx-auto">--}}
{{--                        <div class="container alert p-1 alert-success border-0 sticky-float-bottom back-gradient-yellow" data-animate="fadeInUp faster">--}}
{{--                            <div class="row justify-content-between align-items-center p-0 m-0">--}}
{{--                                <div class="col-lg-auto" style="color: white; font-size: 18px;">--}}
{{--                                    {{ session('message') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-auto mt-3 mt-lg-0">--}}
{{--                                    <button type="button" class="btn float-lg-none ms-md-3" data-bs-dismiss="alert" aria-hidden="true">--}}
{{--                                        <i class="fa-solid fa-xmark" style="color: white !important; font-size: 20px !important;"></i>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <div class="container back-gradient-yellow rounded-4 my-3">--}}
{{--                --}}{{--    <div class="row d-flex mx-auto">--}}
{{--                <form action="{{ route('support.store') }}" id="demoForm" method="POST">--}}
{{--                    @csrf--}}

{{--                    <div class="row g-2 justify-content-center p-0">--}}
{{--                        <div class="col-md-12 text-center py-3">--}}
{{--                            <h2 class="h1 fw-bold text-white">Support request Form</h2>--}}
{{--                        </div>--}}

{{--                        <input type="hidden" name="note" value="" />--}}

{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <input type="text" name="full_name" class="form-control shadow-none contact-input name-input" id="" placeholder="Enter full name" required oninput="validateName(this)" />--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Full Name <span class="text-danger start-size">*</span></label>--}}
{{--                                <div id="feedbackName" style="font-size: 14px !important;"></div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <input type="text" name="company_name" minlength="3" maxlength="50" class="form-control shadow-none contact-input" id="" placeholder="Enter company name" required />--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Company Name <span class="text-danger start-size">*</span></label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <input type="text" name="designation" class="form-control shadow-none contact-input designation-input" id="" placeholder="Enter designation" required oninput="validateDesignation(this)" />--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Designation <span class="text-danger start-size">*</span></label>--}}
{{--                                <div id="feedbackDesignation" style="font-size: 14px !important;"></div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <input type="email" name="email" class="form-control shadow-none contact-input email-input" id="" placeholder="Enter email" required oninput="validateEmail(this)" />--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Email <span class="text-danger start-size">*</span></label>--}}
{{--                                <div id="feedbackEmail" style="font-size: 14px !important;"></div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <input type="text" name="number" minlength="11" maxlength="14" class="form-control shadow-none number-input contact-input" id="" placeholder="Enter contact number" required oninput="validatePhoneNumber(this)" />--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Contact Number <span class="text-danger start-size">*</span></label>--}}
{{--                                <div id="feedbackNumber" style="font-size: 12px !important;"></div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-5">--}}
{{--                            <div class="form-floating">--}}
{{--                                <select class="form-control pt-2 shadow-none contact-input"  name="choose_product" id="" aria-label="Default select example" required style="color: rgba(105,105,105,0.8)!important;">--}}
{{--                                    <option selected>Choose software for support <span class="text-danger start-size">*</span></option>--}}
{{--                                    <option value="Steps ERP">Steps ERP</option>--}}
{{--                                    <option value="Steps HRMS">Steps HRMS</option>--}}
{{--                                    <option value="Steps AFS">Steps AFS</option>--}}
{{--                                    <option value="Steps SCM">Steps SCM</option>--}}
{{--                                    <option value="Steps IMS">Steps IMS</option>--}}
{{--                                    <option value="Steps PPMS">Steps PPMS</option>--}}
{{--                                    <option value="Steps SDM">Steps SDM</option>--}}
{{--                                    <option value="Steps DIS">Steps DIS</option>--}}
{{--                                    <option value="Steps CRM">Steps CRM</option>--}}
{{--                                    <option value="Steps FAMS">Steps FAMS</option>--}}
{{--                                    <option value="Steps FMS">Steps FMS</option>--}}
{{--                                    <option value="Steps VMS">Steps VMS</option>--}}
{{--                                    <option value="Steps POS">Steps POS</option>--}}
{{--                                    <option value="VATBangla">VATBangla</option>--}}
{{--                                    <option value="Steps Diary">Steps Diary</option>--}}
{{--                                    <option value="Steps iTouch">Steps iTouch</option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="col-md-10">--}}
{{--                            <div class="form-floating">--}}
{{--                                <textarea class="form-control shadow-none contact-input" name="message" minlength="30" maxlength="3000" placeholder="Enter message here" id="" required style="min-height: 100px;" ></textarea>--}}
{{--                                <label for="" style="color: rgba(105,105,105,0.8)!important;">Message <span class="text-danger start-size">*</span></label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-10 text-center pt-2 pb-4" style="max-height: 60px;">--}}
{{--                            <button type="submit" id="demo-submit-btn" class="btn border-0 custom-btn-4">--}}
{{--                        <span class="custom-btn-8">--}}
{{--                            Submit--}}
{{--                        </span>--}}
{{--                            </button>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </form>--}}
{{--                --}}{{--    </div>--}}
{{--            </div>--}}

{{--            <div class="container">--}}
{{--                <div class="row py-3 text-center">--}}
{{--                    <p class="black-text" style="line-height: 26px; font-size: 20px;">--}}
{{--                        <span class="fw-700 black-text">To get quick support, please call us:</span>--}}
{{--                        <br>--}}
{{--                        +88 01988 0008100-01--}}
{{--                    </p>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}

{{--        <div class="container-fluid p-0 contact-us-footer">--}}
{{--            <div class="row">--}}
{{--                <div class="col-md-12 contact-section">--}}
{{--                    <img class="img-fluid w-100" src="{{asset('/')}}company/images/section/section-images/contact-back-1.png" alt="image">--}}
{{--                    <div class="text-center contact-text position-relative pt-4">--}}
{{--                        <p class="fw-700 text-white" style="font-size: 36px; margin: 0; padding: 0;">"Let's Talk"</p>--}}
{{--                        <p class="text-white" style="font-size: 18px;">To know more about the software and get demo</p>--}}
{{--                        <a href="{{ route('contact') }}" class="btn border-0 custom-btn-5 mb-2" style="font-size: 24px;">--}}
{{--                            <svg xmlns="http://www.w3.org/2000/svg" style="height: 16px; width: 16px;" viewBox="0 0 512 512"><path fill="#ffffff" d="M470.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L402.7 256 265.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160zm-352 160l160-160c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L210.7 256 73.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0z"/></svg>--}}
{{--                            <span class="fw-700 custom-btn-contact" style="padding: 3px 15px 3px 18px; line-height: 28px !important;">--}}
{{--                                Click Here--}}
{{--                            </span>--}}
{{--                            <svg xmlns="http://www.w3.org/2000/svg" style="height: 16px; width: 16px; margin-left: 6px;" viewBox="0 0 512 512"><path fill="#ffffff" d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160zm352-160l-160 160c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L301.3 256 438.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0z"/></svg>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--    </section>--}}

    <section class="pt-3 pb-5">

        <div class="container-fluid pb-3 mb-2">
            <div class="row">
                <div class="col-md-12 p-0 text-center">
                    <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                        <p class="fw-900 text-uppercase heading-down-style">Get Support</p>
                        <p class="fw-900 top-contact text-capitalize heading-top-style">Ticket</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center p-0 m-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    <span style="font-size: 14px; position: relative; z-index: 3;">
                                        Support Ticket
                                    </span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="left-side">
                        <img class="img-fluid left-side-img" src="{{ asset('/') }}company/images/section/section-images/support_ticket_webns_technology_ltd.png" alt="" />
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="right-side">
                        <div class="card card-body card-height back-gradient-yellow">
                            <div class="">
                                <p class="card-top-text">If you need help or solutions? Simply get in touch with us. We're ready to assist!</p>
                                <p class="card-middle-text" style="font-size: 20px; line-height: 24px;">We're just a message away! Reach out anytime, and our team will be happy to assist you. Click the button below and submit a ticket and  one of our dynamic team will assist you with your issues. </p>
                                <div class="text-center card-bottom-button">
                                    <a class="custom-btn-ticket custom-btn-5 fw-700" href="https://www.ticket.webnstech.net" target="_blank">
                                        <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.9987 17.9887C8.20985 17.9887 5.41642 17.9944 2.62759 17.9831C1.69337 17.9774 0.929437 17.5254 0.41401 16.5424C0.137888 16.017 0.0228368 15.435 0.0136327 14.8192C0.00442866 13.8983 0.00903076 12.9718 0.00903076 12.0508C0.00903076 11.5537 0.133286 11.3333 0.510652 11.1638C0.915631 10.9831 1.27919 10.7288 1.5277 10.2825C2.12136 9.22034 1.90507 7.55932 0.768366 6.9774C0.676326 6.92655 0.579683 6.88136 0.487642 6.83616C0.174704 6.68927 0.0182348 6.38983 0.0136327 6C0.00442866 4.9774 -0.0139795 3.94915 0.0182348 2.9322C0.0688571 1.38983 0.975458 0.231638 2.22721 0.0395478C2.41129 0.0112993 2.59077 0 2.77485 0C8.29269 0 13.8059 0 19.3238 0C20.0417 0 20.6814 0.248587 21.2198 0.864407C21.6478 1.35028 21.8917 1.96045 21.9515 2.64972C22.0436 3.76271 21.9745 4.88136 21.9837 6C21.9837 6.02825 21.9791 6.06215 21.9745 6.0904C21.9423 6.49153 21.7766 6.75706 21.4591 6.88136C21.1508 7 20.8746 7.19209 20.6399 7.47458C19.9128 8.35593 19.9819 10.0565 20.9161 10.8192C21.1094 10.9774 21.3118 11.0904 21.5281 11.1921C21.8503 11.339 21.9883 11.5819 21.9883 12C21.9883 12.9661 21.9929 13.9322 21.9837 14.904C21.9699 16.2373 21.252 17.4633 20.3638 17.8079C20.0233 17.9435 19.6735 18 19.3146 18C16.5395 17.9887 13.7691 17.9887 10.9987 17.9887ZM10.9895 1.50847C8.22366 1.50847 5.45784 1.50847 2.69202 1.50847C2.54015 1.50847 2.38828 1.51977 2.23641 1.54237C1.69337 1.62712 1.25158 2.20904 1.24238 2.87571C1.23317 3.70621 1.24238 4.53672 1.23777 5.36723C1.23777 5.50282 1.27459 5.58192 1.37583 5.64407C2.79326 6.50847 3.46976 8.56497 2.81167 10.4463C2.51714 11.2881 2.05694 11.9718 1.34822 12.339C1.26078 12.3842 1.23777 12.452 1.23777 12.5537C1.23777 13.4068 1.23317 14.2655 1.24238 15.1186C1.24698 15.5198 1.39884 15.8418 1.64735 16.1073C1.92348 16.4068 2.25482 16.4633 2.59998 16.4633C8.20985 16.4633 13.8151 16.4633 19.425 16.4633C19.4572 16.4633 19.4848 16.4633 19.517 16.4633C20.2718 16.452 20.7826 15.8249 20.7596 14.9209C20.7412 14.1469 20.755 13.3729 20.7596 12.5989C20.7596 12.4633 20.7274 12.3898 20.6261 12.322C19.4664 11.5706 18.8221 10.1412 18.9602 8.57062C19.0799 7.22034 19.6597 6.24294 20.6445 5.62712C20.7274 5.57627 20.7642 5.50847 20.7642 5.39548C20.7596 4.55367 20.7688 3.71186 20.7596 2.87006C20.755 2.44068 20.5939 2.09605 20.3224 1.82486C20.0555 1.55932 19.7425 1.50847 19.4204 1.50847C16.5994 1.50847 13.7921 1.50847 10.9895 1.50847Z" fill="white"/>
                                            <path d="M11.0084 13.4915C9.42071 13.4915 7.83762 13.4915 6.24991 13.4915C5.42615 13.4915 4.90152 12.8757 4.89692 11.8701C4.88771 9.9096 4.89231 7.94915 4.89692 5.9887C4.90152 5.14689 5.41695 4.51977 6.12106 4.48022C6.17168 4.48022 6.2223 4.48022 6.27292 4.48022C9.42992 4.48022 12.5869 4.48022 15.7439 4.48022C16.2179 4.48022 16.6183 4.66102 16.9036 5.15819C17.0463 5.40113 17.1015 5.67797 17.1015 5.97175C17.1061 7.9322 17.1107 9.89265 17.1015 11.8531C17.0969 12.8983 16.5861 13.4972 15.7393 13.4972C14.1608 13.4915 12.5823 13.4915 11.0084 13.4915ZM10.9946 6.00565C9.44372 6.00565 7.89284 6.00565 6.34195 6.00565C6.12106 6.00565 6.12106 6.00565 6.12106 6.27683C6.12106 8.07909 6.12106 9.88135 6.12106 11.6893C6.12106 11.9774 6.12106 11.9774 6.35576 11.9774C9.44833 11.9774 12.5363 11.9774 15.6289 11.9774C15.8728 11.9774 15.8774 11.9774 15.8774 11.6836C15.8774 9.88701 15.8774 8.09039 15.8774 6.29378C15.8774 6.0113 15.8774 6.0113 15.6473 6.0113C14.0964 6.00565 12.5455 6.00565 10.9946 6.00565Z" fill="white"/>
                                        </svg>
                                         Open New Ticket
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <style>

        /*Support Ticket Page Start*/

        .left-side{
            padding: 53px 0 0 80px ;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                padding: 0 0 20px 0 ;
                text-align: center;
            }
            @media screen and (min-width: 576px) and (max-width: 991px) {
                padding: 50px 0 30px 0 ;
                text-align: center;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                padding: 120px 0 30px 0 ;
                text-align: center;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                padding: 53px 0 0 80px ;
            }
            @media screen and (min-width: 1400px) and (max-width: 1600px) {
                padding: 120px 0 30px 100px ;
                text-align: center;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                padding: 120px 0 30px 100px ;
                text-align: center;
            }
            @media screen and (min-width: 1900px) {
                padding: 90px 0 0 80px ;
            }
        }

        .left-side-img{
            @media screen and (min-width: 100px) and (max-width: 424px) {
                height: 200px;
                width: auto;
            }
            @media screen and (min-width: 425px) and (max-width: 576px) {
                height: 280px;
                width: auto;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                height: 420px;
                width: auto;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {}

            @media screen and (min-width: 1400px) and (max-width: 1600px) {
                height: 420px;
                width: auto;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                height: 420px;
                width: auto;
            }
            @media screen and (min-width: 1900px) {
                height: 500px;
                width: auto;
            }
        }

        .right-side{
            padding: 53px 80px;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                padding: 60px 10px 50px 10px;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                padding: 60px 10px 50px 10px;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                padding: 60px 10px 50px 10px;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                padding: 53px 80px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1500px) {
                padding: 60px 100px 50px 80px;
            }
            @media screen and (min-width: 1501px) and (max-width: 1600px) {
                padding: 80px 120px 50px 120px;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                padding: 60px 100px 50px 80px;
            }
            @media screen and (min-width: 1900px) {
                padding: 60px 100px;
            }
        }

        .card-height{
            height: 440px;
            padding: 40px;
            border-radius: 15px;
            border: none;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                height: auto;
                /*height: 420px;*/
                padding: 30px 30px;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                height: 500px;
                width: auto;
                padding: 45px;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                height: 550px;
                width: auto;
                padding: 50px;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                height: 550px;
                width: auto;
                padding: 50px;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                height: 440px;
                padding: 40px;
                border-radius: 15px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1500px) {
                height: 550px;
                width: auto;
                padding: 50px;
            }
            @media screen and (min-width: 1501px) and (max-width: 1600px) {
                height: 500px;
                width: auto;
                padding: 40px;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                height: 550px;
                width: auto;
                padding: 50px;
            }
            @media screen and (min-width: 1900px) {
                height: 550px;
                padding: 50px 40px;
            }
        }

        .card-top-text{
            font-weight: 900;
            font-size: 26px;
            line-height: 32px;
            color: white;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                font-weight: 900;
                font-size: 28px;
                line-height: 28px;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                font-weight: 900;
                font-size: 32px;
                line-height: 34px;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                font-weight: 900;
                font-size: 34px;
                line-height: 40px !important;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                font-weight: 900;
                font-size: 32px;
                line-height: 32px !important;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                font-weight: 900;
                font-size: 24px;
                line-height: 28px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1500px) {
                font-weight: 900;
                font-size: 32px;
                line-height: 34px !important;
            }
            @media screen and (min-width: 1501px) and (max-width: 1600px) {
                font-weight: 900;
                font-size: 30px;
                line-height: 32px !important;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                font-weight: 900;
                font-size: 32px;
                line-height: 32px !important;
            }
            @media screen and (min-width: 1900px) {
                font-weight: 900;
                font-size: 32px;
                line-height: 34px;
            }
        }

        .card-middle-text{
            font-weight: 500;
            font-size: 16px;
            color: white;
            text-align: justify;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                font-weight: 500;
                font-size: 14px;
                padding: 0 0 0 0;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                font-weight: 500;
                font-size: 24px !important;
                line-height: 28px !important;
                padding: 10px 0 0 0;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                font-weight: 500;
                font-size: 24px !important;
                line-height: 32px !important;
                padding: 20px 0 0 0;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                font-weight: 500;
                font-size: 22px !important;
                line-height: 28px !important;
                padding: 20px 0 0 0;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                font-weight: 500;
                font-size: 16px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1500px) {
                font-weight: 500;
                font-size: 22px !important;
                line-height: 28px !important;
                padding: 15px 0 0 0;
            }
            @media screen and (min-width: 1501px) and (max-width: 1600px) {
                font-weight: 500 !important;
                font-size: 20px !important;
                line-height: 26px !important;
                padding: 10px 0 0 0;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                font-weight: 500;
                font-size: 22px !important;
                line-height: 28px !important;
                padding: 20px 0 0 0;
            }
            @media screen and (min-width: 1900px) {
                font-weight: 500;
                font-size: 20px;
                line-height: 26px !important;
                padding: 30px 0 0 0;
            }
        }

        .card-bottom-button{
            padding: 10px;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                padding: 20px 0 0 0;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                padding: 30px 0 0 0 !important;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                padding: 40px 0 0 0 !important;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                padding: 20px 0 0 0 !important;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                padding: 20px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1500px) {
                padding: 40px 0 0 0 !important;
            }
            @media screen and (min-width: 1501px) and (max-width: 1600px) {
                padding: 30px 0 0 0 !important;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                padding: 25px 0 0 0 !important;
            }
            @media screen and (min-width: 1900px) {
                padding: 50px 0 0 0;
            }
        }

        .custom-btn-ticket{
            background-color: transparent;
            color: white;
            border: 2px solid white;
            font-size: 18px;
            border-radius: 5px;
            padding: 6px 15px;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                border: 2px solid white;
                font-size: 18px;
                border-radius: 6px;
                padding: 8px 15px;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 8px;
                padding: 10px 20px;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                border: 2px solid white;
                font-size: 22px;
                border-radius: 8px;
                padding: 10px 25px;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                border: 2px solid white;
                font-size: 22px;
                border-radius: 8px;
                padding: 10px 25px;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                border: 2px solid white;
                font-size: 18px;
                border-radius: 5px;
                padding: 6px 15px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1600px) {
                border: 2px solid white;
                font-size: 22px;
                border-radius: 8px;
                padding: 10px 25px;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                border: 2px solid white;
                font-size: 22px;
                border-radius: 8px;
                padding: 10px 25px;
            }
            @media screen and (min-width: 1900px) {
                border: 2px solid white;
                font-size: 22px;
                border-radius: 6px;
                padding: 10px 25px;
            }
        }
        .custom-btn-ticket:hover{
            background-color: transparent;
            color: white;
            border: 2px solid white;
            font-size: 14px;
            border-radius: 5px;
            padding: 5px 10px;
            @media screen and (min-width: 100px) and (max-width: 576px) {
                border: 2px solid white;
                font-size: 16px;
                border-radius: 5px;
                padding: 8px 12px;
            }
            @media screen and (min-width: 577px) and (max-width: 767px) {
                border: 2px solid white;
                font-size: 18px;
                border-radius: 6px;
                padding: 8px 15px;
            }
            @media screen and (min-width: 768px) and (max-width: 991px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 8px;
                padding: 8px 20px;
            }
            @media screen and (min-width: 992px) and (max-width: 1199px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 8px;
                padding: 8px 20px;
            }
            @media screen and (min-width: 1200px) and (max-width: 1399px) {
                border: 2px solid white;
                font-size: 16px;
                border-radius: 5px;
                padding: 5px 10px;
            }
            @media screen and (min-width: 1400px) and (max-width: 1600px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 8px;
                padding: 8px 20px;
            }
            @media screen and (min-width: 1601px) and (max-width: 1899px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 8px;
                padding: 8px 20px;
            }
            @media screen and (min-width: 1900px) {
                border: 2px solid white;
                font-size: 20px;
                border-radius: 5px;
                padding: 8px 20px;
            }
        }

        /*Support Ticket Page End*/

    </style>

@endsection
