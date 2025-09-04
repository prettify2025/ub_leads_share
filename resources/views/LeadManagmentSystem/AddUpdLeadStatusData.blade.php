@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($LeadStatus->LeadStatusID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Add/Upd Status</p></div>
                    <div class="form-group">
                        <label for="txtLeadStatusName">Status Name*</label>
                        <input type="text" id="txtLeadStatusName" class="form-control medium" placeholder="Uniform Bucket" name="LeadStatusName" value="{{ isset($LeadStatus->LeadStatusName) ? $LeadStatus->LeadStatusName : old('LeadStatusName') }}" />
                    </div>
                    <div class="form-title"><p>User Status</p></div>
                    <div class="form-group inline-flex align-center mt-15">
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($LeadStatus->ActiveStatus) && $LeadStatus->ActiveStatus == 1 ? 'checked' : '' }}>
                            <label for="chkActiveStatus">Status(Active/In-Active)</label>
                        </div>
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkLeadFollowUp" name="LeadFollowUp" {{ isset($LeadStatus->LeadFollowUp) && $LeadStatus->LeadFollowUp == 1 ? 'checked' : '' }}>
                            <label for="chkLeadFollowUp">Is Date(Yes/No)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-leads-status" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($LeadStatus->LeadStatusID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-lead-status/' . $LeadStatus->LeadStatusID) }}" onclick="return PagecheckAddUpdateLeadStatusData();" >Update</button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-lead-status" onclick="return PagecheckAddUpdateLeadStatusData();">Save</button>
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
    function PagecheckAddUpdateLeadStatusData() {
        if (!req(document.getElementById("txtLeadStatusName"), "Please enter name."))
            return false;
        $('.modal1_1').fadeIn(100);
    }
</script>
@endsection