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
                            <a href="/admin/dashboard">Dashboard</a>
                        </li>
                        <li>
                            <a href="/admin/config">Config</a>
                        </li>
                        <li>
                            <a href="/admin/config/user">User</a>
                        </li>
                        <li class="active">
                            Role </li>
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
                                @cando('role/edit')
                                <th class="text-center">Edit</th>
                                @endcando
                                @cando('role/delete')
                                <th class="text-center">Delete</th>
                                @endcando
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                <td>{{$role->name}}</td>
                                <td>{{$role->description}}</td>
                                @cando('role/edit')
                                <td class="text-center">
                                    <a href="{{route('admin.roles.edit',$role->id)}}" class="edit-line">
                                        <img src="/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                @endcando
                                @cando('role/delete')
                                <td class="text-center">
                                    <form action="{{route('admin.roles.destroy',$role->id)}}" method="POST">
                                        @csrf
                                        @method('delete') 
                                        <button type="submit" class="delete-line ">
                                            <img src="/backend/images/icones/delete.png"
                                                alt="Delete">
                                        </button>
                                        
                                    </form>
                                </td>
                                @endcando
                            </tr>
                            @endforeach


                        </tbody>
                    </table>
                    <script type="text/javascript">
                        Gc.initTableList();
                    </script>
                </div>
            </div>
        </div>
@endsection
