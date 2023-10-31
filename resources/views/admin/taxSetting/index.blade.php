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

            <div class="page-content" style="margin-top: -10px;">
                <section class="add-new-record">
                    <div class="pull-right">
                        <a href="{{ route('tax.create') }}" class="btn btn-warning"><i
                                class="glyphicon glyphicon-plus-sign"></i> Add New</a>
                    </div>
                </section>
                <table class="table clickable table-striped table-hover">
                    <colgroup>
                        <col width="1%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Sr.</th>
                            <th>Finance Year</th>
                            <th>Allowance Rate</th>
                            <th>Allowance Rate Tax (%)</th>
                            <th>Basic Rate</th>
                            <th>Basic Rate Tax (%)</th>
                            <th>Higher Rate</th>
                            <th>Higher Rate Tax (%)</th>
                            <th>Additional Rate</th>
                            <th>Additional Rate Tax (%)</th>
                            <th>Ltd. Tax (%)</th>
                            <th class="text-center">Edit</th>
                            <th class="text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if ($financetaxrecord)
                            @foreach ($financetaxrecord as $key => $taxrecord)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $taxrecord->finance_year }}</td>
                                    <td>{{ $taxrecord->personal_allowance_rate }}</td>
                                    <td>{{ $taxrecord->personal_allowance_rate_tax }}</td>
                                    <td>{{ $taxrecord->basic_rate }}</td>
                                    <td>{{ $taxrecord->basic_rate_tax }}</td>
                                    <td>{{ $taxrecord->higher_rate }}</td>
                                    <td>{{ $taxrecord->higher_rate_tax }}</td>
                                    <td>{{ $taxrecord->additional_rate }}</td>
                                    <td>{{ $taxrecord->additional_rate_tax }}</td>
                                    <td>{{ $taxrecord->company_limited_tax }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('tax.edit', $taxrecord->id) }}" class="edit-line">
                                            <img src="https://admin.locumkit.com/public/backend/images/icones/edit.png"
                                                alt="Edit">
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('tax.delete', $taxrecord->id) }}" class="delete-line">
                                            <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png"
                                                alt="Delete">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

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
                <script type="text/javascript">
                    Gc.initTableList();
                </script>
                <style type="text/css">
                    table tr th,
                    table tr td {
                        text-align: center;
                    }

                    section.add-new-record {
                        float: left;
                        width: 100%;
                        margin: 10px 0 0px;
                        border-bottom: 2px solid #ccc;
                        padding-bottom: 20px;
                    }
                </style>
            </div>

        </div>
    </div>
@endsection
