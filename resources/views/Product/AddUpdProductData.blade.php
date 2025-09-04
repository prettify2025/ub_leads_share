@extends('layout.master')
@section('content')
<form class="main-wrap" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    @if (isset($Product->ProductID))
        {{ method_field('PUT') }}
    @endif 
    <div class="card card-body mb-25">
        <div class="div-bvjm" data-sewd="apnr">
            <div class="form-wrap">
                <div class="form">
                    <div class="form-title"><p>Add/Upd Segment</p></div>
                    <div class="form-group">
                        <label for="txtProductName">Segment Name*</label>
                        <input type="text" id="txtProductName" class="form-control medium" placeholder="Uniform Bucket" name="ProductName" value="{{ isset($Product->ProductName) ? $Product->ProductName : old('ProductName') }}" />
                    </div>
                    <div class="form-title"><p>Status</p></div>
                    <div class="form-group inline-flex align-center mt-15">
                        <div class="zjtsdh inline-flex">
                            <input type="checkbox" class="form-control" id="chkActiveStatus" name="ActiveStatus" {{ isset($Product->ActiveStatus) && $Product->ActiveStatus == 1 ? 'checked' : '' }}>
                            <label for="chkActiveStatus">Status(Active/In-Active)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr  style="display: none;"/>
        <div class="form-title" style="display: none;"><p>Lead Assignment</p></div>
        <div class="card card-body mb-25" style="display: none;">
            <div class="form-wrap">
                <div class="form">
                    <div class='form form-5 gap-equal-1 full'>
                        @foreach ($User as $key => $item)
                            <div class="ld-col radio-label radio-label-2">
                                @php
                                    $checked = in_array($item->loginID, $ProductUser ?? []);
                                @endphp
                                <input type="checkbox" name="UserBox[]" value="{{ $item->loginID }}" id="chkUser" {{ $checked ? 'checked' : '' }}/>
                                <span class='radio-dot'></span>
                                <label for='chkUser'>{{ $item->FullName }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <div class="btn-sbmt text-right">
            <a href="/manage-segments" class="btn btn-btn medium mr-10">Cancel</a>
            @if (isset($Product->ProductID))
                <button type="submit" name="UpdateButton" class="btn medium" formaction="{{ url('/add-upd-segment/' . $Product->ProductID) }}" onclick="return PagecheckAddUpdateProductData();" >Update</button>
            @else
                <button type="submit" name="submitButton" class="btn medium" formaction="/add-upd-segment" onclick="return PagecheckAddUpdateProductData();">Save</button>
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
    function PagecheckAddUpdateProductData() {
        if (!req(document.getElementById("txtProductName"), "Please enter segment name."))
            return false;
        $('.modal1_1').fadeIn(100);
    }
</script>
@endsection