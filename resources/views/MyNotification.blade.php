@extends('layout.master')
@section('content')
@php $role = session('RoleID'); @endphp
<div class="main-wrap notification-body">
    <div class="filter-wrap align-center">
        <div class="colA align-center">
            <h6>Notifications</h6>
            <div class="dzvxr ml-auto flex align-center">
                <div class="col"><input id="txtSearchKeyword" type="text" class="form-control small search autosuggest" placeholder="Search..." /></div>
                <div class="col">
                    <input type="text" id="txtAllNotificvationDateRange" data-start="" data-end="" class="form-control small date-range" placeholder="Jul1, 2024 - Jul 31, 2024" />
                </div>
                @if ($role != "5")
                    <div class="col">
                        <select class="form-control small" id="DDUser" name="User">
                            <option value="0">Select User</option>
                            @foreach($User as $data)
                                <option value="{{ $data->loginID }}">{{ $data->FullName }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>
        <div class="colB reset_data" style="margin-left:5px;">
            <a href="/notification" class="btn small btn-btn-btn">Reset</a>
        </div>
    </div>    
    @if ($NotificationModel->isNotEmpty())
        <div class="vgsztntru card mt-15">
            <div class="djtixrnddq">
                <div class="zidvxabns" id="BindData">
                    @foreach($NotificationModel as $data)
                        <div class="noti-wrap flex">
                            <div class="ico flex-auto primary"><i class="iconify" data-icon="basil:notification-outline"></i></div>
                            <div class="ufidjse flex-1 pl-15">
                                <div class="nqajhv flex justify-between align-center">
                                    <p class="f-bold">{{ $data->PushNotificationTitle }}</p>
                                    <p class="general-d tiegf"><span>{{ $data->notificationaddby->FullName }}</span> | <b>{{ $data->notificationaddby->PhoneNo }}</b></p>
                                </div>
                                <div class="igywqz">
                                    <p class="general-d mt-5 mb-5">{!! $data->PushNotificationMessage !!}</p>
                                    <div class="general-d inline-flex">
                                        <p><b>Sent :</b> {{ \Carbon\Carbon::parse($data->PostedDate)->diffForHumans() }}</p>
                                        |
                                        <p><b>Delivered :</b> {{ \Carbon\Carbon::parse($data->PostedDate)->format('d M Y h:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>    
    @endif
</div>
<div class="loader-model modal1_1"><span class="loader"></span></div>
@endsection
@section('script')
<script type="text/javascript">
    $(function () {
        $('.modal1_1').fadeOut(100);
    });
</script>
@endsection