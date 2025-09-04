@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($User->loginID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="ul-rjxe tab-nav">
            <button type="button" class="btn-yfmg nav-li-tb active" onclick="showtab('sewd','apnr')">Personal Info</button>
        </div>
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Update Profile</p></div>
                    <div class="form-group span-2">
                        <div class="form form-3">
                            <div class="form-group">
                                <label for="txtFullName">Full Name*</label>
                                <input type="text" id="txtFullName" class="form-control medium" placeholder="Uniform Bucket" name="FullName" value="{{ isset($User->FullName) ? $User->FullName : old('FullName') }}" />
                            </div>
                            <div class="form-group">
                                <label for="txtEmailID">Email ID*</label>
                                <input type="email" id="txtEmailID" class="form-control medium" placeholder="uniformbucket@gmail.com" name="EmailID" value="{{ isset($User->EmailID) ? $User->EmailID : old('EmailID') }}" />
                            </div>
                            <div class="form-group">
                                <label for="txtPhoneNo">Mobile*</label>
                                <input type="tel" id="txtPhoneNo" class="form-control medium" placeholder="8860300234" name="PhoneNo" MaxLength="10" onkeypress="return numeralsOnly(event)" value="{{ isset($User->PhoneNo) ? $User->PhoneNo : old('PhoneNo') }}" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form form-2">                           
                            <div class="form-group">
                                <label for="fileImage">Profile Pic*</label>
                                <input type="file" class="form-control medium" name="Image" id="fileImage" accept="image/png, image/jpeg" />
                                <span style="font-size:10px;">(Image Size 100 * 100 px)</span>
                            </div>
                            <div class="form-group">
                                <div class="user-ico mt-21">
                                    @if (isset($User->loginID) && $User->Image != "") 
                                        <img src="/OnlineImages/UserImages/{{ $User->Image }}" alt="{{ $User->Image }}" title="{{ $User->Image }}" height="50" />
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group full">
                        <label for="txtFullAddress">Permanent Address*</label>
                        <input type="text" id="txtFullAddress" class="form-control medium" placeholder="RZ 448A, STREET NO 14B, TUGHLAKABAD EXTENSION, NEW DELHI 110019" name="FullAddress" value="{{ isset($User->FullAddress) ? $User->FullAddress : old('FullAddress') }}" />
                    </div>                    
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/dashboard" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($User->loginID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/update-my-profile') }}" onclick="return PagecheckAddUpdateTeamMemberData();" > Update </button>
            @endif
        </div>
    </div>
</form>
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
    function PagecheckAddUpdateTeamMemberData() {
        var txtPhoneContactUs = document.getElementById("txtPhoneNo").value;
        if (!chkValue(document.getElementById("DDReportingManager"), 0, "Please select reporting manager."))
            return false;
        if (!chkValue(document.getElementById("DDRoleID"), 0, "Please select team member role."))
            return false;
        if (!chkValue(document.getElementById("DdGender"), 0, "Please select team member gender."))
            return false;
        if (!req(document.getElementById("txtFullName"), "Please enter team member full name."))
            return false;
        if (!req(document.getElementById("txtEmailID"), "Please enter team member email-id"))
            return false;
        if (!isEmail(document.getElementById("txtEmailID"), "Please enter valid team member email-id."))
            return false;
        if (!req(document.getElementById("txtPhoneNo"), "Please enter valid team member mobile no."))
            return false;
        if (txtPhoneContactUs.length < 10) {
            alert("Please enter 10 digits mobile number.");
            document.getElementById("txtPhoneNo").focus();
            return false;
        }
    }

    function validateUploadTeamMeberProfileImage(obj) {
        var fileName = new String();
        var fileExtension = new String();
        fileName = obj.value;
        fileExtension = fileName.substr(fileName.length - 3, 3);
        var validFileExtensions = new Array("Jpg", "jpeg", "png", "gif", "bmp", "webp", "tif");
        var flag = false;
        var FileExtension1 = fileName.substring(fileName.lastIndexOf('.') + 1).toLowerCase();
        var LengthOfFile = FileExtension1.length;
        if (LengthOfFile > 3) {
            if (FileExtension1 == "jpeg" || FileExtension1 == "Jpg" || FileExtension1 == "png" || FileExtension1 == "gif" || FileExtension1 == "bmp" || FileExtension1 == "webp" || FileExtension1 == "tif") {
                flag = true;
            } else {
                alert('Files with extension ".' + FileExtension1.toUpperCase() + '" are not allowed.\n\nYou can upload the files with following extensions only:\n.Jpg\n.jpeg\n.png\n.gif\n.webp\n.tif\n.bmp\n');
                document.getElementById("fileImage").value = "";
                return false;
            }
        }
        if (FileExtension1 != "jpeg" || FileExtension1 != "Jpg" || FileExtension1 != "png" || FileExtension1 != "gif" || FileExtension1 != "bmp" || FileExtension1 != "webp" || FileExtension1 != "tif") {
            for (var index = 0; index < validFileExtensions.length; index++) {
                if (fileExtension.toLowerCase() == validFileExtensions[index].toString().toLowerCase()) {
                    flag = true;
                }
            }
        }

        var uploadedFile = document.getElementById('fileImage');
        var fileSize = uploadedFile.files[0].size;
        if (fileSize > 409600)
            flagsize = false;
        else
            flagsize = true;

        if (flag == false) {
            alert('Files with extension ".' + fileExtension.toUpperCase() + '" are not allowed.\n\nYou can upload the files with following extensions only:\n.Jpg\n.jpeg\n.png\n.gif\n.webp\n.tif\n.bmp\n');
            document.getElementById("filProjectImage").value = "";
            return false;
        }
        else if (flagsize == false) {
            fileSize = parseInt(fileSize / 1024);
            alert('Uploaded photo size is more than ' + fileSize + 'MB.\n\nPlease upload less than 200KB photo size.\n');
            document.getElementById("fileImage").value = "";
            return false;
        }
        else {
            return true;
        }
    }
</script>
@endsection