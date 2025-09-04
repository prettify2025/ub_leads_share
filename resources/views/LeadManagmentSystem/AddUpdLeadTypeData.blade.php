@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($LeadType->LeadTypeID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Add/Upd Source</p></div>
                    <div class="form-group">
                        <label for="txtLeadTypeName">Source Name*</label>
                        <input type="text" id="txtLeadTypeName" class="form-control medium" placeholder="Uniform Bucket" name="LeadTypeName" value="{{ isset($LeadType->LeadTypeName) ? $LeadType->LeadTypeName : old('LeadTypeName') }}" />
                    </div>
                    <div class="form-group">
                        <label for="txtColorCodeText">Text Color(Dark)*</label>
                        <input type="color" id="txtColorCodeText" class="form-control medium" placeholder="Uniform Bucket" name="ColorCodeText" value="{{ isset($LeadType->ColorCodeText) ? $LeadType->ColorCodeText : old('ColorCodeText') }}" />
                    </div>
                    <div class="form-group">
                        <label for="txtColorBackgroundText">Back Ground Color(LIght)*</label>
                        <input type="color" id="txtColorBackgroundText" class="form-control medium" placeholder="Uniform Bucket" name="ColorBackgroundText" value="{{ isset($LeadType->ColorBackgroundText) ? $LeadType->ColorBackgroundText : old('ColorBackgroundText') }}" />
                    </div>
                    <div class="form-title"><p>Status</p></div>
                    <div class="form-group inline-flex align-center mt-15">
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($LeadType->ActiveStatus) && $LeadType->ActiveStatus == 1 ? 'checked' : '' }}>
                            <label for="chkActiveStatus">Status(Active/In-Active)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-source" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($LeadType->LeadTypeID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-source/' . $LeadType->LeadTypeID) }}" onclick="return PagecheckAddUpdateLeadTypeData();" >Update</button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-source" onclick="return PagecheckAddUpdateLeadTypeData();">Save</button>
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
    function PagecheckAddUpdateLeadTypeData() {
        if (!req(document.getElementById("txtLeadTypeName"), "Please enter team member full name."))
            return false;
        $('.modal1_1').fadeIn(100);
    }
</script>
@endsection