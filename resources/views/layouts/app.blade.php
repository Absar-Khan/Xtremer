<!DOCTYPE html>
<html lang="en">

<head>

    <title>Locum Optician Agency | Locum Dispensing Optician - Locumkit.Com | Locum Accountant</title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="description"
          content="LocumKit is a bespoke platform which acts for Locum Optometrists and Locum Dispensing Opticians. We offer it all from Accountancy to locum bookings. We connects locum Optometrists and Opticians with employers">
    <meta name="keywords" content="Locum agency, Locum optician agency, Locum dispensing optician">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="/frontend/locumkit-template/new-design-assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="/frontend/locumkit-template/new-design-assets/css/animations.min.css" type="text/css" rel="stylesheet">
    <link href="/frontend/locumkit-template/new-design-assets/css/theme.css" type="text/css" rel="stylesheet">
    <link href="/frontend/locumkit-template/new-design-assets/css/style.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootsrap-5.css') }}">
    <link href="/frontend/locumkit-template/new-design-assets/css/theme-fonts.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="/frontend/locumkit-template/new-design-assets/css/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', `{{ config('app.google_tag_manager_id') }}`);
    </script>

    <style>
        #mc_embed_signup input.mce_inline_error {
            border-color: #6B0505;
        }

        #mc_embed_signup div.mce_inline_error {
            margin: 0 0 1em 0;
            padding: 5px 10px;
            background-color: #6B0505;
            font-weight: bold;
            z-index: 1;
            color: #fff;
        }
    </style>

    @stack('styles')
</head>

