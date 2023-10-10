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
                        <li>
                            <i class="glyphicon glyphicon-home home-icon"></i>
                            <a href="/admin">Dashboard</a>
                        </li>
                        <li>
                            <a href="/admin/config">Config</a>
                        </li>
                        <li>
                            <a href="/admin/config/user">User</a>
                        </li>
                        <li>
                            <a href="/admin/config/user/role">Role</a>
                        </li>
                        <li class="active">
                            Create </li>
                    </ul>
                </div>
                <div class="page-content">
                    <form class="relative form-horizontal" action="{{route('admin.roles.update',$role)}}" method="post"
                        enctype="application/x-www-form-urlencoded">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label class="required&#x20;control-label&#x20;col-lg-2" for="name">Name</label>
                            <div class="col-lg-10">
                                <input type="text" name="name" class="form-control" id="name" value="{{$role->name}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="optional&#x20;control-label&#x20;col-lg-2" for="description">Description</label>
                            <div class="col-lg-10">
                                <input type="text" name="description" class="form-control" id="description" value="{{$role->description}}">
                            </div>
                        </div>
                        <div id="role-list">
                            <div class="settings">
                                <h2>Permission</h2>
                            </div>
                        
                            @foreach ($permissions as $resource => $resourcePermissions)
                                <div class="settings" style="width: 100%">
                                    <div class="{{ $resource }}">
                                        <h3>{{ $resource }}</h3>
                                    </div>
                                    <div class="row">   
                                        @foreach ($resourcePermissions as $permission)
                                    
                                            <div class="col-md-3">
                                                <label class="optional" for="permissions-{{ $permission[0] }}">
                                                    {{ $permission[0] }}
                                                </label>
                                                <div class="input-checkbox">
                                                    
                                                    <input type="checkbox" class="input-checkbox" value="{{$permission[1]}}"
                                                        id="permissions-{{ $permission[0] }}" name="permissions[]"
                                                      
                                                        @if(in_array($permission[1], $rolePermissions))
                                                        checked
                                                        
                                                    @endif
                                                    
                                                        >
                                                    <label for="permissions-{{ $permission[0] }}"></label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <br />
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
                    <style type="text/css">
                        .content,
                        .development,
                        .modules,
                        .stats {
                            display: none;
                        }
                    </style>
                </div>
            </div>
        </div>
     
@endsection
