@extends('admin.layout.app')
@section('content')
    @inject('controller', 'App\Http\Controllers\admin\FinanceController')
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
                <div class="qus-tabs financead"
                    style="text-align: center;border: 1px solid #ccc;display: -webkit-box;margin-bottom: 10px;">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <!-- <h5>Year: 2023</h5> -->
                            <h5>Year: {{ $data['year'] }} </h5>
                        </div>
                        <div class="col-md-4">
                            <!-- <h5>User No. 75</h5> -->
                            <h5> User No. {{ $data['user_id'] }} </h5>
                        </div>
                        <div class="col-md-4">
                            <!-- <h5>testing</h5> -->
                            <h5> {{ $data['login'] }} </h5>
                        </div>
                    </div>
                </div>
                <div class="qus-tabs financead" style="display: flow-root;margin-bottom: 20px;">
                    <div>
                        <button type="button" class="btn btn-info pull-right"
                            onclick="fnExcelReport('Supplier list Umar Khan 28-10-23');">Export To xls </button>
                    </div>
                </div>
                <div id="tabs">
                    <div id="fre-tab">
                        <div id="table_wrapper_wrapper" class="dataTables_wrapper no-footer">
                            <div id="table_wrapper_filter" class="dataTables_filter pull-right"><label><input type="search"
                                        class="form-control" placeholder="Search For Export"
                                        aria-controls="table_wrapper"></label></div>
                            <table class="table clickable table-striped table-hover table-responsive dataTable no-footer"
                                id="table_wrapper" width="100%" role="grid" style="width: 100%;">
                                <thead>
                                    <tr role="row">
                                        <th class="col-md-1 sorting_desc" tabindex="0" aria-controls="table_wrapper"
                                            rowspan="1" colspan="1" style="width: 131px;" aria-sort="descending"
                                            aria-label="Contact name: activate to sort column ascending">Contact name</th>
                                        <th class="col-md-1 sorting" tabindex="0" aria-controls="table_wrapper"
                                            rowspan="1" colspan="1" style="width: 131px;"
                                            aria-label="Store name: activate to sort column ascending">Store name</th>
                                        <th class="col-md-3 sorting" tabindex="0" aria-controls="table_wrapper"
                                            rowspan="1" colspan="1" style="width: 424px;"
                                            aria-label="Address: activate to sort column ascending">Address</th>
                                        <th class="col-md-1 sorting" tabindex="0" aria-controls="table_wrapper"
                                            rowspan="1" colspan="1" style="width: 131px;"
                                            aria-label="Contact No: activate to sort column ascending">Contact No</th>
                                        <th class="col-md-1 sorting" tabindex="0" aria-controls="table_wrapper"
                                            rowspan="1" colspan="1" style="width: 131px;"
                                            aria-label="Email address: activate to sort column ascending">Email address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($suppliers as $key => $supplier)
                                        @if($supplier != null)
                                            <tr>
                                                <td> {{ $supplier->name }} </td>
                                                <td> {{ $supplier->store_name }} </td>
                                                <td> {{ $supplier->address }} </td>
                                                <td> {{ $supplier->contact_no }} </td>
                                                <td> {{ $supplier->email }} </td>
                                            </tr>
                                        @else
                                            <tr class="odd">
                                                <td valign="top" colspan="5" class="dataTables_empty">No data available in
                                                    table</td>
                                            </tr>                                            
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <script>
                    function fnExcelReport(filename = 'Supplier list') {
                        var tab_text = "<table border='2px'>";

                        tab_text +=
                            "<tr><td bgcolor='#87AFC6' colspan='5' align='center'><h3> User No. 75 , testing<h3/></td></tr><tr>";


                        var textRange;
                        var j = 0;
                        tab = document.getElementById('table_wrapper'); // id of table

                        for (j = 0; j < tab.rows.length; j++) {
                            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
                        }

                        tab_text = tab_text + "</table>";
                        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
                        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
                        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

                        var ua = window.navigator.userAgent;
                        var msie = ua.indexOf("MSIE ");

                        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) // If Internet Explorer
                        {
                            txtArea1.document.open("txt/html", "replace");
                            txtArea1.document.write(tab_text);
                            txtArea1.document.close();
                            txtArea1.focus();
                            link = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
                        } else {
                            //other browser not tested on IE 11
                            var isChrome = !!window.chrome && !!window.chrome.webstore;
                            if (isChrome == true) {
                                var link = document.createElement('a');
                                link.download = filename + ".xls";
                                link.href = 'data:application/vnd.ms-excel,' + encodeURIComponent(tab_text);
                                link.click();
                            } else {
                                link = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
                            }
                            return (link);
                        }
                    }
                </script>
                <script type="text/javascript"
                    src="https://admin.locumkit.com/public/frontend/locumkit-template/js/jquery.dataTables.min.js" charset="UTF-8">
                </script>
                <script>
                    $(document).ready(function() {
                        $('#table_wrapper').DataTable({
                            language: {
                                search: ""
                            },
                            searching: true,
                            paging: false,
                            "bInfo": false,
                            "order": [
                                [0, "desc"]
                            ]
                        });
                        $('#table_wrapper_filter input').addClass('form-control');
                        $('#table_wrapper_filter input').attr("placeholder", "Search For Export");
                        $('#table_wrapper_filter').addClass('pull-right');
                    });
                </script>
            </div>

        </div>
    </div>
@endsection
