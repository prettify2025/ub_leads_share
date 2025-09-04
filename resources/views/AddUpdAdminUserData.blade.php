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
                    <div class="form-title"><p>Add/Upd User</p></div>
                    <div class="form-group span-2">
                        <div class="form form-3">
                            <div class="form-group">
                                <label for="DDReportingManager">Reporting Manager*</label>
                                <select class="form-control medium" id="DDReportingManager" name="ParentUserID">
                                    <option value="0">Select Reporting Manager</option>
                                    @foreach($Team as $data)
                                        @if (isset($User->loginID))
                                            <option value="{{ $data->loginID }}" {{ $data->loginID == $User->ParentUserID ? 'selected' : '' }}>{{ $data->FullName }}</option>
                                        @else
                                            <option value="{{ $data->loginID }}">{{ $data->FullName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="DDRoleID">Select Role*</label>
                                <select class="form-control medium" id="DDRoleID" name="RoleID">
                                    <option value="0">Select Role</option>
                                    @foreach($Role as $data)
                                        @if (isset($User->loginID))
                                            <option value="{{ $data->RoleID }}" {{ $data->RoleID == $User->RoleID ? 'selected' : '' }}>{{ $data->RoleName }}</option>
                                        @else
                                            <option value="{{ $data->RoleID }}">{{ $data->RoleName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="DdGender">Select Gender*</label>
                                <select class="form-control medium" id="DdGender" name="UserGender">
                                    <option value="0">Select Gender</option>
                                    @if (isset($User->loginID))
                                        <option value="Male" {{ "Male" == $User->UserGender ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ "Female" == $User->UserGender ? 'selected' : '' }}>Female</option>
                                    @else
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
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
                    <div class="form-group" hidden>
                        <label for="txtFullAddress">Permanent Address</label>
                        <input type="text" id="txtFullAddress" class="form-control medium" placeholder="RZ 448A, STREET NO 14B, TUGHLAKABAD EXTENSION, NEW DELHI 110019" name="FullAddress" value="{{ isset($User->FullAddress) ? $User->FullAddress : old('FullAddress') }}" />
                    </div>
                    <div class="form-group span-2">
                        <div class="form form-3">                           
                            <div class="form-group">
                                <label for="fileImage">Profile Pic</label>
                                <input type="file" class="form-control medium" name="Image" id="fileImage" accept="image/png, image/jpeg" />
                                {{-- <span style="font-size:10px;">(Image Size 100 * 100 px)</span> --}}
                            </div>
                            <div class="form-group">
                                <div class="user-ico mt-21">
                                    @if (isset($User->loginID) && $User->Image != "") 
                                        <img src="/OnlineImages/UserImages/{{ $User->Image }}" alt="{{ $User->Image }}" title="{{ $User->Image }}" height="50" />
                                    @endif
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="txtTotalDayFollowUp">Total Day FollowUp*</label>
                                <input type="tel" id="txtTotalDayFollowUp" class="form-control medium" placeholder="10" name="TotalDayFollowUp" MaxLength="4" onkeypress="return numeralsOnly(event)" value="{{ isset($User->TotalDayFollowUp) ? $User->TotalDayFollowUp : old('TotalDayFollowUp') }}" />
                            </div>
                        </div>
                    </div>
                    @if (isset($User->loginID))
                        <div class="form-title"><p>Log-In Credentials Info</p></div>    
                        <div class="form-group">
                            <div class="form form-2">
                                <div class="form-group">
                                    <label for="txtUserName">Username*</label>
                                    <input type="text" id="txtUserName" class="form-control medium" placeholder="test.UniformBucket" name="UserName" value="{{ isset($User->UserName) ? $User->UserName : old('UserName') }}" readonly/>
                                </div>
                                <div class="form-group">
                                    <label for="txtPasswords">Password*</label>
                                    <div class="password-wrap">
                                        <input type="password" id="txtPasswords" class="form-control medium" placeholder="**********" name="Passwords" value="{{ isset($User->Passwords) ? $User->Passwords : old('Passwords') }}"/>
                                        <button class="show-hide-password" type="button">
                                            <img src="assets/icon/eye.svg" alt="" />
                                            <img src="assets/icon/eye-disable.svg" alt="" style="display: none;" />
                                        </button>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="form-title"><p>User Status</p></div>
                    <div class="form-group inline-flex align-center mt-15">
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($User->ActiveStatus) && $User->ActiveStatus == 1 ? 'checked' : '' }}>
                            <label for="chkActiveStatus">Status(Active/In-Active)</label>
                        </div>
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkIsDelete" name="IsDelete" {{ isset($User->IsDelete) && $User->IsDelete == 1 ? 'checked' : '' }}>
                            <label for="chkIsDelete">Delete Contact Details(Yes/No)</label>
                        </div>
                        <div class="zjtsdh inline-flex" style="display:none;">
                            <input type="checkbox" class="form-control" id="chkIsLead" name="IsLead" {{ isset($User->IsLead) && $User->IsLead == 1 ? 'checked' : 'checked' }}>
                            <label for="chkIsLead">Lead Distribution(Yes/No)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr style="display: none;"/>
        <div class="form-title" style="display: none;"><p>Product Assignment For Lead</p></div>
        <div class="card card-body mb-25" style="display: none;">
            <div class="form-wrap">
                <div class="form">
                    <div class='form form-5 gap-equal-1 full'>
                        @foreach ($Product as $key => $item)
                            <div class="ld-col radio-label radio-label-2">
                                @php
                                    $checked = in_array($item->ProductID, $ProductUser ?? []);
                                @endphp
                                <input type="checkbox" name="UserBox[]" value="{{ $item->ProductID }}" id="chkUser" {{ $checked ? 'checked' : '' }}/>
                                <span class='radio-dot'></span>
                                <label for='chkUser'>{{ $item->ProductName }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-user-list" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($User->loginID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-user-list/' . $User->loginID) }}" onclick="return PagecheckAddUpdateTeamMemberData();" > Update </button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-user-list" onclick="return PagecheckAddUpdateTeamMemberData();">Save</button>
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