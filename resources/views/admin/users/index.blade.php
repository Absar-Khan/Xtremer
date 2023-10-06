@extends('admin.layout.app')
@section('content')
@inject('controller', 'App\Http\Controllers\admin\UserController')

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
                        <li class="active">
                            User </li>
                    </ul>
                </div>
                <div class="page-content">
                    <div id="tabs">
                        <div class="qus-tabs">
                            <ul>

                                <li class="{{ $controller->role=='Locum' ? 'active' : '' }}">
                                    <a href="{{ route('admin.users.index', ['q' => 'Locum']) }}">Locum</a>
                                </li>
                                <li class="{{ $controller->role=='Employer' ? 'active' : '' }}">
                                    <a href="{{ route('admin.users.index', ['q' => 'Employer']) }}">Employer</a>
                                </li>
                                <li class="{{ $controller->role=='Administrator'  ? 'active' : '' }}">
                                    <a href="{{ route('admin.users.index', ['q' => 'Administrator']) }}">Admin</a>
                                </li>
                                
                            </ul>
                        </div>
                        <div id="fre-tab">
                            <div class="cat-tabs">
                                <ul>

                                    @foreach ($controller->professionslist as $profession)
                                        <li 
                                        {{
                                             $controller->profession==$profession->id ? " class=active": ""
                                        }}
                                       
                                        
                                        >
                                        <a href="{{ route('admin.users.index', ['q' => $controller->role, 'c' => $profession->id]) }}">{{$profession->name}}</a>
                                   
                                    </li>
                                    @endforeach

                                    
                                   
                                </ul>
                            </div>
                            <table class="table clickable table-striped table-hover">
                                <colgroup>
                                    <col width="1%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="10%">
                                    <col width="1%">
                                    <col width="1%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th><a href="javascript:void(0);" onclick="changeUserNameOrder(2);">Login</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserFNameOrder(2);">Firstname</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserLNameOrder(2);">Lastname</a>
                                        </th>
                                        <th><a href="javascript:void(0);" onclick="changeUserEmailOrder(2);">Email</a>
                                        </th>
                                        <th>Is active</th>
                                        <th class="text-center">Edit</th>
                                        <th class="text-center">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($users as $user)
                                        <tr>

                                        <td>{{$user->id}}</td>
                                        <td>{{$user->login}}</td>
                                        <td>{{$user->firstname}}</td>
                                        <td>{{$user->lastname}}</td>
                                        <td>
                                          {{$user->email}}
                                        </td>
                                        <td>
                                            

                                            {{$user->active==1?"Yes":"No"}}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{route('admin.users.edit',$user->id)}}" class="edit-line">
                                                <img src="/backend/images/icones/edit.png"
                                                    alt="Edit" />
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{route('admin.users.destroy',$user->id)}}" class="delete-line">
                                                <img src="/backend/images/icones/delete.png"
                                                    alt="Delete">
                                            </a>
                                        </td>
                                    </tr> 
                                    @endforeach
                                   
                                
                                
                                
                                </tbody>
                            </table>
                            <div class="pagination">
                                <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
                                <p class="clearfix">
                                    {{ $users->appends(request()->query())->links() }}
                                </p>
                            </div>
                            
                            
                        </div>
                        <script type="text/javascript">
                            Gc.initTableList();

                            function changeUserNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserFNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserFNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserLNameOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserLNameOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            function changeUserEmailOrder(order) {
                                $.ajax({
                                    'url': '/admin/config/user',
                                    'type': 'POST',
                                    'data': {
                                        'setUserEmailOrder': order
                                    },
                                    'success': function(result) { //alert('question'+result);
                                        //alert("Order change");
                                        location.reload();
                                    }
                                });
                            }

                            if (window.location.search.indexOf('page') > -1 || window.location.search.indexOf('c') > -1 || window.location
                                .search.indexOf('q') > -1) {
                                //alert('track present');
                            } else {
                                var url = window.location.href;
                                window.location.href = url + "?page=1&q=Locum";
                            }
                        </script>
                    </div>
                </div>
            </div>

        </div>
        @endsection
