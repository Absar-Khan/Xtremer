@extends('admin.layout.app')
@section('content')
 
        <div class="main-container container">
            <div id="sidebar" class="sidebar sidebar-fixed col-lg-2 visible-lg">
                <ul class="nav nav-list">
                    <li class="open active">
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-cog"></i>
                            <span class="menu-text">Configuration</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li class="active">
                                <a href="/admin/config/general">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    General </a>
                            </li>
                            <li>
                                <a href="/admin/config/email">
                                    <i class="glyphicon glyphicon-envelope"></i>
                                    Email Newsletter </a>
                            </li>
                            <li>
                                <a href="/admin/config/notification">
                                    <i class="glyphicon glyphicon-envelope"></i>
                                    Notification Settings </a>
                            </li>


                        </ul>
                    </li>
                    <li>
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-list-alt"></i>
                            <span class="menu-text">Report</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="/admin/config/report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Block User Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/new-user-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    New User Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/package-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Package Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/leave-user">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Leave User Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/last-login-user">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Last Login User Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/emp-job-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Employer Job Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/fre-job-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Locum Job Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/package-income-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Package Income Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/private-freelancer-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Private Locum Report </a>
                            </li>
                            <li>
                                <a href="/admin/config/report/private-store-report">
                                    <i class="glyphicon glyphicon-arrow-right"></i>
                                    Locum Private Job Report </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="col-lg-12 main-content">
                <div id="breadcrumbs" class="breadcrumbs">
                    <div id="menu-toggler-container" class="hidden-lg">
                        <span id="menu-toggler">
                            <i class="glyphicon glyphicon-new-window"></i>
                            <span class="menu-toggler-text">Menu</span>
                        </span>
                    </div>
                    <ul class="breadcrumb">
                        <li>
                            <i class="glyphicon glyphicon-home home-icon"></i>
                            <a href="/admin">Dashboard</a>
                        </li>
                        <li>
                            <a href="/admin/config">Config</a>
                        </li>
                        <li class="active">
                            General </li>
                    </ul>
                </div>
                <div class="page-content">
                    <form method="post" class="relative&#x20;form-horizontal"
                        action="&#x2F;admin&#x2F;config&#x2F;general">
                        <div id="accordion">
                            <h3>General</h3>
                            <div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="site_name">Site
                                        name</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="site_name" id="site_name" class="form-control"
                                            value="Locumkit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label&#x20;col-lg-2" for="site_addr">Site Address</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="site_addr" id="site_addr" class="form-control"
                                            value>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="site_mobile">Site
                                        Contact Number</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="site_mobile" id="site_mobile" class="form-control"
                                            value="07452&#x20;998&#x20;238">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="site_email">Site
                                        Eamil</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="site_email" id="site_email" class="form-control"
                                            value="admin&#x40;locumkit-php.local">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="site_currency">Site
                                        Currency</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="site_currency" id="site_currency"
                                            class="form-control" value>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="email_currency">Email
                                        Currency Symbol</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="email_currency" id="email_currency"
                                            class="form-control" value="&amp;pound&#x3B;">
                                    </div>
                                </div>
                            </div>
                            <h3>Payment Paypal Setting</h3>
                            <div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="payment_mode">Payment
                                        Mode</label>
                                    <div class="col-lg-10">
                                        <select name="payment_mode" id="payment_mode" class="form-control">
                                            <option value="sandbox">Sandbox</option>
                                            <option value="live" selected="selected">Live</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2"
                                        for="payment_email">Email</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="payment_email" id="payment_email"
                                            class="form-control" value="locumkit&#x40;gmail.com">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2"
                                        for="payment_api_user_name">Api User Name</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="payment_api_user_name" id="payment_api_user_name"
                                            class="form-control" value="locumkit_api1.gmail.com">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="payment_api_pass">API
                                        Password</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="payment_api_pass" id="payment_api_pass"
                                            class="form-control" value="8HKA5CZTG66P9TSJ">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="payment_api_key">API
                                        Key</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="payment_api_key" id="payment_api_key"
                                            class="form-control" value="ACK0LpCt36OqvfCM2B-45Xz0zObxAlaOg.QOzBOuBfkMrij">
                                    </div>
                                </div>
                            </div>
                            <h3>Admin Mail Setting</h3>
                            <div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="mail_from">From
                                        E-mail</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="mail_from" id="mail_from" class="form-control"
                                            value="admin&#x40;locumkit.com">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="mail_from_name">From
                                        name</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="mail_from_name" id="mail_from_name"
                                            class="form-control" value="Locumkit">
                                    </div>
                                </div>
                            </div>
                            <h3>Social Media Setting</h3>
                            <div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="fb">Facebook
                                        Link</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="fb" id="fb" class="form-control"
                                            value="mehttps_123www.facebook.com&#x2F;locumkit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="gp">Google
                                        Link</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="gp" id="gp" class="form-control" value>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="li">LinkedIn
                                        Link</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="li" id="li" class="form-control"
                                            value="mehttps_123www.linkedin.com&#x2F;company&#x2F;locumkit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="tw">Twitter
                                        Link</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="tw" id="tw" class="form-control" value>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="pi">Pinterest
                                        Link</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="pi" id="pi" class="form-control" value>
                                    </div>
                                </div>
                            </div>
                            <h3>Locum Search Setting</h3>
                            <div>
                                <div class="form-group">
                                    <label class="required&#x20;control-label&#x20;col-lg-2" for="qusMatch">Question match
                                        % </label>
                                    <div class="col-lg-10">
                                        <input type="text" name="qusMatch" id="qusMatch" class="form-control"
                                            value="60">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="margin-top-30">
                            <input id="input-save" type="submit" class="btn btn-warning" value="Save"
                                name="submit">
                        </div>
                    </form>
                    <script type="text/javascript">
                        $(function() {
                            Gc.saveCommand();
                            Gc.checkDataChanged();
                            $('#accordion').accordion({
                                heightStyle: "content",
                                collapsible: true
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
@endsection
