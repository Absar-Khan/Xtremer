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
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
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
                                @cando('category/edit')
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                                @endcando
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($categories as $category)
                                <tr>
                                <td>{{$category->name}}</td>
                                <td>{{$category->description}}</td>
                                @cando('category/edit')
                                <td class="text-center">
                                    <a href="{{route('admin.category.edit' , $category->id)}}" class="edit-line">
                                        <img src="/backend/images/icones/edit.png"
                                            alt="Edit">
                                    </a>
                                </td>
                                @endcando
                                @cando('package/delete')
                                <td class="text-center">
                                    <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-line">
                                            <img src="/backend/images/icones/delete.png" alt="Delete">
                                        </button>
                                    </form>
                                </td>
                                @endcando

                            </tr>
                            @endforeach



                        </tbody>
                    </table>
                @endsection
