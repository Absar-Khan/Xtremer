@extends('admin.layout.app')
@section('content')
  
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

                    <li class="open active">
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-gbp"></i>
                            <span class="menu-text">Package</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li class="active">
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
                    </ul>
                </div>
                <div class="page-content">
                    <table class="table clickable table-striped table-hover">
                        <colgroup>
                            <col width="30%">
                            <col width="40%">
                            <col width="20%">
                            <col width="5%">
                            <col width="5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Package Description</th>
                                <th>Package Price</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Gold</td>
                                <td>Gold Package</td>
                                <td>550</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/edit/1" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/delete/1" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Silver</td>
                                <td>Silver Package</td>
                                <td>450</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/edit/2" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/delete/2" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Bronze</td>
                                <td>Bronze Package</td>
                                <td>96</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/edit/3" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/delete/3" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Free Subscription</td>
                                <td>3 months trial membership</td>
                                <td>0</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/edit/4" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="/admin/config/user/package/delete/4" class="delete-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                            alt="Delete">
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        
                   
@endsection
