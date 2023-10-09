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
                    <form class="relative form-horizontal" action="{{route('categories.update' , $categories->id)}}" method="post"
                    @csrf
                        enctype="application/x-www-form-urlencoded">
                        <div class="form-group">
                            <label class="required&#x20;control-label&#x20;col-lg-2" for="name">Profession
                                Name</label>
                            <div class="col-lg-10">
                                <input type="text" name="name" class="form-control" id="name"
                                    value="Audiologists">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="optional&#x20;control-label&#x20;col-lg-2" for="description">Description</label>
                            <div class="col-lg-10">
                                <div id="qus_field">
                                    <p><input type="text" name="description" class="form-control" id="description"
                                            value="Hearcare&#x20;specialists"></p>
                                </div>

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

@endsection
