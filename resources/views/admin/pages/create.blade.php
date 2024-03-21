@extends('admin.layout.app')
@section('content')
<div class="main-container container">

    <div class="main-container container">
        @include('admin.pages.sidebar')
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
                        <a href="/admin/content">Content</a>
                    </li>
                    <li>
                        <a href="/admin/content/document">Document</a>
                    </li>
                    <li class="active">
                        Create 
                    </li>
                </ul>
            </div>
            <div class="page-content">

                <form action="{{route('admin.page.store')}}" class="relative form-horizontal" method="post">
                    @csrf
                    <div class="form-group">
                        <div class="col-lg-2">
                            <label class="required&#x20;control-label" for="name">Name</label>
                        </div>
                        <div class="col-lg-10">
                            <input type="text" name="document-name" id="name" class="form-control" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-lg-2">
                            <label class="required&#x20;control-label" for="url_key">Url key</label>
                        </div>
                        

                        <div class="col-lg-10">
                            <input type="text" name="document-url_key" id="url_key" class="form-control" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-lg-2">
                            <label class="required&#x20;control-label" for="document_type">Document Type</label>
                        </div>

                        <div class="col-lg-10">
                            <select name="document_type" id="document_type" class="form-control">
                                <option value="">Select document type</option>
                                @foreach($document_type as $key => $value)
                                    <option value="{{$value->id}}">{{$value -> name}}</option>
                                @endforeach
                                <!-- <option value="28">Accept Job</option>
                                <option value="88">Accountancy</option>
                                <option value="57">Add Expense</option>
                                <option value="56">Add Income</option>
                                <option value="58">Add Supplier</option>
                                <option value="14">Ajax</option>
                                <option value="63">All Transaction</option>
                                <option value="68">Weekly Transaction</option> -->
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-lg-2">
                            <label class="required&#x20;control-label" for="parent_id">Parent Page</label>
                        </div>

                        <div class="col-lg-10">
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="">Select Parent Page</option>
                                @foreach($document  as $keys => $values)
                                    <option value="{{$values->id}}">{{$values->name ?? ''}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <input type="submit" class="btn btn-warning" value="Save">
                </form>
                <script type="text/javascript">
                    jQuery('#tabs').tabs();
                </script>

            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        Gc.setOption('routes', $.parseJSON('\x7B\x22edit\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fedit\x5C\x2FitemId\x22,\x22new\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fcreate\x22,\x22delete\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fdelete\x5C\x2FitemId\x22,\x22copy\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fcopy\x5C\x2FitemId\x22,\x22cut\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fcut\x5C\x2FitemId\x22,\x22paste\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fpaste\x5C\x2FitemId\x22,\x22publish\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Fpublish\x5C\x2FitemId\x22,\x22unpublish\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Funpublish\x5C\x2FitemId\x22,\x22refresh\x22\x3A\x22\x5C\x2Fadmin\x5C\x2Fcontent\x5C\x2Fdocument\x5C\x2Frefresh\x2Dtreeview\x5C\x2FitemId\x22\x7D'));
        Gc.initDocumentMenu(0, '\x2Fadmin\x2Fcontent\x2Fdocument\x2Fsort');
    });
</script>

<script type="text/javascript">
    Gc.keepAlive('/admin/keep-alive');
</script>

<a class="btn-scroll-up btn btn-small btn-inverse" id="btn-scroll-up" href="#">
    <i class="glyphicon glyphicon-open"></i>
</a>
</div>

@endsection