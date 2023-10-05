@extends('admin.layout.app')
@section('content')

        <div class="main-container container">
            <div id="sidebar" class="sidebar sidebar-fixed col-lg-2 visible-lg">
                <ul class="nav nav-list">

                    <li class="open active">
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-user"></i>
                            <span class="menu-text">Users</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li class="active">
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

                    <li>
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-bookmark"></i>
                            <span class="menu-text">Payment</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="/admin/config/user/paymenthistory">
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
                        <li>
                            <i class="glyphicon glyphicon-home home-icon"></i>
                            <a href="/admin">Dashboard</a>
                        </li>
                        <li>
                            <a href="/admin/config">Config</a>
                        </li>
                        <li class="active">
                            User </li>
                    </ul>
                </div>
                <div class="page-content">
                    <div id="tabs">
                        <div class="qus-tabs">
                            <ul>
                                <li class="active"><a href="{{route('admin.users.index',['q'=>'fre'])}}">Locum</a>
                                </li>
                                <li class><a href="{{route('admin.users.index',['q'=>'emp'])}}">Employer</a></li>
                                <li class><a href="{{route('admin.users.index',['q'=>'adm'])}}">Admin</a></li>
                            </ul>
                        </div>
                        <div id="fre-tab">
                            <div class="cat-tabs">
                                <ul>
                                    <li class><a
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&c=9">Audiologists</a>
                                    </li>
                                    <li class><a
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&c=1">Dentistry</a>
                                    </li>
                                    <li class><a href="https://admin.locumkit.com/admin/config/user?q=fre&c=10">Dispensing
                                            Optician / Contact lens Optician</a>
                                    </li>
                                    <li class><a href="https://admin.locumkit.com/admin/config/user?q=fre&c=8">Domiciliary
                                            Opticians</a>
                                    </li>
                                    <li class="active"><a
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&c=3">Optometry</a>
                                    </li>
                                    <li class><a href="https://admin.locumkit.com/admin/config/user?q=fre&c=4">Pharmacy</a>
                                    </li>
                                </ul>
                            </div>
                            <table class="table clickable table-striped table-hover">
                                <colgroup>
                                    <col width="1%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="10%">
                                    <col width="1%">
                                    <col width="1%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th><a href="javascript:void(0);" onclick="changeUserNameOrder(2);">Login</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserFNameOrder(2);">Firstname</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserLNameOrder(2);">Lastname</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserEmailOrder(2);">Email</a>
                                        </th>
                                        <th>Is active</th>
                                        <th class="text-center">Edit</th>
                                        <th class="text-center">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($users as $user)
                                        <tr>

                                        <td>{{$user->id}}</td>
                                        <td>{{$user->login}}</td>
                                        <td>{{$user->firstname}}</td>
                                        <td>{{$user->lastname}}</td>
                                        <td>
                                          {{$user->email}}
                                        </td>
                                        <td>
                                            

                                            {{$user->active==1?"Yes":"No"}}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{route('admin.users.edit',$user->id)}}" class="edit-line">
                                                <img src="/backend/images/icones/edit.png"
                                                    alt="Edit" />
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{route('admin.users.destroy',$user->id)}}" class="delete-line">
                                                <img src="/backend/images/icones/delete.png"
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
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&amp;c=3&page=2">
                                            2 </a>
                                    </li>
                                    <li>
                                        <a class="button float"
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&amp;c=3&page=3">
                                            3 </a>
                                    </li>
                                    <li class="next">
                                        <a class="button float"
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&amp;c=3&page=2">
                                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                    <li class="next">
                                        <a class="button float"
                                            href="https://admin.locumkit.com/admin/config/user?q=fre&amp;c=3&page=3">
                                            <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                </ul>
                                </p>
                            </div>
                        </div>
                        <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
                        <script type="text/javascript">
                            Gc.initTableList();

                            function changeUserNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserFNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserFNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserLNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserLNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserEmailOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserEmailOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            if (window.location.search.indexOf('page') > -1 || window.location.search.indexOf('c') > -1 || window.location
                                .search.indexOf('q') > -1) {
                                //alert('track present');
                            } else {
                                var url = window.location.href;
                                window.location.href = url + "?page=1&c=3&q=fre";
                            }
                        </script>
                    </div>
                </div>
            </div>

        </div>
        @endsection
