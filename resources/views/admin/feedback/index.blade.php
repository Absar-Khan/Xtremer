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

                    <li class="open active">
                        <a class="menu-toggle" href="#">
                            <i class="glyphicon glyphicon-book"></i>
                            <span class="menu-text">Category</span>
                            <span class="caret"></span>
                        </a>
                        <ul class="submenu">
                            <li class="active">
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
                            <col width="60%">
                            <col width="5%">
                            <col width="5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th class="text-center">Edit</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Audiologists</td>
                                <td>Hearcare specialists</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/9" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                            <tr>
                                <td>Dentistry</td>
                                <td>Specialist in medical Dentist</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/1" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                            <tr>
                                <td>Dispensing Optician / Contact lens Optician</td>
                                <td>Dispensing Optician / Contact lens Optician</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/10" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                            <tr>
                                <td>Domiciliary Opticians</td>
                                <td>Outrace Opticians</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/8" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                            <tr>
                                <td>Optometry</td>
                                <td>Specialist in Opticians</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/3" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                            <tr>
                                <td>Pharmacy</td>
                                <td>Special in Pharmacist</td>
                                <td class="text-center">
                                    <a href="/admin/config/user/professional/edit/4" class="edit-line">
                                        <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                @endsection
