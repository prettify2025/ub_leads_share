@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($LeadCategory->LeadCategoryID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Add/Upd Category</p></div>
                    <div class="form-group">
                        <label for="txtLeadCategoryName">Category Name*</label>
                        <input type="text" id="txtLeadCategoryName" class="form-control medium" placeholder="Uniform Bucket" name="LeadCategoryName" value="{{ isset($LeadCategory->LeadCategoryName) ? $LeadCategory->LeadCategoryName : old('LeadCategoryName') }}" />
                    </div>
                    <div class="form-group">
                        <label for="txtColorCodeText">Text Color(Dark)*</label>
                        <input type="color" id="txtColorCodeText" class="form-control medium" placeholder="Uniform Bucket" name="ColorCodeText" value="{{ isset($LeadCategory->ColorCodeText) ? $LeadCategory->ColorCodeText : old('ColorCodeText') }}" />
                    </div>
                    <div class="form-group">
                        <label for="txtColorBackgroundText">Back Ground Color(LIght)*</label>
                        <input type="color" id="txtColorBackgroundText" class="form-control medium" placeholder="Uniform Bucket" name="ColorBackgroundText" value="{{ isset($LeadCategory->ColorBackgroundText) ? $LeadCategory->ColorBackgroundText : old('ColorBackgroundText') }}" />
                    </div>
                    <div class="form-title"><p>User Status</p></div>
                    <div class="form-group inline-flex align-center mt-15">
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($LeadCategory->ActiveStatus) && $LeadCategory->ActiveStatus == 1 ? 'checked' : '' }}>
                            <label for="chkActiveStatus">Status(Active/In-Active)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-categorys" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($LeadCategory->LeadCategoryID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-category/' . $LeadCategory->LeadCategoryID) }}" onclick="return PagecheckAddUpdateLeadCategoryData();" >Update</button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-category" onclick="return PagecheckAddUpdateLeadCategoryData();">Save</button>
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
    function PagecheckAddUpdateLeadCategoryData() {
        if (!req(document.getElementById("txtLeadCategoryName"), "Please enter team member full name."))
            return false;
        $('.modal1_1').fadeIn(100);
    }
</script>
@endsection