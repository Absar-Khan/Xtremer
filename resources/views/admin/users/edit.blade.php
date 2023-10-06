@extends('admin.layout.app')
@section('content')

<div class="main-container container">
    <!-- Sidebar code here -->

    <div class="col-lg-12 main-content">
        <!-- Breadcrumbs code here -->

        <div class="page-content">
            <form class="relative form-horizontal" action="{{route('admin.users.update',$user->id)}}" method="post" enctype="application/x-www-form-urlencoded">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="email">Email</label>
                    <div class="col-lg-10">
                        <input type="text" name="email" class="form-control" id="email" value="{{ $user->email }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="login">Login</label>
                    <div class="col-lg-10">
                        <input type="text" name="login" class="form-control" id="login" value="{{ $user->login }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="password">Password</label>
                    <div class="col-lg-10">
                        <input type="text" name="password" class="form-control" autocomplete="off" id="password" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="password_confirm">Password Confirm</label>
                    <div class="col-lg-10">
                        <input type="text" name="password_confirm" class="form-control" autocomplete="off" id="password_confirm" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="lastname">Lastname</label>
                    <div class="col-lg-10">
                        <input type="text" name="lastname" class="form-control" id="lastname" value="{{ $user->lastname }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="firstname">Firstname</label>
                    <div class="col-lg-10">
                        <input type="text" name="firstname" class="form-control" id="firstname" value="{{ $user->firstname }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="required control-label col-lg-2" for="active">User Status</label>
                    <div class="col-lg-10">
                        <select name="active" class="form-control" id="active">
                            <option value="0" @if ($user->active == 0) selected @endif>Disable</option>
                            <option value="1" @if ($user->active == 1) selected @endif>Active</option>
                            <option value="2" @if ($user->active == 2) selected @endif>Block</option>
                        </select>
                    </div>
                </div>
                <div class="form-group is_disable" id="role_select">
                    <label class="required control-label col-lg-2" for="user_acl_role_id">Role</label>
                    <div class="col-lg-10">
                        <select name="user_acl_role_id" class="form-control" disabled>

                            @foreach ($roles as $role)
                            <option value="{{$role->id}}" @if ($user->user_acl_role_id == $role->id) selected @endif>{{$role->name}}</option>

                            @endforeach
                             </select>
                    </div>
                </div>
                <div id="if_freelancer">
                    <div class="form-group is_disable" id="if_emp">
                        <label class="required control-label col-lg-2" for="user_acl_profession_id">Category</label>
                        <div class="col-lg-10">
                            <select name="user_acl_profession_id" class="form-control" disabled>
                                <option value="0">-- Select the category --</option>
                              
                                @foreach ($professionslist as $profession)
                              
                              <option value="{{$profession->id}}" @if ($user->user_acl_profession_id == $profession->id) selected @endif>{{$profession->name}}</option>

                              @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group if_fre is_disable">
                        <label class="required control-label col-lg-2" for="user_acl_package_id">Package</label>
                        <div class="col-lg-10">
                            <select name="user_acl_package_id" class="form-control" disabled>
                                <option value="0">-- Select the package --</option>

                                @foreach ($packages as $pkg)
                                <option value="{{$pkg->id}}" @if ($user->user_acl_package_id == $pkg->id) selected @endif>{{$pkg->name}}</option>

                                @endforeach
                              
                            </select>
                        </div>
                    </div>
                </div>
                <input id="input-save" type="submit" class="btn btn-warning" value="Save" name="submit">
                <input id="input-save" type="submit" class="btn btn-warning" value="Save & add new" name="addNew">
                <input id="input-save" type="submit" class="btn btn-warning" value="Save & return to list" name="returnToList">
            </form>

            <!-- Additional forms or scripts here -->
        </div>
    </div>
</div>
@endsection
