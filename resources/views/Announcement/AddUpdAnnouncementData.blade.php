@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($Announcement->AnnouncementID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Add/Upd Announcement</p></div>
                         <div class="form-group full">
                            <div class="form form-3">
                                <div class="form-group">
                                    <label for="txtAnnouncementName">Titel*</label>
                                    <input type="text" id="txtAnnouncementName" class="form-control medium" placeholder="Uniform Bucket" name="AnnouncementName" value="{{ isset($Announcement->AnnouncementName) ? $Announcement->AnnouncementName : old('AnnouncementName') }}" />
                                </div>
                                <div class="form-group">
                                    <label for="fileImage">Image*</label>
                                    <input type="file" class="form-control medium" name="Image" id="fileImage" accept="image/png, image/jpeg" />
                                    <span style="font-size:10px;">(Image Size 578 * 323 px)</span>
                                </div>
                                <div class="form-group">
                                    <div class="Announcement-ico mt-21">
                                        @if (isset($Announcement->AnnouncementID) && $Announcement->Image != "") 
                                            <img src="/OnlineImages/AnnouncementImages/{{ $Announcement->Image }}" alt="{{ $Announcement->Image }}" title="{{ $Announcement->Image }}" height="50" />
                                        @endif
                                    </div>
                                </div>
                            </div>
                         </div>
                        <div class="form-group full" hidden>
                            <label for="txtAnnouncementTagline">Tagline*</label>
                            <textarea class="form-control medium" name="AnnouncementTagline" id="txtAnnouncementTagline">{{ isset($Announcement->AnnouncementTagline) ? $Announcement->AnnouncementTagline : old('AnnouncementTagline') }}</textarea>
                        </div>
                        <div class="form-title"><p>Status</p></div>
                        <div class="form-group inline-flex align-center mt-15">
                            <div class="zjtsdh inline-flex">
                                <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($Announcement->ActiveStatus) && $Announcement->ActiveStatus == 1 ? 'checked' : '' }}>
                                <label for="chkActiveStatus">Status(Active/In-Active)</label>
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-announcements" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($Announcement->AnnouncementID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-announcement/' . $Announcement->AnnouncementID) }}" onclick="return PagecheckAddUpdateAnnouncementData();" >Update</button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-announcement" onclick="return PagecheckAddUpdateAnnouncementData();">Save</button>
            @endif
        </div>
    </div>
</form>
<div class="loader-model modal1_1" style="display:none;"><span class="loader"></span></div>
@if(session('fail'))
    <script>
        $(function () {
            var Error_Type = "error";
            var Error_Msg = @json(session('fail'));
            if (Error_Msg !== "") {
                message(Error_Msg, Error_Type);
            }
        });
    </script>
@endif
@endsection
@section('script')
<script type="text/javascript" src="/assets/js/Validation.js"></script>
<script type="text/javascript">
    //1. Master Page - Add/Update Team Member
    function PagecheckAddUpdateAnnouncementData() {
        if (!req(document.getElementById("txtAnnouncementName"), "Please enter Announcement name."))
            return false;
        $('.modal1_1').fadeIn(100);
    }
</script>
@endsection