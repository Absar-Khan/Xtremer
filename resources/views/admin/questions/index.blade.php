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
                    </ul>
                </div>
                <div class="page-content">
                    <div class="question">
                        <div class="qus-tabs">
                            <ul>
                                <li class="active"><a
                                        href="{{route('admin.question.index',['q'=>'Locum','c'=>$controller->profession])}}">Locum</a></li>
                                <li class><a
                                        href="{{route('admin.question.index',['q'=>'Employer','c'=>$controller->profession])}}">Employer</a>
                                </li>
                            </ul>
                        </div>
                        <div id="fre-tab">
                            <div class="cat-tabs">
                                <ul>
                                    @foreach ($controller->professionslist as $profession)
                                         <li class="active" style="margin-top: 25px;"><a
                                            href="{{route('admin.question.index',['q'=>$controller->role,'c'=>$profession->id])}}"">{{$profession->name}}</a>
                                    </li>
                                    @endforeach


                                </ul>
                            </div>
                            <table class="table clickable table-striped table-hover">
                                <colgroup>

                                    <col width="50%">
                                    <col width="10%">
                                    <col width="10%">
                                    <col width="10%">
                                    <col width="1%">
                                    <col width="1%">
                                </colgroup>
                                <thead>
                                    @foreach ($UserQuestion as $question)

                                    @endforeach
                                    <tr>

                                        <th>Question</th>
                                        <th>Type</th>
                                        <th>Option Value</th>
                                        <th>Sort Order</th>
                                        @cando('question/edit')
                                        <th class="text-center">Edit</th>
                                        @endcando
                                        @cando('question/delete')
                                        <th class="text-center">Delete</th>
                                        @endcando

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($UserQuestion as $q)
                                        <tr>
                                            {{-- @dd($UserQuestion) --}}
                                            <td>{{ $role === 'Employer' ? $q->employer_question : $q->freelancer_question }}</td>
                                            <td>Select Option</td>
                                            <td>
                                                @php
                                                    $options = json_decode($q->values, true);
                                                @endphp

                                                @if ($options)
                                                    @foreach ($options as $index => $option)
                                                        <p>{{ $index + 1 }}. {{ $option }}</p>
                                                    @endforeach
                                                @endif
                                            </td>
                                        <td>{{ $q->sort_order }}</td>
                                        @cando('question/edit')
                                        <td class="text-center">
                                            <a href="{{ route('admin.question.edit',$q) }}" class="edit-line">
                                                <img src="/backend/images/icones/edit.png"
                                                    alt="Edit">
                                            </a>
                                        </td>
                                        @endcando
                                        @cando('question/delete')
                                        @method('destroy')
                                            <form action="{{ route('admin.question.destroy',$q) }}" method="post">
                                                @csrf
                                                @method('delete')                                            
                                                <td class="text-center">
                                                    <button class="delete-line" type="submit">
                                                        <img src="/backend/images/icones/delete.png"
                                                            alt="Delete">
                                                    </button>
                                                </td>
                                            </form>
                                        @endcando
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="pagination">
                                <link rel="stylesheet"
                                    href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
                                <p class="clearfix">
                                <ul class="paginator-div">
                                </ul>
                                </p>
                            </div>
                        </div>
                        <script type="text/javascript">
                            Gc.initTableList();
                        </script>
                        <style>
                            table tr td:nth-child(3) {
                                height: 135px;
                                overflow: auto;
                                display: block;
                            }
                        </style>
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
@endsection
