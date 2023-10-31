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

            <div class="page-content" style="margin-left: -10px">
                <div class="qus-tabs financead"
                    style="text-align: center;border: 1px solid #ccc;display: -webkit-box;margin-bottom: 10px;">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <h5>Year: 2023-2024</h5>
                        </div>
                        <div class="col-md-4">
                            <h5>User No. 75</h5>
                        </div>
                        <div class="col-md-4">
                            <h5>testing</h5>
                        </div>
                    </div>
                </div>
                <div id="tabs">
                    <div class="qus-tabs">
                        <ul>
                            <li class="active"><a
                                    href="https://admin.locumkit.com/admin/config/user/finance/all-transactions/75/2023?t=in">Income
                                    Transactions</a></li>
                            <li class=""><a
                                    href="https://admin.locumkit.com/admin/config/user/finance/all-transactions/75/2023?t=ex">Expense
                                    Transactions</a></li>
                            <button type="button" class="btn btn-info pull-right"
                                onclick="fnExcelReport('Transactions 2023-2024 Umar Khan 28-10-23');">Export To xls
                            </button>
                        </ul>
                    </div>
                    <div id="fre-tab" style="height: 700px; overflow: auto;">
                        <div id="table_wrapper_wrapper" class="dataTables_wrapper no-footer">
                            <div id="table_wrapper_filter" class="dataTables_filter pull-right"><label><input type="search"
                                        class="form-control" placeholder="Search For Export"
                                        aria-controls="table_wrapper"></label></div>
                            <table class="table clickable table-striped table-hover table-responsive dataTable no-footer"
                                id="table_wrapper" width="100%" role="grid" style="width: 100%;">
                                <thead>
                                    <tr role="row">
                                        <th class="sorting_desc" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-sort="descending"
                                            aria-label="Tran&amp;nbsp;No: activate to sort column ascending"
                                            style="width: 62px;">Tran&nbsp;No</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Job&amp;nbsp;No: activate to sort column ascending"
                                            style="width: 52px;">Job&nbsp;No</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Date: activate to sort column ascending"
                                            style="width: 87px;">Date</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Net (): activate to sort column ascending"
                                            style="width: 53px;">Net ()</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Gross (): activate to sort column ascending"
                                            style="width: 59px;">Gross ()</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Store: activate to sort column ascending"
                                            style="width: 112px;">Store</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Location: activate to sort column ascending"
                                            style="width: 91px;">Location</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Category: activate to sort column ascending"
                                            style="width: 69px;">Category</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Supplier: activate to sort column ascending"
                                            style="width: 108px;">Supplier</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1" aria-label="Bank: activate to sort column ascending"
                                            style="width: 40px;">Bank</th>
                                        <th class="sorting" tabindex="0" aria-controls="table_wrapper" rowspan="1"
                                            colspan="1"
                                            aria-label="Bank&amp;nbsp;Date: activate to sort column ascending"
                                            style="width: 87px;">Bank&nbsp;Date</th>
                                    </tr>
                                </thead>
                                <tbody>









































































                                    <tr role="row" class="odd">
                                        <td data-order="86" class="sorting_1"># 86</td>
                                        <td>158</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="85" class="sorting_1"># 85</td>
                                        <td>150</td>
                                        <td>07/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>11/09/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="84" class="sorting_1"># 84</td>
                                        <td>146</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>07/09/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="83" class="sorting_1"># 83</td>
                                        <td>138</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>30/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="82" class="sorting_1"># 82</td>
                                        <td>135</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>27/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="81" class="sorting_1"># 81</td>
                                        <td>134</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>26/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="80" class="sorting_1"># 80</td>
                                        <td>129</td>
                                        <td>07/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>21/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="79" class="sorting_1"># 79</td>
                                        <td>128</td>
                                        <td>07/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>20/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="78" class="sorting_1"># 78</td>
                                        <td>123</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>15/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="77" class="sorting_1"># 77</td>
                                        <td>120</td>
                                        <td>07/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>12/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="76" class="sorting_1"># 76</td>
                                        <td>111</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>03/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="75" class="sorting_1"># 75</td>
                                        <td>108</td>
                                        <td>07/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="74" class="sorting_1"># 74</td>
                                        <td>107</td>
                                        <td>07/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="73" class="sorting_1"># 73</td>
                                        <td>105</td>
                                        <td>07/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="72" class="sorting_1"># 72</td>
                                        <td>101</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>19/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="71" class="sorting_1"># 71</td>
                                        <td>96</td>
                                        <td>07/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>19/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="70" class="sorting_1"># 70</td>
                                        <td>93</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>16/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="69" class="sorting_1"># 69</td>
                                        <td>90</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>13/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="68" class="sorting_1"># 68</td>
                                        <td>86</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>09/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="67" class="sorting_1"># 67</td>
                                        <td>85</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>08/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="66" class="sorting_1"># 66</td>
                                        <td>69</td>
                                        <td>07/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>22/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="65" class="sorting_1"># 65</td>
                                        <td>67</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>20/06/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="64" class="sorting_1"># 64</td>
                                        <td>55</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>08/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="63" class="sorting_1"># 63</td>
                                        <td>40</td>
                                        <td>07/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>24/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="62" class="sorting_1"># 62</td>
                                        <td>30</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>14/05/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="61" class="sorting_1"># 61</td>
                                        <td>29</td>
                                        <td>07/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>13/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="60" class="sorting_1"># 60</td>
                                        <td>14</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>VE</td>
                                        <td>Twickenhan</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>28/04/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="59" class="sorting_1"># 59</td>
                                        <td>6</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>VE</td>
                                        <td>Hounslow</td>
                                        <td>
                                            Income </td>
                                        <td>Vision Express</td>
                                        <td>Y</td>
                                        <td>20/04/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="58" class="sorting_1"># 58</td>
                                        <td>102</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>30/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="57" class="sorting_1"># 57</td>
                                        <td>95</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>30/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="56" class="sorting_1"># 56</td>
                                        <td>94</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>30/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="55" class="sorting_1"># 55</td>
                                        <td>89</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="54" class="sorting_1"># 54</td>
                                        <td>68</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>31/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="53" class="sorting_1"># 53</td>
                                        <td>65</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>31/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="52" class="sorting_1"># 52</td>
                                        <td>63</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="51" class="sorting_1"># 51</td>
                                        <td>59</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="50" class="sorting_1"># 50</td>
                                        <td>45</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="49" class="sorting_1"># 49</td>
                                        <td>42</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="48" class="sorting_1"># 48</td>
                                        <td>33</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="47" class="sorting_1"># 47</td>
                                        <td>23</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="46" class="sorting_1"># 46</td>
                                        <td>20</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>SRS</td>
                                        <td>Feltham</td>
                                        <td>
                                            Income </td>
                                        <td>Specsavers</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="45" class="sorting_1"># 45</td>
                                        <td>154</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="44" class="sorting_1"># 44</td>
                                        <td>153</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="43" class="sorting_1"># 43</td>
                                        <td>136</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="42" class="sorting_1"># 42</td>
                                        <td>131</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>16/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="41" class="sorting_1"># 41</td>
                                        <td>127</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>12/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="40" class="sorting_1"># 40</td>
                                        <td>126</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>11/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="39" class="sorting_1"># 39</td>
                                        <td>114</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="38" class="sorting_1"># 38</td>
                                        <td>112</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>28/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="37" class="sorting_1"># 37</td>
                                        <td>110</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>26/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="36" class="sorting_1"># 36</td>
                                        <td>103</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>19/07/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="35" class="sorting_1"># 35</td>
                                        <td>99</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>15/07/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="34" class="sorting_1"># 34</td>
                                        <td>82</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="33" class="sorting_1"># 33</td>
                                        <td>54</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="32" class="sorting_1"># 32</td>
                                        <td>44</td>
                                        <td>06/09/2023</td>
                                        <td>220.00</td>

                                        <td>275.00</td>
                                        <td>Eyes express</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>21/05/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="31" class="sorting_1"># 31</td>
                                        <td>4</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyes express</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>11/04/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="30" class="sorting_1"># 30</td>
                                        <td>148</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="29" class="sorting_1"># 29</td>
                                        <td>141</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/08/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="28" class="sorting_1"># 28</td>
                                        <td>140</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/08/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="27" class="sorting_1"># 27</td>
                                        <td>109</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="26" class="sorting_1"># 26</td>
                                        <td>77</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="25" class="sorting_1"># 25</td>
                                        <td>75</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="24" class="sorting_1"># 24</td>
                                        <td>74</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="23" class="sorting_1"># 23</td>
                                        <td>73</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="22" class="sorting_1"># 22</td>
                                        <td>71</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/06/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="21" class="sorting_1"># 21</td>
                                        <td>56</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="20" class="sorting_1"># 20</td>
                                        <td>48</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="19" class="sorting_1"># 19</td>
                                        <td>34</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>31/05/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="18" class="sorting_1"># 18</td>
                                        <td>27</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/04/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="17" class="sorting_1"># 17</td>
                                        <td>26</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/04/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="16" class="sorting_1"># 16</td>
                                        <td>24</td>
                                        <td>06/09/2023</td>
                                        <td>200.00</td>

                                        <td>250.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Staines</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/04/2023</td>
                                    </tr>
                                    <tr role="row" class="even">
                                        <td data-order="15" class="sorting_1"># 15</td>
                                        <td>22</td>
                                        <td>06/09/2023</td>
                                        <td>260.00</td>

                                        <td>325.00</td>
                                        <td>Eyecare centre</td>
                                        <td>Egham</td>
                                        <td>
                                            Income </td>
                                        <td>Alan Smith</td>
                                        <td>Y</td>
                                        <td>30/04/2023</td>
                                    </tr>
                                    <tr role="row" class="odd">
                                        <td data-order="14" class="sorting_1"># 14</td>
                                        <td>20</td>
                                        <td>06/09/2023</td>
                                        <td>240.00</td>

                                        <td>300.00</td>
                                        <td>Test 1</td>
                                        <td>London 1</td>
                                        <td>
                                            Income </td>
                                        <td>Test 1</td>
                                        <td>N</td>
                                        <td>N/A</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <script>
                    function fnExcelReport(filename = 'Profitandloss') {
                        var tab_text = "<table border='2px'>";
                        tab_text +=
                            "<tr><td bgcolor='#87AFC6' colspan='12'align='center'><h3>Year: 2023-2024 , User No. 75 , testing<h3></td></tr><tr>";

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
