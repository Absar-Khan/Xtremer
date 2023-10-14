@extends('admin.layout.app')
@section('content')


<div class="main-container container">
            @include('admin.layout.sidebar')


 <div class="page-content">
<div class="question">
<div class="qus-tabs">
<ul>
<li class="active"><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre">Locum</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=emp">Employer</a></li>
</ul>
</div>
<div id="fre-tab">
<div class="cat-tabs">
<ul>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=11">1</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=9">Audiologists</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=1">Dentistry</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=10">Dispensing Optician / Contact lens Optician</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=8">Domiciliary Opticians</a></li>
<li class="active"><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=3">Optometry</a></li>
<li class><a href="https://admin.locumkit.com/admin/config/user/feedback/user-feedback?q=fre&c=4">Pharmacy</a></li>
</ul>
</div>
<table class="table clickable table-striped table-hover">
<colgroup>
<col width="5%">
<col width="5%">
<col width="15%">
<col width="15%">
<col width="15%">
<col width="10%">
<col width="5%">
<col width="5%">
</colgroup>
<thead>
<tr>
<th>Sr. No</th>
<th>Job ID</th>
<th>Feedback From</th>
<th>Feedback To</th>
<th>Average Rate</th>
<th>Feedback Status</th>
<th class="text-center">Edit</th>
<th class="text-center">Delete</th>
</tr>
</thead>
<tbody>

    @foreach($allfeedback as $allfeedback)
<tr>
<td style="text-transform: capitalize;">{{$allfeedback->id}}</td>
<td style="text-transform: capitalize;">{{$allfeedback->job_id}}</td>
<td style="text-transform: capitalize;">{{$allfeedback->employer->firstname}}</td>
<td style="text-transform: capitalize;">{{$allfeedback->freelancer->firstname}}</td>
<td>
<div id="stars-rating">
<span class="glyphicon glyphicon-star"></span>
<span class="glyphicon glyphicon-star"></span>
<span class="glyphicon glyphicon-star"></span>
<span class="glyphicon glyphicon-star"></span>
<span class="glyphicon glyphicon-star-empty"></span>
</div>
</td>
@php
$statusOptions = [
    1 => 'Approved',
    2 => 'Dispute Pending',
    3 => 'Dispute Approved',
];
@endphp
<td>

<span style="color:green">{{ $statusOptions[$allfeedback->status] }}</span>
<td class="text-center">
<a href="{{route('feedback.Edit',$allfeedback->id)}}" class="edit-line">
<img src="https://admin.locumkit.com/public/backend/images/icones/edit.png" alt="Edit">
</a>
</td>
<td class="text-center">
    <form action="{{ route('feedback.del', $allfeedback->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">
            <img src="https://admin.locumkit.com/public/backend/images/icones/delete.png" alt="Delete">
        </button>
    </form>
</td>
</tr>
@endforeach
</tbody>
</table>
<div class="pagination">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
<p class="clearfix">
<ul class="paginator-div">
</ul>
</p>
</div>
</div>
<script type="text/javascript">
    Gc.initTableList();
</script>
<style type="text/css">
    div#stars-rating {
        font-size: 16px;
        color: #df7900;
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
        @endsection

