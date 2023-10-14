@extends('admin.layout.app')
@section('content')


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
            </ul>
        </div>
        <div class="page-content">
            <div class="question">
                <div class="qus-tabs">
                    <ul>
                        <li class="active"><a
                                href="https://admin.locumkit.com/admin/config/user/feedback?q=fre">Locum</a></li>
                        <li class><a href="https://admin.locumkit.com/admin/config/user/feedback?q=emp">Employer</a>
                        </li>
                    </ul>
                </div>
                <div id="fre-tab">
                    <div class="cat-tabs">
                        <ul>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=11">1</a>
                            </li>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=9">Audiologists</a>
                            </li>
                            <li class="active"><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=1">Dentistry</a>
                            </li>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=10">Dispensing
                                    Optician / Contact lens Optician</a></li>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=8">Domiciliary
                                    Opticians</a></li>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=3">Optometry</a>
                            </li>
                            <li class><a
                                    href="https://admin.locumkit.com/admin/config/user/feedback?q=fre&c=4">Pharmacy</a>
                            </li>
                        </ul>
                    </div>
                    <table class="table clickable table-striped table-hover">
                        <colgroup>
                            <col width="60%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Status</th>
                                <th>Sort Order</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Time</td>
                                <td>
                                    <span style="color:red">Deactive</span>
                                </td>
                                <td>0</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/feedback/edit/13" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/feedback/delete/13" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Test feedback qus 3 for locum</td>
                                <td>
                                    <span style="color:green">Active</span>
                                </td>
                                <td>3</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/feedback/edit/5" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/feedback/delete/5" class="delete-line">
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
                        <ul class="paginator-div">
                        </ul>
                        </p>
                    </div>
                </div>
                <script type="text/javascript">

                    Gc.initTableList();
                </script>
            </div>
        </div>
    </div>
</div>


@endsection