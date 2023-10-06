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
