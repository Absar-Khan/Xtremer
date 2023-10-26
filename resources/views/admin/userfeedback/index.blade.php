@extends('admin.layout.app')
@section('content')
    @inject('controller', 'App\Http\Controllers\admin\UserFeedbackController')

    <div class="main-container container">
        @include('admin.layout.sidebar')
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
                        <a href="/admin/config">Feedback Management</a>
                    </li>
                    <li class="active">
                        User Feedback </li>
                </ul>
            </div>
        </div>
        <div class="page-content" style="margin-top: -10px;">
            <div class="question">
                <div class="qus-tabs">
                    <ul>
                        <li class="active"><a
                                href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre">Locum</a>
                        </li>
                        <li class=""><a
                                href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=emp">Employer</a>
                        </li>
                    </ul>
                </div>
                <div id="fre-tab">
                    <div class="cat-tabs">
                        <ul>
                            <li class=""><a
                                    href="">Audiologists</a>
                            </li>
                            <li class=""><a
                                    href="">Dentistry</a>
                            </li>
                            <li class=""><a
                                    href="">Dispensing
                                    Optician / Contact lens Optician</a></li>
                            <li class=""><a
                                    href="">Domiciliary
                                    Opticians</a></li>
                            <li class="active"><a
                                    href="">Optometry</a>
                            </li>
                            <li class=""><a
                                    href="">Pharmacy</a>
                            </li>
                            <li class=""><a
                                    href="">test
                                </a></li>
                        </ul>
                    </div>
                    <table class="table clickable table-striped table-hover">
                        <colgroup>
                            <col width="5%">
                            <col width="5%">
                            <col width="15%">
                            <col width="15%">
                            <col width="15%">
                            <col width="10%">
                            <col width="5%">
                            <col width="5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Sr. No</th>
                                <th>Job ID</th>
                                <th>Feedback From</th>
                                <th>Feedback To</th>
                                <th>Average Rate</th>
                                <th>Feedback Status</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-transform: capitalize;">1</td>
                                <td style="text-transform: capitalize;">#14</td>
                                <td style="text-transform: capitalize;">Isidro Steuber (3)</td>
                                <td style="text-transform: capitalize;">Francesco Powlowski (2)</td>
                                <td>
                                    <div id="stars-rating">
                                        <span class="glyphicon glyphicon-star"></span>
                                        <span class="glyphicon glyphicon-star"></span>
                                        <span class="glyphicon glyphicon-star"></span>
                                        <span class="glyphicon glyphicon-star"></span>
                                        <span class="glyphicon glyphicon-star-empty"></span>
                                    </div>
                                </td>
                                <td>
                                    <span style="color:green">Approve</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{route('admin.userfeedback.edit', 1)}}" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="#" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="pagination">
                        <link rel="stylesheet"
                            href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
                        <p class="clearfix">
                        </p>
                        <ul class="paginator-div">
                        </ul>
                        <p></p>
                    </div>
                </div>
                <script type="text/javascript">
                    Gc.initTableList();
                </script>
                <style type="text/css">
                    div#stars-rating {
                        font-size: 16px;
                        color: #df7900;
                    }
                </style>
            </div>
        </div>
    </div>
@endsection
