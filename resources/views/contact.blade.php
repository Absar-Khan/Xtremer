@extends('layouts.app')

@section('content')
    <section class="innerhead smallhead">
        <div class="container-fluid">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 bannercont animate text-center" data-anim-type="zoomIn" data-anim-delay="800">
                        <div class="center">
                            <h1>Contact Us</h1>
                        </div>
                        <div class="breadcrum-sitemap">
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="javascript:void(0);">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contform innerlayout">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 inbox">
                    <div class="col-md-7 col-sm-7 col-xs-12 formlft animate" data-anim-type="fadeInLeft" data-anim-delay="800">
                        <form action="{{ route('post.contact') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required="required">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required="required" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$">
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" required></textarea>
                            </div>
                            <div class="form-group">
                                <div class="g-recaptcha" data-sitekey="{{ config('app.google_recaptcha_site_key') }}"></div>
                            </div>
                            <button type="submit" class="btn btn-default btn-1 lkbtn"> Submit </button>
                        </form>
                    </div>
                    <div class="col-md-5 col-sm-5 col-xs-12 formrgt animate" data-anim-type="fadeInRight" data-anim-delay="800">
                        <h3>Contact Information</h3>
                        <ul class="conticons">
                            <li>
                                <a href="javacsript:void(0)">
                                    <i class="fa fa-map-marker" aria-hidden="true"></i> Test address </a>
                            </li>
                            <li><a href="tel:12345678"><i class="fa fa-phone" aria-hidden="true"></i> 012345678 </a></li>
                            <li><a href="mailto:admin@locumkit.com"><i class="fa fa-envelope" aria-hidden="true"></i> admin@locumkit.com </a></li>
                        </ul>
                        <h3>Social Media</h3>
                        <ul class="list-inline socialicon">
                            <li><a href="https://www.facebook.com/locumkit" target="_blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/locumkit" target="_blank"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src='https://www.google.com/recaptcha/api.js'></script>
@endpush
