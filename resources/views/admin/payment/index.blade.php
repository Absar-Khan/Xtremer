
@extends('admin.layout.app')
@section('content')
    <div class="main-container container">
        @include('admin.layout.sidebar')
<div class="main-container container">
    <div id="sidebar" class="sidebar sidebar-fixed col-lg-2 visible-lg">
        <ul class="nav nav-list">

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-user"></i>
                    <span class="menu-text">Users</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-tower"></i>
                    <span class="menu-text">Roles</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/role">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/role/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-gbp"></i>
                    <span class="menu-text">Package</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/package">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/package/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-flash"></i>
                    <span class="menu-text">Package Resources</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/packageresource">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/packageresource/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-book"></i>
                    <span class="menu-text">Category</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/professional">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/professional/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-question-sign"></i>
                    <span class="menu-text">Question</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/question">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/question/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li class="open active">
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-bookmark"></i>
                    <span class="menu-text">Payment</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li class="active">
                        <a href="{{route('payment.History')}}">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            History </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-question-sign"></i>
                    <span class="menu-text">Feedback Question</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/feedback">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            List </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/feedback/create">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Create </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-star-empty"></i>
                    <span class="menu-text">Feedback Management</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/feedback/user-feedback">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            User Feedback </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/feedback/dispute-feedback">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Dispute Feedback </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-gbp"></i>
                    <span class="menu-text">Finance </span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="/admin/config/user/finance">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Records </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/finance/tax">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            Tax Setting </a>
                    </li>
                    <li>
                        <a href="/admin/config/user/finance/ni-tax">
                            <i class="glyphicon glyphicon-arrow-right"></i>
                            NI Tax Setting </a>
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
            </ul>
        </div>
        <div class="page-content">
            <table class="table clickable table-striped table-hover">
                <colgroup>
                    <col width="15%">
                    <col width="20%">
                    <col width="7%">
                    <col width="8%">
                    <col width="30%">
                    <col width="5%">
                    <col width="5%">
                </colgroup>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Information (Card/token)</th>
                        <th>Status</th>
                        <th class="text-center">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentHistory as $paymentHistory)
                    <tr>
                        <td>{{$paymentHistory->user->firstname}}</td>
                        <td><a href="/cdn-cgi/l/email-protection" class="_cf_email_"
                                data-cfemail="790b161b100a1617094e483911160d14181015571a1614">{{$paymentHistory->email}}<a>
                        </td>
                        <td>{{$paymentHistory->price}}</td>
                        <td>{{$paymentHistory->payment_type}}</td>
                        <td>{{$paymentHistory->payment_token}}</td>
                        <td> <a href="/admin/config/user/paymenthistory/updatepending/70">{{$paymentHistory->payment_status==1?"Paid":"UnPaid"}}</a></td>
                        <td class="text-center">
                            <a href="/admin/config/user/paymenthistory/delete/70" class="delete-line">
                                <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                    alt="Delete">
                            </a>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            <div class="pagination">
                <link rel="stylesheet"
                    href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
                <p class="clearfix">
                <ul class="paginator-div">
                    <li class="active">1</li>
                    <li>
                        <a class="button float"
                            href="https://admin.locumkit.com/admin/config/user/paymenthistory?page=2">
                            2 </a>
                    </li>
                    <li>
                        <a class="button float"
                            href="https://admin.locumkit.com/admin/config/user/paymenthistory?page=3">
                            3 </a>
                    </li>
                    <li class="next">
                        <a class="button float"
                            href="https://admin.locumkit.com/admin/config/user/paymenthistory?page=2">
                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li class="next">
                        <a class="button float"
                            href="https://admin.locumkit.com/admin/config/user/paymenthistory?page=3">
                            <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
                </p>
            </div>
            <script data-cfasync="false"
                src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
            <script type="text/javascript">
                Gc.initTableList();
            </script>
        </div>
    </div>
</div>

@endsection
