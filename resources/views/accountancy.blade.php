@extends('layouts.user_profile_app')

@push('styles')
    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .none-shadow {
            box-shadow: none !important;
        }

        .title {
            font-size: 40px;
            animation: sub 1s ease-out 1 both;
        }

        .row {
            margin: 0 !important
        }

        .w-100 {
            width: 100%;
            margin-top: 8px;
            margin-bottom: 8px;
        }

        .w-75 {
            width: 75%
        }

        .w-25 {
            width: 25%
        }

        .w-50 {
            width: 50%
        }

        .account-custom {
            font-size: 1.6rem;
            line-height: 2.4rem
        }

        @keyframes sub {
            from {
                opacity: 0;
                transform: perspective(500px) translate3d(-30%, 0, 0);
            }

            to {
                opacity: 1;
                transform: perspective(500px) translate3d(0, 0, 0);
            }
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        .img-area {
            background: #f4f6f8;
            padding: 8vw 12vw;
            height: 36vw;
        }

        .img-area img {
            width: 16%;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            cursor: pointer;
            transition: transform 1s;
            border-radius: 4px;
        }

        .btn-area0 img {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        h2.head1 {
            position: relative;
            padding-bottom: 10px;
        }

        h2.head1:after {
            position: absolute;
            content: "";
            width: 65px;
            height: 2px;
            background: #00a8dd;
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0 auto;
        }

        .area2-img2 {
            position: absolute;
            right: 10%;
            height: 90%;
            top: 5%;
            box-shadow: none !important;
            transform: rotate(10deg);
        }

        .area2-img1 {
            position: absolute;
            width: 30%;
            bottom: -10%;
            left: 50%;
            transform: rotate(-10deg);
        }

        .area3-2 {
            width: 24%;
            position: absolute;
            top: 24%;
            border-radius: 24px;
        }

        @media (max-width: 1200px) {
            .area3-2 {
                top: 16%
            }
        }

        .area3-1 {
            width: 80%;
            margin-left: 20%;
        }

        .area5 {
            transform: rotate(-30deg);
            width: 120px;
            margin-left: calc(50% - 60px);
            box-shadow: none !important;
        }

        .mb--10 {
            margin-bottom: -10%;
        }

        .main-bg {
            width: 20% !important;
            position: absolute;
            left: 40%;
            margin-top: -4%;
        }

        .fst-bg {
            margin-top: -6%;
            box-shadow: none !important;
        }

        .float-left.fst-bg {
            transform: rotate(-10deg);
        }

        .float-right.fst-bg {
            transform: rotate(10deg);
            margin-right: -42%;
        }

        .snd-bg {
            width: 22% !important;
            transform: rotate(0deg);
        }

        .intro-area img {
            width: 60%;
        }

        .intro-area hr {
            height: 1px;
            background: #00c853;
            margin: 2% 10% 5%
        }

        .trd-bg {
            width: 19% !important;
            margin-top: -2%;
        }

        .float-left.trd-bg {
            margin-left: -6%;
            transform: rotate(10deg);
        }

        .float-right.trd-bg {
            margin-right: -34%;
            transform: rotate(-5deg);
        }

        .float-left.snd-bg {
            margin-left: -8%;
            margin-top: 2%;
        }

        .float-right.snd-bg {
            margin-right: 18%;
        }

        .btn-area0 button {
            background: #00a8dd;
            height: 50px;
            font-size: 20px;
            color: #fff;
            -webkit-transition: all 0.5s;
            -moz-transition: all 0.5s;
            -o-transition: all 0.5s;
            transition: all 0.5s;
            position: relative;
            perspective: 2000px;
        }

        .btn-area0 button:hover {
            color: black;
            background: white;
        }

        .btn-area0 button:hover::after {
            background-color: rgba(33, 150, 243, 0.25);
        }

        .btn-area0 button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            -webkit-transition: all 0.5s;
            -moz-transition: all 0.5s;
            -o-transition: all 0.5s;
            transition: all 0.5s;
            border: 1px solid rgba(33, 150, 243, 0.5);
        }

        .btn-area0 button::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            -webkit-transition: all 0.5s;
            -moz-transition: all 0.5s;
            -o-transition: all 0.5s;
            transition: all 0.5s;
            border: 1px solid rgba(33, 150, 243, 0.5);
        }

        .text-white {
            color: white
        }

        .btn-area0 button:hover::before {
            -webkit-transform: rotateX(60deg) translate(0px, 40px);
            transform: rotateX(60deg) translate(0px, 40px);
            background-color: rgba(33, 150, 243, 0.25);
        }

        .btn-area0 button:focus {
            outline: none !important;
        }

        .btn-area0 button:hover::after {
            -webkit-transform: rotateX(-60deg) translate(0px, -40px);
            transform: rotateX(-60deg) translate(0px, -40px);
            background-color: rgba(33, 150, 243, 0.25);
        }

        .mb-5 {
            margin-bottom: 3rem !important;
        }

        .px-5 {
            padding-right: 3rem !important;
            padding-left: 3rem !important;
        }

        .my-4 {
            margin-bottom: 1.5rem !important;
        }

        .my-2 {
            margin-bottom: .5rem !important;
            margin-top: .5rem !important;
        }

        .mt-2 {
            margin-top: .5rem !important;
        }

        .mb-2 {
            margin-bottom: .5rem !important;
        }

        .mt-5 {
            margin-top: 3rem !important;
        }

        .my-5 {
            margin-bottom: 3rem !important;
            margin-top: 3rem !important;
        }

        .mt-5 {
            margin-top: 3rem !important;
        }

        .banner {
            background: url("/frontend/locumkit-template/new-design-assets/images/account/banner1.jpg");
            padding: 20rem 2rem;
        }

        .intro-area ul {
            list-style: none;
            font-size: 16px;
        }

        .intro-area ul li:before {
            content: '';
            padding: 6px 0 0 24px;
            margin-left: -24px;
            background: url("/frontend/locumkit-template/new-design-assets/images/account/check.png") no-repeat 0 7px;
        }

        .check {
            width: 24px;
            margin-right: 16px;
        }

        .section-title {
            margin-bottom: -36px
        }

        @keyframes animationFramesOne {
            0% {
                transform: translate(0, 0) rotate(0deg)
            }

            20% {
                transform: translate(73px, -1px) rotate(36deg)
            }

            40% {
                transform: translate(141px, 72px) rotate(72deg)
            }

            60% {
                transform: translate(83px, 122px) rotate(108deg)
            }

            80% {
                transform: translate(-40px, 72px) rotate(144deg)
            }

            100% {
                transform: translate(0, 0) rotate(0deg)
            }
        }

        @-webkit-keyframes animationFramesOne {
            0% {
                -webkit-transform: translate(0, 0) rotate(0deg)
            }

            20% {
                -webkit-transform: translate(73px, -1px) rotate(36deg)
            }

            40% {
                -webkit-transform: translate(141px, 72px) rotate(72deg)
            }

            60% {
                -webkit-transform: translate(83px, 122px) rotate(108deg)
            }

            80% {
                -webkit-transform: translate(-40px, 72px) rotate(144deg)
            }

            100% {
                -webkit-transform: translate(0, 0) rotate(0deg)
            }
        }

        @keyframes animationFramesThree {
            0% {
                transform: translate(165px, -179px)
            }

            100% {
                transform: translate(-346px, 617px)
            }
        }

        @-webkit-keyframes animationFramesThree {
            0% {
                -webkit-transform: translate(165px, -179px)
            }

            100% {
                -webkit-transform: translate(-346px, 617px)
            }
        }

        @-webkit-keyframes scale-up-three {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }

            40% {
                -webkit-transform: scale(.4);
                transform: scale(.4)
            }

            100% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        @keyframes scale-up-three {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }

            40% {
                -webkit-transform: scale(.4);
                transform: scale(.4)
            }

            100% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        .working-process {
            background: linear-gradient(287deg, #2196f3, #40c4ff);
            padding-top: 10px;
            padding-bottom: 0px;
            position: relative;
            z-index: 10
        }

        .working-process::before {
            position: absolute;
            content: '';
            left: 0;
            top: 0;
            height: 100%;
            width: 100%;
            background-image: url("/frontend/locumkit-template/new-design-assets/images/account/working-line.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
            opacity: .07
        }

        .working-process .section-title .title {
            color: #fff
        }

        .working-process .section-title .title span {
            color: #fff
        }

        .working-process .section-title p {
            color: #fff
        }

        .working-process .working-item {
            position: relative
        }

        .working-process .working-item i {
            height: 120px;
            width: 120px;
            border-radius: 50%;
            text-align: center;
            line-height: 120px;
            border: 2px dashed #fff;
            color: #fff;
            font-size: 50px
        }

        .working-process .working-item .title {
            color: #fff;
            font-size: 24px;
            font-weight: 600;
            padding-top: 25px
        }

        .working-process .working-item p {
            color: #fff;
            font-size: 14px;
            line-height: 28px;
            padding-top: 7px
        }

        .working-process .working-item.item-1 {
            margin-top: 80px
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item.item-1 {
                margin-top: 30px
            }
        }

        @media(max-width:767px) {
            .working-process .working-item.item-1 {
                margin-top: 30px
            }
        }

        .working-process .working-item.item-2 {
            margin-top: 120px
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item.item-2 {
                margin-top: 30px
            }
        }

        @media(max-width:767px) {
            .working-process .working-item.item-2 {
                margin-top: 30px
            }
        }

        .working-process .working-item.item-3 {
            margin-top: 30px
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item.item-3 {
                margin-top: 30px
            }
        }

        @media(max-width:767px) {
            .working-process .working-item.item-3 {
                margin-top: 30px
            }
        }

        .working-process .working-item.item-4 {
            margin-top: 56px
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item.item-4 {
                margin-top: 30px
            }
        }

        @media(max-width:767px) {
            .working-process .working-item.item-4 {
                margin-top: 30px
            }
        }

        .working-process .working-item .dot-1 {
            position: absolute;
            right: -105px;
            top: 0;
            transform: rotate(-20deg)
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item .dot-1 {
                display: none
            }
        }

        @media(max-width:767px) {
            .working-process .working-item .dot-1 {
                display: none
            }
        }

        .working-process .working-item .dot-2 {
            position: absolute;
            right: -100px;
            top: -72px;
            transform: rotate(12deg)
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item .dot-2 {
                display: none
            }
        }

        @media(max-width:767px) {
            .working-process .working-item .dot-2 {
                display: none
            }
        }

        .working-process .working-item .dot-3 {
            position: absolute;
            top: -15px;
            left: -96px;
            transform: rotate(-18deg)
        }

        @media only screen and (min-width:768px) and (max-width:991px) {
            .working-process .working-item .dot-3 {
                display: none
            }
        }

        @media(max-width:767px) {
            .working-process .working-item .dot-3 {
                display: none
            }
        }

        .working-process .shape-1 {
            position: absolute;
            top: 75px;
            left: 100px;
            height: 60px;
            width: 60px;
            border-radius: 50%;
            background: #fff;
            animation: scale-up-three linear 15s infinite
        }

        @media(max-width:767px) {
            .working-process .shape-1 {
                left: 20px;
                top: 30px
            }
        }

        .working-process .shape-2 {
            position: absolute;
            bottom: 50px;
            right: 100px;
            height: 60px;
            width: 60px;
            border-radius: 50%;
            border: 5px solid #fff;
            animation: rotatey linear 15s infinite
        }

        @media(max-width:767px) {
            .working-process .shape-2 {
                right: 30px;
                bottom: 30px
            }
        }

        .working-process .shape-3 {
            position: absolute;
            top: 150px;
            right: 50px;
            height: 5px;
            width: 60px;
            background: #fff;
            transform: rotate(-18deg);
            animation: rotated linear 30s infinite
        }

        @media(max-width:767px) {
            .working-process .shape-3 {
                right: 20px;
                top: 50px
            }
        }

        .working-process .shape-3::before {
            position: absolute;
            content: '';
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            height: 60px;
            width: 5px;
            background: #fff
        }

        .working-process .shape-4 {
            position: absolute;
            bottom: 75px;
            left: 150px;
            height: 5px;
            width: 50px;
            background: #fff;
            transform: rotate(-18deg);
            animation: rotated linear 30s infinite;
            opacity: .7
        }

        @media(max-width:767px) {
            .working-process .shape-4 {
                left: 20px;
                bottom: 50px
            }
        }

        .working-process .shape-4::before {
            position: absolute;
            content: '';
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            height: 50px;
            width: 5px;
            background: #fff;
            opacity: .7
        }

        @keyframes rotatey {
            0% {
                transform: rotateY(-360deg) rotateX(-90deg)
            }

            100% {
                transform: rotateY(360deg) rotateX(90deg)
            }
        }

        @-webkit-keyframes rotatey {
            0% {
                transform: rotateY(-360deg) rotateX(-90deg)
            }

            100% {
                transform: rotateY(360deg) rotateX(90deg)
            }
        }

        @keyframes rotated {
            0% {
                transform: rotate(-360deg)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        @-webkit-keyframes rotated {
            0% {
                transform: rotate(-360deg)
            }

            100% {
                transform: rotate(360deg)
            }
        }
    </style>
@endpush

@section('content')
    <div class="jumbotron banner">
        <div class="container">
            <h2 class="title text-center text-white">Revolutionising the way locums manage their finances</h2>
        </div>
    </div>
    <div class="container text-center">
        <h2 class="head1">On the go bookkeeping, invoice management and much much more....</h2>
        <br />
        <br />
        <h3>The first accounting management platform that interacts with your locum bookings</h3>
        <hr>
    </div>
    <div class="img-area">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/L3.png" class="fst-bg float-left" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/L2.jpg" class="trd-bg float-left" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/L1.jpg" class="snd-bg float-left" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/Centre.png" class="main-bg text-center" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/R1.jpg" class="snd-bg float-right" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/R2.png" class="trd-bg float-right" alt="">
        <img src="/frontend/locumkit-template/new-design-assets/images/account/R3.png" class="fst-bg float-right" alt="">
    </div>
    <div class="btn-area0 container mb-5">
        <button type="button" class="btn w-100 my-1 mt-5" data-toggle="collapse" data-target="#demo1">Locumkit Accounting</button>
        <div id="demo1" class="collapse">
            <div class="row my-4">
                <div class="col-md-6">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/Centre.png" class="w-100" alt="">
                </div>
                <div class="col-md-6 position-relative">
                    <div class="my-auto">
                        <h3>Locumkit Accounting</h3>
                        <p class="account-custom">
                            Are you starting in the world of locuming or are you are just looking to switch Accountants? <br><br>
                            Whether you trade as a sole trader or a limited company, Locumkit has all the expertise to free you to focus on your locuming. A bespoke service and platform built solely for locums by people who are locums
                            themselves. <br><br>
                            At Locumkit aim to bring you up to date with the digital age - which means saying goodbye to those spreadsheets, notes & paperwork. The platform is very easy to use and interprets how well you are trading. You will
                            need to provide some information but we have made this as effortless as possible. <br><br>
                            Our accounting platform is available to use via desktop or through an app and comes with the support of a team who are specialists in locum accounting led by a dual qualified locum and chartered accountant. Register
                            now for free and see how Locumkit can simplify your life.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="btn w-100 my-2" data-toggle="collapse" data-target="#demo2">Locumkit Invoice Management</button>
        <div id="demo2" class="collapse mb-md-5">
            <div class="row my-4">
                <div class="col-md-6 my-5 px-5">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/area2-1.png" class="w-75" alt="">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/L3.png" class="area2-img2" alt="">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/area2-2.png" class="area2-img1" alt="">
                </div>
                <div class="col-md-6 position-relative">
                    <div class="my-auto">
                        <h3>Locumkit Invoicing</h3>
                        <p class="account-custom">
                            In addition to logging your income and expenses you can also send and manage your invoices. Most locums leave their invoicing for later, often last minute and it can turn out to become an unappealing task.<br><br>
                            With our Open Invoices report you can track down who is yet to pay and also how overdue the invoice is (we even tell you if the invoice has been sent or not)<br><br>
                            You can do this all on the move or even your lunch time, all within a few clicks.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="btn w-100 my-2" data-toggle="collapse" data-target="#demo3">Locumkit Reports</button>
        <div id="demo3" class="collapse">
            <div class="row my-4">
                <div class="col-md-6">
                    <h3>Locumkit Reports</h3>
                    <p class="account-custom">
                        Track your trading patterns with Locumkit reporting. You can assess your trading patterns and make more informed business choices. <br><br>
                        Always get an estimation of how much tax you will need to pay - With Locumkit cloud Accounting you can calculate how much dividends you can take from your company without falling foul of HMRC rules. <br><br>
                        Our platform is customised to the exact needs of a locum, therefore enabling you to have better reporting and efficiency of locuming. Reports are live and instantly updated with the latest input. Over time you can even
                        compare to see your month to month or even year to year trading comparisons.
                    </p>
                </div>
                <div class="col-md-6 position-relative">
                    <div class="my-auto mt-5">
                        <img src="/frontend/locumkit-template/new-design-assets/images/account/area3-0.png" class="area3-2" alt="">
                        <img src="/frontend/locumkit-template/new-design-assets/images/account/area3-1.png" class="area3-1" alt="">
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="btn w-100 my-2" data-toggle="collapse" data-target="#demo4">Locumkit Support</button>
        <div id="demo4" class="collapse">
            <div class="row my-4">
                <div class="col-md-6 my-md-auto">
                    <h3>Locumkit Support</h3>
                    <p class="account-custom">
                        You have our team of Accountants with you at every step of the way. You can contact us via email, on the telephone, our social media platforms or even grab one of us a CET events as we go about getting our points also.
                        <br><br>
                        We will always keep you updated with the latest tax news, budgets, IR35 etc. and how it can affect you in your day to day trading. <br><br>
                        We are not any Accountants. We pride ourselves on being specialist Accountants for Opticians. That’s because our in-house Accounting team is led by someone who is just like you, a locum, so knows the industry inside out.
                        In addition he is also a Chartered Accountant; knowing how to be the most tax efficient.
                    </p>
                </div>
                <div class="col-md-6 my-auto mt-5 px-4">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/area4.png" class="w-100 none-shadow mb-3" alt="">
                </div>
            </div>
        </div>
        <button type="button" class="btn w-100 my-2" data-toggle="collapse" data-target="#demo5">Locumkit Mobile</button>
        <div id="demo5" class="collapse">
            <div class="row my-4">
                <div class="col-sm-2 mx-auto mt-5">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/R3.png" class="area5 mb-3" alt="">
                </div>
                <div class="col-sm-10 my-auto">
                    <h3>Locumkit Mobile</h3>
                    <p class="account-custom">
                        You can access Locumkit via our app (availbale on iOS and Android). <br><br>
                        Receive pop ups for income and expenses, which automatically update your tax figures. <br><br>
                        Receive reminders for your upcoming locum bookings on the go. <br><br>
                        All these features allow you to be in control of your finances 24/7 and save you the need to set time aside for any admin work.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="intro-area container mb-5">
        <h2 class="head1 mb-5 text-center">What you get with Locumkit Accounting</h2>
        <div class="row">
            <div class="col-md-6">
                <ul class="mb-4">
                    <li>Instant set up - Register and get going</li>
                    <li>24/7 access to our online bookkeeping tool</li>
                    <li>Unlimited accountancy support from industrial specialist</li>
                    <li>Add unlimited number of transaction (income, expenses)</li> <br>
                </ul>
                <ul class="mb-4">
                    <li>Dashboard summarising your financial situation</li>
                    <li>Send invoices within a few clicks</li>
                    <li>Real time review of your tax liability</li>
                    <li>Up to date reports on how changes in the financial landscape can effect you as a locum</li>
                    <li>Review up to date trading patterns (Income by area/supplier, expenses by category/etc., no of days worked, etc.)</li>
                    <li>Search transactions by description</li>
                    <li>Instant update on invoicing report</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="mb-4">
                    <li>Assitance in setting up a limited company</li>
                    <li>Register with HMRC for Tax and NI</li>
                    <li>Personal Self-Assessment Tax Returns</li>
                    <li>Financial Accounts and Corporation Tax Returns</li>
                    <li>Pay tax on any profit</li>
                    <li>Set up a PAYE system for any employees & manage payroll</li>
                    <li>Register for VAT if necessary</li> <br>
                </ul>
                <ul>
                    <li>Assitance with HMRC records check</li>
                    <li>Tax planning advise to maxmise tax efficiency</li>
                    <li>Advanced Tax Planning (Capital Gains Tax including Entrepreneurs Relief, Inheritance Tax & Residency Tax)</li>
                    <li>Be prepared for Making Tax Digital</li>
                    <li>IR35 review</li>
                </ul>
            </div>
        </div>
        <hr />
        <h2 class="head1 mt-5 text-center">Why Locumkit</h2>
        <p class="account-custom">
            Locumkit is a bespoke platform designed solely for locums. We continuously improve our platform from feedback from locums such as you. As we have been working with locums for years, we are confident in our services. In addition many
            of our staff are locums too so have the same working patterns as you, allowing us to perfect the platform. <br><br>
            Locumkit has been working with locums like youself for some time, so we are confident we can offer you the very best. Add to that the fact we are locums ourself so have the same trading mechanism as you, we are confident in saying
            we are specialist for you. <br><br>
            Take the stress out of your all your admin duties, ultimately allowing you to focus on taking care of your patients. We at Locumkit are continuously looking to innovate and therefore ensure you have the latest technologies enabling
            you to work in the most cost effective and efficient manner. <br><br>
            We have our own in-house Accountants - there is no affiliation, no partnership. We help you right from start to finish, from your locum bookings right through to filing with HMRC and Companies House. Spend more quality time with
            friends & family. Do the things you want to do rather than dealing with tedious admin work. <br><br>
            If you are ready to get started with Locumkit Accounting then why not contact us. We serve nationwide so someone from our team will contact you to discuss your situation and the best plan for you.
        </p>
    </div>
    <div class="working-process">
        <div class="row justify-content-center">
            <div class="section-title text-center">
                <h2 class="title">Locumkit simplifies Accounting
                    <span>
                        <span></span>
                    </span>
                </h2>
                <p></p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-6 col-sm-7">
                <div class="working-item item-1 text-center">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/doctor.png" alt="">
                    <h5 class="title">Bespoke for locums</h5>
                    <p>Built on first-hand experience of locuming</p>
                    <div class="dot-1">
                        <img src="/frontend/locumkit-template/new-design-assets/images/account/working-dot-1.png" alt="working">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-7">
                <div class="working-item item-2 text-center">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/cloud-account.png" alt="">
                    <h5 class="title">Cloud</h5>
                    <p>Works wherever you are - download our Andorid or iOS app now</p>
                    <div class="dot-2">
                        <img src="/frontend/locumkit-template/new-design-assets/images/account/working-dot-2.png" alt="working">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-7">
                <div class="working-item item-3 text-center">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/support.png" alt="">
                    <h5 class="title">Unlimited Support</h5>
                    <p>With you every step of the way</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-7">
                <div class="working-item item-4 text-center">
                    <img src="/frontend/locumkit-template/new-design-assets/images/account/relax.png" alt="">
                    <h5 class="title">Sit back and relax</h5>
                    <p>RLet us take care of your accounting and admin work</p>
                    <div class="dot-3">
                        <img src="/frontend/locumkit-template/new-design-assets/images/account/working-dot-1.png" alt="working">
                    </div>
                </div>
            </div>
        </div>
        <div class="shape-1"></div>
        <div class="shape-2"></div>
        <div class="shape-3"></div>
        <div class="shape-4"></div>
    </div>
@endsection
