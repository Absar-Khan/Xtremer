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
               

                <form class="relative form-horizontal" action="{{ route('admin.package.update', $package) }}" method="post"
                enctype="application/x-www-form-urlencoded">
                
                @csrf 
                @method('PUT')
                <div class="form-group" style="display:none">
                    <label class="required control-label col-lg-2" for="name">Privilege Key</label>
                    <div class="col-lg-10">
                        <input type="text" name="resource_key" class="form-control" id="name"
                            value="job_invitation">
                    </div>
                </div>
                <div class="form-group">
                    <label class="optional control-label col-lg-2" for="resource_value">Privilege</label>
                    <div class="col-lg-10">
                        <input type="text" name="resource_value" class="form-control" id="resource_value"
                            value="Get Job Invitation">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="name">Privilege value</label>
                    <div class="col-lg-10">
                        <input type="number" name="resource_allow_count" value="0" class="form-control">
                    </div>
                </div>
                <input id="input-save" type="submit" class="btn btn-warning" value="Save" name="submit">
                <input id="input-save" type="submit" class="btn btn-warning" value="Save &amp; add new"
                    name="addNew">
            </form>
                <script type="text/javascript">
                    $(function() {
                        Gc.saveCommand();
                        Gc.checkDataChanged();
                        Gc.initRoles();
                    });
                </script>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        Gc.keepAlive('/admin/keep-alive');
    </script>
    <a class="btn-scroll-up btn btn-small btn-inverse" id="btn-scroll-up" href="#">
        <i class="glyphicon glyphicon-open"></i>
    </a>
    </body>

    </html>

    </html>
    </div>
@endsection
