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
                    <link rel="stylesheet" type="text/css"
                        href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css">
                    <script type="text/javascript" src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#jobTable').DataTable({
                                "lengthMenu": [
                                    [50, 100, 150, -1],
                                    [50, 100, 150, "All"]
                                ],
                                "order": [
                                    [0, "desc"]
                                ],
                                "columnDefs": [{
                                    "targets": [6, 7, 8, 9],
                                    "orderable": false,
                                }],
                            });
                        });
                    </script>

                    <br />
                    <table id="jobTable" class="table clickable table-striped table-hover">
                        <colgroup>
                            <col width="5%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="11%">
                            <col width="13%">
                            <col width="10%">
                            <col width="13%">
                            <col width="8%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Rate</th>
                                <th>Employer Id</th>
                                <th>Employer Name</th>
                                <th>Locum Id</th>
                                <th>Locum Name</th>
                                <th>Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-order="28">#28</td>
                                <td>Test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-28">2023-08-28</td>
                                <td data-order="500">500.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: green;   font-weight: 700;">Accepted</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="27">#27</td>
                                <td>Test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-29">2023-08-29</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="26">#26</td>
                                <td>Test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="25">#25</td>
                                <td>Test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="24">#24</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="23">#23</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="22">#22</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="21">#21</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="20">#20</td>
                                <td>test 3</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="19">#19</td>
                                <td>test 3</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="18">#18</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="17">#17</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-21">2023-08-21</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="16">#16</td>
                                <td>Hy Job</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-04">2023-08-04</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="15">#15</td>
                                <td>test98</td>
                                <td>Optometry</td>
                                <td data-order="2023-08-02">2023-08-02</td>
                                <td data-order="300">300.00</td>
                                <td style="text-align:center;">62</td>
                                <td>Ibrar Ali</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="14">#14</td>
                                <td>Hy new job</td>
                                <td>Optometry</td>
                                <td data-order="2023-07-24">2023-07-24</td>
                                <td data-order="500">500.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: #00A9E0;   font-weight: 700;">Completed</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="13">#13</td>
                                <td>Test new</td>
                                <td>Optometry</td>
                                <td data-order="2023-07-27">2023-07-27</td>
                                <td data-order="500">500.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: green;   font-weight: 700;">Accepted</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="11">#11</td>
                                <td>Test job 123</td>
                                <td>Optometry</td>
                                <td data-order="2023-07-25">2023-07-25</td>
                                <td data-order="500">500.00</td>
                                <td style="text-align:center;">31</td>
                                <td>James Brown</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: green;   font-weight: 700;">Open</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="10">#10</td>
                                <td>test</td>
                                <td>Optometry</td>
                                <td data-order="2023-06-16">2023-06-16</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">31</td>
                                <td>James Brown</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="6">#6</td>
                                <td>Laravel Developer</td>
                                <td>Optometry</td>
                                <td data-order="2023-04-30">2023-04-30</td>
                                <td data-order="450">450.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="19">19</td>
                                <td>Test Freelancer</td>
                                <td>
                                    <sapn style="color: green;   font-weight: 700;">Accepted</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="5">#5</td>
                                <td>Dispensing Optician Cover</td>
                                <td>Dispensing Optician / Contact lens Optician</td>
                                <td data-order="2023-05-29">2023-05-29</td>
                                <td data-order="200">200.00</td>
                                <td style="text-align:center;">10</td>
                                <td>James Taylor-Short</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="4">#4</td>
                                <td>Test new</td>
                                <td>Optometry</td>
                                <td data-order="2023-04-19">2023-04-19</td>
                                <td data-order="350.5">350.50</td>
                                <td style="text-align:center;">8</td>
                                <td>Samuel Santiago Chavez</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: #ff8200;   font-weight: 700;">Cancel</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="3">#3</td>
                                <td>Test</td>
                                <td>Optometry</td>
                                <td data-order="2023-04-14">2023-04-14</td>
                                <td data-order="350">350.00</td>
                                <td style="text-align:center;">8</td>
                                <td>Samuel Santiago Chavez</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: #00A9E0;   font-weight: 700;">Completed</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="2">#2</td>
                                <td>My Title</td>
                                <td>Optometry</td>
                                <td data-order="2023-04-15">2023-04-15</td>
                                <td data-order="450">450.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="N/A">N/A</td>
                                <td>N/A</td>
                                <td>
                                    <sapn style="color: red;   font-weight: 700;">Close</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-order="1">#1</td>
                                <td>Laravel Developer</td>
                                <td>Optometry</td>
                                <td data-order="2023-04-01">2023-04-01</td>
                                <td data-order="400">400.00</td>
                                <td style="text-align:center;">2</td>
                                <td>Francesco Powlowski</td>
                                <td data-order="1">1</td>
                                <td>Everett King</td>
                                <td>
                                    <sapn style="color: green;   font-weight: 700;">Accepted</span>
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
                    <script type="text/javascript">
                        Gc.initTableList();
                    </script>
                    <style type="text/css">
                        div#jobTable_wrapper {
                            background: #f0f0f0;
                        }

                        div#jobTable_filter,
                        div#jobTable_length {
                            padding: 20px 15px;
                        }

                        table#jobTable {
                            background: #fff;
                            border-top: 1px solid;
                        }

                        div#jobTable_info {
                            padding: 15px;
                        }

                        div#jobTable_paginate {
                            padding: 10px 15px;
                        }
                    </style>
                </div>
            </div>
        </div>
      
@endsection
