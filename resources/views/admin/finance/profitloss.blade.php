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
                <style>
                    td {
                        padding: 10px;
                        font-size: 14px;
                    }
                </style>
                <div class="page-content" style="margin-left: -10px; margin-top: -10px;">
                    <div class="col-md-1 col-sm-1"></div>
                    <div class="col-md-10 col-sm-10 finproloss">
                        <form id="profitlossform" method="post">
                            <table width="50%" border="1" cellspacing="0" cellpadding="0" id="table_wrapper"
                                align="center">
                                <tbody>
                                    <tr>
                                        <td colspan="2" align="center" class="col-md-12">
                                            <h3 class="mar0">PROFIT AND LOSS</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="pad0">
                                            <table width="100%" cellspacing="0" cellpadding="0" border="0"
                                                align="center">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-4" align="center">Year: 2023-2024</td>
                                                        <td class="col-md-4" align="center">User No. 75</td>
                                                        <td class="col-md-4" align="center">testing</td>

                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Revenue</td>
                                        <td class="col-md-6">20425.00</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Cost of Sales</td>
                                        <td class="col-md-6">717.05</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Gross Profit</td>
                                        <td class="col-md-6">19,707.95</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">GP %</td>
                                        <td class="col-md-6">0.96%</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Administrative expenses</td>
                                        <td class="col-md-6">717.05</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Profit from operations</td>
                                        <td class="col-md-6">18,990.90</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">OP %</td>
                                        <td class="col-md-6">0.93%</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Interest income</td>
                                        <td class="col-md-6" id="inin">
                                            <div class="input-group">
                                                <span class="input-group-addon"></span>
                                                <input id="interestincome" name="interestincome" type="number"
                                                    value="0.00" placeholder="Interest Income" class="form-control"
                                                    required="">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Profit before taxs</td>
                                        <td class="col-md-6" id="pbt">18990.90</td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Income tax</td>
                                        <td class="col-md-6">2073.46 </td>
                                    </tr>
                                    <tr>
                                        <td class="col-md-6">Profit after tax</td>
                                        <td class="col-md-6" id="pat">21064.36</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" bgcolor="#E7E7E7"><b><u>Tax to date calculation (Sole Trader)
                                                </u></b></td>
                                    </tr>
                                    <tr>
                                        <td>£20425.00</td>
                                        <td>Tax Rate</td>
                                    </tr>
                                    <tr>
                                        <td>£12570.00</td>
                                        <td> £0.00 ( 0% )</td>
                                    </tr>
                                    <tr>
                                        <td>£7,855.00</td>
                                        <td>£1,571.00 (20%)</td>
                                    </tr>
                                    <tr>
                                        <td><b>Total Normal Tax</b></td>
                                        <td>£1,571.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" bgcolor="#e6f9ff"><b>NI Tax</b></td>
                                    </tr>
                                    <tr>
                                        <td>Class 4 NI Amount</td>
                                        <td>Tax Rate</td>
                                    </tr>
                                    <tr>
                                        <td>£12570.00</td>
                                        <td>£0 (0%)</td>
                                    </tr>
                                    <tr>
                                        <td>£7,855.00</td>
                                        <td> £706.95 ( 9.00% )</td>
                                    </tr>
                                    <tr>
                                        <td><b>Class 4 NI Total Tax</b></td>
                                        <td> £706.95</td>
                                    </tr>
                                    <tr>
                                        <td><b>Class 2 NI Total Tax</b></td>
                                        <td> £3.45</td>
                                    </tr>
                                    <tr>
                                        <td><b>Total Income Tax</b></td>
                                        <td>£2,281.40</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="form-group">
                                <input type="hidden" value="20425.00" name="revenue">
                                <input type="hidden" value="2073.46" name="totaltax">
                                <input type="hidden" value="2023-2024" name="year">
                                <input type="hidden" value="75" name="fre_id">
                                <input type="hidden" value="717.05" name="cos">
                                <input type="hidden" value="717.05" name="othercost">
                                <input type="hidden"
                                    value="<tr><td>£20425.00</td><td>Tax Rate</td></tr><tr><td>£12570.00</td><td> £0.00    ( 0% )</td></tr><tr><td>£7,855.00</td><td>£1,571.00 (20%)</td></tr><tr><td><b>Total Normal Tax</b></td><td>£1,571.00</td></tr><tr><td colspan=2 bgcolor=#e6f9ff><b>NI Tax</b></td></tr><tr><td>Class 4 NI Amount</td><td>Tax Rate</td></tr><tr><td>£12570.00</td><td>£0 (0%)</td></tr><tr><td>£7,855.00</td><td> £706.95    ( 9.00% )</td></tr><tr><td><b>Class 4 NI Total Tax</b></td><td> £706.95</td></tr><tr><td><b>Class 2 NI Total Tax</b></td><td> £3.45</td></tr><tr><td><b>Total Income Tax</b></td><td>£2,281.40</td></tr>"
                                    name="taxcalculationhelp">
                                <div class="col-md-12 mart15 marb15 text-right pad0">
                                    <button type="submit" onclick=" return confirm('Are You Sure ?')"
                                        class="btn btn-info ">Update &amp; Continue</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-1 col-sm-1"></div>
                </div>
                <script>
                    $(document).ready(function() {

                        var curr = '';
                        gaeval1();
                        $("#interestincome").keyup(function() {
                            gaeval1();
                        });

                        function gaeval1() {
                            var totaltax = '2073.46';
                            var pfo = '18990.9';
                            var inin = $("#interestincome").val();
                            if (inin == '') {
                                $("#pbt,#pat").html('N/A');
                            } else {
                                var income = parseFloat(pfo) + parseFloat(inin);
                                var pat = parseFloat(income) + parseFloat(totaltax);
                                $("#pbt").html(curr + parseFloat(income).toFixed(2));
                                $("#pat").html(curr + parseFloat(pat).toFixed(2));
                            }
                        }

                        function aftersave() {
                            var inin = $("#interestincome").val();
                            $("#inin").html(curr + inin);
                            $("#interestincome").remove();
                        }
                    });


                    function fnExcelReport(filename = 'Profitandloss') {
                        var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
                        var textRange;
                        var j = 0;
                        tab = document.getElementById('table_wrapper'); // id of table

                        for (j = 0; j < tab.rows.length; j++) {
                            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
                            //tab_text=tab_text+"</tr>";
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
                                // sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
                            }
                            return (link);
                            // return (sa);

                        }


                    }
                </script>
                <style>
                    .mar0 {
                        margin: 0;
                    }

                    .pad0 {
                        padding: 0;
                    }

                    .mart15 {
                        margin-top: 15px;
                    }

                    .marb15 {
                        margin-bottom: 15px;
                    }

                    .finproloss table {
                        width: 100% !important;
                    }

                    /*.finproloss table:first-child {
                        border: 1px solid;
                        border-bottom:0;
                    }
                    .finproloss table:first-child tr:first-child{
                      border-bottom: 1px solid;
                    }
                    */
                </style>
            </div>

        </div>
    </div>
@endsection