<body>

    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('app.google_tag_manager_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <div id="loader-div" style="display: none;">
        <div class="loader"></div>
    </div>

    <header class="header">
        <div class="container-fluid headbar">
            <div class="container">
                <div class="row">
                    <nav class="navbar navbar-default">
                        <div class="container">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <a class="navbar-brand" href="/">
                                    <img src="/frontend/locumkit-template/new-design-assets/img/logo.png" title="Locumkit" alt="Locumkit" width="80px" style="width: 60px; transition: all 0.4s ease 0s;">
                                </a>
                            </div>
                            <div id="navbar" class="navbar-collapse collapse">
                                <ul class="nav navbar-nav navbarmid">
                                    <li class="@if (Route::currentRouteName() === 'index') active @endif"><a href="/">Home</a>
                                    </li>
                                    <li><a href="/contact">Contact Us</a>
                                    </li>

                                    <li><a href="/accountancy" title="Accountancy" alt="Luis">Accountancy</a></li>

                                    @guest
                                        <li><a href="javascript:void(0);" title="Log In" alt="Log In" data-toggle="modal" data-target="#login-form-model">Log In</a></li>
                                        <li class="@if (Route::currentRouteName() === 'register') active @endif"><a href="/register" title="Register" alt="Register">Register</a></li>
                                    @else
                                        @can('is_freelancer')
                                            <li><a href="/freelancer/dashboard" title="Dashboard" alt="Dashboard">My Dashboard</a></li>
                                        @endcan
                                        @can('is_employer')
                                            <li><a href="/employer/dashboard" title="Dashboard" alt="Dashboard">My Dashboard</a></li>
                                        @endcan
                                        <li>
                                            <a href="javascript:void(0);" onclick="$('#logout-form').submit();" title="Logout" alt="Logout"><i class="fa fa-power-off" aria-hidden="true"></i></a>
                                        </li>
                                        <form style="display: none;" aria-hidden="true" action="/logout" id="logout-form" style="display: inline-block;" method="post" hidden>
                                            @csrf
                                        </form>
                                    @endguest

                                </ul>
                                <ul class="nav navbar-nav navbar-right hidden-xs">
                                    <a href="https://play.google.com/store/apps/details?id=com.FuduGo.Locumkit&amp;hl=en" target="_blank"><img src="/frontend/locumkit-template/new-design-assets/images/googleplay.png"
                                             class="Locumkit Google Play"></a>
                                    <a href="https://itunes.apple.com/gb/app/locumkit/id1362518464" target="_blank"><img src="/frontend/locumkit-template/new-design-assets/images/appstore.png" class="Locumkit App Store"></a>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <div class="modal fade-scale" id="sremail" tabindex="-1" role="dialog">
        <div class="modal-dialog cmnpopup bvpop" role="document">
            <div class="modal-content nobshadow col-md-12 col-sm-12 col-xs-12">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <div class="inbox" id="video-iframe">
                </div>
            </div>
        </div>
    </div>

    <div id="login-form-model" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" onclick="close_dive('profession_question');">×</button>
                    <section class="signsc">
                        <div class="innerhead signlft">
                            <div class="container-fluid">
                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                    <div class="center">
                                        <h1>Work the way you <br> want. Find opportunities <br> around you.</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="signrgt">
                            <div class="col-md-12 col-sm-12 col-xs-12 formlft">
                                <h2>Welcome back!</h2>
                                <form action="{{ route('login') }}" method="post" id="signinform">
                                    @csrf
                                    <div class="form-group">
                                        <label for="email">Enter your email or username</label>
                                        <input type="text" class="form-control" id="login-email" name="login" placeholder="Enter username or email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Enter your password</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required="">
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12 btnbx">
                                        <button type="submit" class="btn btn-default btn-1 lkbtn"><span>Login</span></button>
                                    </div>
                                    <div class="col-md-6 col-sm-6 linkbx col-xs-12">
                                        <a href="{{ route('password.request') }}" class="simpllink">Forgot password?</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer animate fadeInUp" data-anim-type="fadeInUp" data-anim-delay="800">
        <div class="container-fluid">
            <div class="container">
                <div class="row foocolums">
                    <div class="col-md-4 col-sm-3 col-xs-12 fooc1">
                        <div class="footer-logo">
                            <img src="/frontend/locumkit-template/img/logo.png" title="Locumkit" alt="Locumkit" width="110px">
                        </div>
                        <p>To subscribe to our newsletter please enter your email below.</p>

                        {{-- Mainlchip embed subcriber form started --}}
                        <link href="//cdn-images.mailchimp.com/embedcode/classic-10_7.css" rel="stylesheet" type="text/css">
                        <style type="text/css">
                            div#mc_embed_signup form {
                                padding: 0;
                            }

                            input#mc-embedded-subscribe {
                                margin: 0;
                                width: 100px !important;
                                text-transform: uppercase;
                                border-color: #25a8dd;
                                border-radius: 0;
                                float: left !important;
                                clear: none;
                            }

                            input#mce-EMAIL {
                                border-color: #fff;
                                border-radius: 0;
                                width: 66% !important;
                                float: left;
                            }

                            div#mce-responses {
                                padding: 0 !important;
                                margin: 0px !important;
                            }

                            div#mce-error-response {
                                margin: 0 !important;
                            }
                        </style>
                        <div id="mc_embed_signup">
                            <form action="//fudugosolutions.us13.list-manage.com/subscribe/post?u=41b543e3133f958b3c58df8b5&amp;id=fb441ef5f1" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form"
                                  class="validate" target="_blank" novalidate="novalidate">
                                <div id="mc_embed_signup_scroll">
                                    <div class="mc-field-group form-group">
                                        <input type="email" value="" name="EMAIL" class="required email" id="mce-EMAIL" placeholder="Email Address" aria-required="true">
                                        <input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="btn btn-default btn-1 lkbtn">
                                    </div>
                                    <div id="mce-responses" class="clear">
                                        <div class="response" id="mce-error-response" style="display:none"></div>
                                        <div class="response" id="mce-success-response" style="display:none"></div>
                                    </div>
                                    <div style="position: absolute; left: -5000px; top:0" aria-hidden="true"><input type="text" name="b_41b543e3133f958b3c58df8b5_fb441ef5f1" tabindex="-1" value=""></div>
                                </div>
                            </form>
                        </div>
                        <script type="text/javascript" src="//s3.amazonaws.com/downloads.mailchimp.com/js/mc-validate.js"></script>
                        <script type="text/javascript">
                            (function($) {
                                window.fnames = new Array();
                                window.ftypes = new Array();
                                fnames[0] = 'EMAIL';
                                ftypes[0] = 'email';
                                fnames[1] = 'FNAME';
                                ftypes[1] = 'text';
                                fnames[2] = 'LNAME';
                                ftypes[2] = 'text';
                            }(jQuery));
                            var $mcj = jQuery.noConflict(true);
                        </script>
                        {{-- Mainlchip embed subcriber form ended --}}
                    </div>
                    <div class="col-md-2 col-sm-3 col-xs-12 fooc2">
                        <h5>Useful Links</h5>
                        <ul class="carretlist">
                            <li><a href="/about">About Us</a></li>
                            <li><a href="/contact">Contact Us</a></li>
                            <li><a href="/term-condition">Terms of use</a></li>
                            <li><a href="/privacy-policy">Privacy Policy</a></li>
                            <li><a href="/sitemap">Sitemap</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-sm-3 col-xs-12 fooc3">
                        <h5>Recent Posts</h5>
                        <ul class="carretlist">
                            @foreach ($latest_blogs as $blog)
                                <li>
                                    <a href="/blog/{{ $blog->slug }}"> {{ $blog->title }} </a>
                                    <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $blog->created_at->format('d M y') }} </span>
                                </li>
                            @endforeach
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-sm-3 col-xs-12 fooc4">
                        <h5>Contact Us</h5>
                        <ul>
                            <li><a href="tel:07452 998 238"><i class="fa fa-phone" aria-hidden="true"></i>07452 998 238</a></li>
                            <li><a href="mailto:admin@locumkit.com"><i class="fa fa-envelope" aria-hidden="true"></i>admin@locumkit.com</a></li>
                        </ul>
                        <ul class="list-inline socialicon">
                            <li><a href="https://www.facebook.com/locumkit" target="_blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/locumkit" target="_blank"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                        <p>Copyright © {{ today()->format('Y') }} Locumkit - All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <script type="text/javascript" id="cookieinfo" src="/frontend/locumkit-template/new-design-assets/js/cookieinfo.min.js" data-bg="#ffffff" data-fg="#000000" data-link="#00a8dd" data-cookie="CookieInfoScript" data-text-align="left"
            data-close-text="I Agree"></script>

    <div id="alert-modal" class="alert-modal modal fade">
        <div class="modal-dialog">

            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Locumkit</h4>
                </div>
                <div class="modal-body">
                    <h3 id="alert-message"></h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="close-alert btn btn-default" data-dismiss="modal" onclick="window.location.reload()">Ok</button>
                </div>
            </div>
        </div>
    </div>

    <div id="alert-confirm-modal" class="alert-modal modal fade">
        <div class="modal-dialog">

            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Locumkit</h4>
                </div>
                <div class="modal-body">
                    <h3 id="alert-message"></h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" id="confirm">Yes</button>
                    <button type="button" class="close-alert btn btn-default">No</button>
                </div>
            </div>
        </div>
    </div>

    <div id="manage-bank-income" class="modal fade financepopup" role="dialog">
        <div class="modal-dialog">
            <form action="" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">×</button>
                        <h4 class="modal-title">Locumkit</h4>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12 pad0 financeform">
                            <div class="form-group" id="bank_date">
                                <div class="pull-left" style="display: none;">
                                    <input name="in_bank" id="modal-in_bank" value="1" type="hidden">
                                </div>
                                <div class="input-group" id="for-display" style="display: block;">
                                    <p>Please enter the date the transaction hit the bank</p>
                                    <input type="hidden" name="in_bankid" id="in_bankid">
                                    <input type="text" class="form-control financein_bankdate readonly hasDatepicker" name="in_bankdate" id="in_bankdate" placeholder="dd/mm/yyyy" required="">
                                    <button type="submit" class="btn btn-info" name="income-bank-btn" value="income-bank-btn" id="income-bank-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="manage-bank-expense" class="modal fade financepopup" role="dialog">
        <div class="modal-dialog">
            <form action="" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">×</button>
                        <h4 class="modal-title">Locumkit</h4>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12 pad0 financeform">
                            <div class="form-group" id="bank_date">
                                <div class="pull-left" style="display:none">
                                    <input name="ex_bank" id="modal-ex_bank" value="1" type="hidden">
                                </div>
                                <div class="input-group" id="for-displayex" style="display:block">
                                    <p>Please enter the date the transaction hit the bank</p>
                                    <input type="hidden" name="ex_bankid" id="ex_bankid">
                                    <input type="text" class="form-control financeex_bankdate readonly hasDatepicker" name="ex_bankdate" id="ex_bankdate" placeholder="dd/mm/yyyy" required="">
                                    <button type="submit" class="btn btn-info" id="expense-bank-btn" name="expense-bank-btn" value="expense-bank-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <a href="javascript:" id="return-to-top" class="onHoverWave" style="display: inline;"><i class="fa fa-arrow-up"></i></a>

    <script src="/frontend/locumkit-template/new-design-assets/js/jquery-3.3.1.min.js" type="text/javascript"></script>
    <script src="https://code.jquery.com/jquery-migrate-3.0.0.min.js"></script>
    <script src="/frontend/locumkit-template/new-design-assets/js/jquery-ui.js" type="text/javascript"></script>
    <script src="/frontend/locumkit-template/new-design-assets/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="/frontend/locumkit-template/new-design-assets/js/animations.min.js" type="text/javascript"></script>
    <script src="/frontend/locumkit-template/new-design-assets/js/theme.js" type="text/javascript"></script>
    <script type="text/javascript" src="/frontend/locumkit-template/new-design-assets/js/jquery.dataTables.min.js" charset="UTF-8"></script>
    <script type="text/javascript">
        $(function() {
            $("#datepicker").datepicker({
                changeMonth: true,
                changeYear: true,
                showButtonPanel: true,
                dateFormat: "yy-mm-dd",
                yearRange: '1950:2000', // specifying a hard coded year range
                onClose: function(dateText, inst) {
                    var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
                    var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
                    $(this).datepicker('setDate', new Date(year, month, 1));
                }
            });
        });
    </script>

    <script type="text/jscript">
	    $("#loader-div").hide(100);
	</script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    {{-- Notification and error, success messages --}}
    @include('components.validation-notifications')

    @stack('scripts')

    <div id="ui-datepicker-div" class="ui-datepicker ui-widget ui-widget-content ui-helper-clearfix ui-corner-all"></div>
</body>

</html>
