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
                        <col width="40%">
                        <col width="20%">
                        <col width="5%">
                        <col width="5%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Privileges</th>
                            @cando('packageResource/edit')
                            <th class="text-center">Edit</th>
                            @endcando
                            @cando('packageResource/delete')
                            <th class="text-center">Delete</th>
                            @endcando
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $pkg)
                            <tr>
                                <td>{{ $pkg->id }}</td>
                                <td> {{ $pkg->resource_key }} </td>
                                @cando('packageResource/edit')
                                <td class="text-center">
                                    <a href="{{ route('admin.pkgresource.edit', $pkg) }}" class="edit-line">
                                        <img src="/backend/images/icones/edit.png" alt="Edit">
                                    </a>
                                </td>
                                @endcando

                                @cando('packageResource/delete')
                                <td class="text-center">

                                    <form action="{{ route('admin.pkgresource.destroy', $pkg->id) }}" method="POST">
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

            </div>
        </div>
    </div>
@endsection
