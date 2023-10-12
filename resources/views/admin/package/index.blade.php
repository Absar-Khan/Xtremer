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
                    <table class="table clickable table-striped table-hover">
                        <colgroup>
                            <col width="30%">
                            <col width="40%">
                            <col width="20%">
                            <col width="5%">
                            <col width="5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Package Description</th>
                                <th>Package Price</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($packages as $pkg)
                                <tr>
                                <td>{{$pkg->name}}</td>
                                <td>{{$pkg->description}}</td>
                                <td>{{$pkg->price}}</td>
                                <td class="text-center">
                                    <a href="{{route('admin.package.edit',$pkg)}}" class="edit-line">
                                        <img src="/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                            </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.package.destroy', $pkg->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        
                                        <button type="submit" class="delete-line">
                                            <img src="/backend/images/icones/delete.png" alt="Delete">
                                        </button>
                                    </form>
                                    
                                </td>
                            </tr>
                            @endforeach


                        </tbody>
                    </table>

                </div>
            </div>
        </div>


@endsection
