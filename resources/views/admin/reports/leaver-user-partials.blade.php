@foreach($users as $key => $value)
    @if(in_array($value->id, $arr_ids))

        <tr>
            <td class="text-center"> {{$value -> id ?? ''}} </td>
            <td class="text-center"> {{$value -> GetLeaveReport -> created_at ?? ''}} </td>
            <td class="text-center"> {{$value -> firstname ?? ''}} {{ $value -> lastname ?? '' }} </td>
            <td class="text-center"> {{$value -> email ?? ''}} </td>
            @php
                $array = explode('|',$value -> GetLeaveReport -> user_reason_to_leave);
                $reason = [];
            @endphp
            <td class="">
                @if($array != null)
                    @foreach($array as $keys => $arrayVal)
                    {{ $keys + 1 }} {{ $arrayVal }} <br>
                    @endforeach
                @endif
                </td>
            </tr>
        <input type="hidden" name="reason[]" value="{{json_encode($array)}}">
        <input type="hidden" name="user_id[]" value="{{$value -> id ?? ''}}">
        <input type="hidden" name="leave_date[]" value="{{$value -> GetLeaveReport -> created_at ?? ''}}">
        <input type="hidden" name="name[]" value="{{$value -> firstname ?? ''}} {{$value -> lastname ?? ''}}">
        <input type="hidden" name="email[]" value="{{$value -> email}}">

    @endif
@endforeach
