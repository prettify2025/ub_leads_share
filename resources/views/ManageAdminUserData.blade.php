@extends('layout.master')
@section('content')
<div class="lwuloa">Manage User List Data</div>
<div class="manage-leads-sec">
    <div class="filter-wrap">
        <form class="colA" enctype="multipart/form-data" method="get">
            <div class="col flex-100"><h6 class="mb-10">Manage User List Data</h6></div>
            <div class="col"> 
                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-control small">
                    <option value="25" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50</option>
                    <option value="75" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75</option>
                    <option value="100" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100</option>                           
                </select>             
            </div>
            <div class="col">
                <select role="ReportingManager" id="ReportingManager" name="ReportingManager" aria-controls="ReportingManager" class="form-control small">
                    <option value="">Reporting Manager</option>
                    @foreach($ReportingManagerData as $ReportingManager)
                        @if (isset($_GET['ReportingManager']) && $_GET['ReportingManager'] == $ReportingManager->loginID)
                            <option value="{{ $ReportingManager->loginID }}" selected>{{ $ReportingManager->FullName }}</option>
                        @else 
                            <option value="{{ $ReportingManager->loginID }}">{{ $ReportingManager->FullName }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select role="Role" id="Role" name="Role" aria-controls="Role" class="form-control small">
                    <option value="">Role</option>
                    @foreach($RoleData as $Role)
                        @if (isset($_GET['Role']) && $_GET['Role'] == $Role->RoleID)
                            <option value="{{ $Role->RoleID }}" selected>{{ $Role->RoleName }}</option>
                        @else 
                            <option value="{{ $Role->RoleID }}">{{ $Role->RoleName }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col"> 
                <select role="ActiveStatus" id="ActiveStatus" name="ActiveStatus" aria-controls="ActiveStatus" class="form-control small">
                    <option value="" >Select Status</option>
                    <option value="1" {{ isset($_GET['ActiveStatus']) && $_GET['ActiveStatus'] == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ isset($_GET['ActiveStatus']) && $_GET['ActiveStatus'] == 0 ? 'selected' : '' }}>In Active</option>                          
                </select>               
            </div>
            <div class="col">
                <input type="search" id="txtSearchKeyword" name="search" class="form-control small search autosuggest" placeholder="Search Keyword" value="{{ old('search') }}" />
                <button id="data_Filter" class="dt-button create-new btn btn-primary" style="float:left;width:100px;margin-right:10px; display: none;">Search</button>
            </div>
        </form>
        <div class="colB">
            <a href="/add-upd-user-list" class="btn small"><i class="iconify" data-icon="lucide:plus"></i> Add Team</a>
            <a href="/manage-user-list" class="btn small btn-btn-btn reset_data" style="margin-left:5px;">Reset</a>
        </div>
    </div>
</div>
<div class="main-wrap">
    <div class="team-lead-table-wrap">
        <form id="updateDisplayOrderForm" method="post" enctype="multipart/form-data">
                {{ csrf_field() }}
             @if ($Team->isEmpty())
                <div class="record-not-found"> <div class="rnf-wrap"> <i class="iconify" data-icon="heroicons:exclaimation-triangle"></i> <p>Record Not Found!</p> </div> </div>
             @else
                <table id="teamLeadTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>
                                <div class="inline-flex">
                                    <!-- <input type="checkbox" class="form-control btnChcek remove_modification_delete"> -->
                                    <p>User</p>
                                </div>
                            </th>
                            <th>Reporting Manager</th>
                            <th>Role</th>
                            {{-- <th>Code</th>
                            <th>Last Lead</th>
                            <th>Lead Distribution</th> --}}
                            <th>Status</th>
                            <th class="remove_modification">Actions</th>
                            {{-- <th>Last Log-in</th> --}}
                            <th>Create On</th>
                            <th>Updated On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Team as $data)
                            <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
                                <td style="width:25%">
                                    <div class="wrp inline-flex" style="width:100%">
                                        <!-- <input id="chk{{ $data->loginID }}" data-delete="{{ $data->loginID }}" data-status="{{ $data->FullName }}" type="checkbox" class="form-control chk_action remove_modification_delete" /> -->
                                        @if ($data->Image != "")                                            
                                            <div class="user-ico">
                                                <img src="{{ asset('OnlineImages/UserImages/' . $data->Image) }}" alt="User Image" />
                                            </div>
                                        @else
                                             @php
                                                $firstLetterFirstName = substr($data->FullName, 0, 1);
                                                // Find the position of the space
                                                $spacePosition = strpos($data->FullName, ' ');

                                                // Get the first letter of the last name
                                                $firstLetterLastName = substr($data->FullName, $spacePosition + 1, 1);

                                                // Combine the first letters
                                                $firstLetters = $firstLetterFirstName . $firstLetterLastName;
                                            @endphp
                                            <div class="user-ico"><span>{{ $firstLetters }}</span></div>
                                        @endif
                                        <div class="inf">                                                
                                            <p><span>{{ $data->FullName }}</span></p><p data-copy="{{ $data->EmailID }}">{{ $data->EmailID }}</p>
                                            <p style="display: inline-block;" data-copy="{{ $data->PhoneNo }}">{{ $data->PhoneNo }}</p>
                                        </div>
                                    </div>                                        
                                    <!-- <div class="sxsbxksjxn text-right mt-5">
                                        <a href="tel:+91{{ $data->PhoneNo }}"><i class="iconify" data-icon="fluent:call-24-filled"></i></a>
                                        <a href="https://api.whatsapp.com/send?phone=91{{ $data->PhoneNo }}" target="_blank"><i class="iconify" data-icon="ic:baseline-whatsapp"></i></a>
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $data->EmailID }}" target="_blank"><i class="iconify" data-icon="carbon:email"></i></a>
                                    </div> -->
                                    <div class="sub-info">
                                        <i class="iconify" data-icon="pepicons-pencil:dots-y"></i>
                                        <ul>
                                            <li><a href="/add-upd-user-list?UserID={{ $data->loginID }}"><i class="iconify" data-icon="iconamoon:edit"></i> Quick View</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td>{{ $data->reportingmanager->FullName }}</td>
                                <td>{{ $data->roledd->RoleName }}</td>
                                {{-- <td>{{ $data->UserCode }}</td>
                                @if ($data->LastLeadAssignedOn != "")  
                                    <td>{{ \Carbon\Carbon::parse($data->LastLeadAssignedOn)->format('d M Y h:i A') }}</td>
                                @else
                                    <td>NULL</td>
                                @endif
                                @if ($data->IsLead == 1)
                                    <td><div class="badge green light p-14">Yes</div></td>
                                @else
                                    <td><div class="badge red light p-14">No</div></td>
                                @endif --}}
                                @if ($data->ActiveStatus == 1)
                                    <td><div class="badge green light p-14">Active</div></td>
                                @else
                                    <td><div class="badge red light p-14">In-Active</div></td>
                                @endif                                                          
                                <td class="remove_modification">
                                    <a href="/add-upd-user-list?UserID={{ $data->loginID }}">
                                        <i class="iconify" data-icon="iconamoon:edit"></i>
                                    </a>
                                </td> 
                                {{-- @if ($data->LastLeadAssignedOn != "")  
                                    <td>{{ \Carbon\Carbon::parse($data->LastLoginDate)->format('d M Y h:i A') }}</td>
                                @else
                                    <td>NULL</td>
                                @endif                                 --}}
                                <td>{{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y h:i A') }}<br/>By {{ $data->CreatedBy }}</td>
                                @if ($data->UpdatedOn != "")  
                                    <td>{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}<br/>By {{ $data->UpdatedBy }}</td>
                                @else
                                    <td>NULL</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
             @endif
        </form>
        <div class="bottom-filter paging_data">
            @if ($Team->count() < 25)
                <p>Total Team: {{ $Team->total() }}</p>
            @endif
            {{$Team->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
<div class="loader-model modal1_1"><span class="loader"></span></div>
@if(session('success'))
    <script>
        $(function () {
            var Error_Type = "success";
            var Error_Msg = @json(session('success'));
            if (Error_Msg !== "") {
                message(Error_Msg, Error_Type);
            }
        });
    </script>
@endif 
@endsection
@section('script')
<script type="text/javascript">    
    $(function () {
        $('.modal1_1').fadeOut(100);
        AjaxCodeUsingMainJS();
        $("#PageSize").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#ReportingManager").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Role").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#ActiveStatus").change(function() {
            $('#data_Filter').trigger('click');
        });
    });
    function AjaxCodeUsingMainJS() {       
        initializeDataTable();
        adjustWhatsAppUrls();
        var zIndexCounter = 7;
        $('.close-dialog').click(function() {
            var dialog = $(this).closest('dialog')[0];
            if (dialog) {
                dialog.close();
            }
        }); 
        $('[data-dialog]').click(function() {
            var dialogValue = $(this).data('dialog');
            var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];
    
            if (dialog) {
                zIndexCounter++;
                $(dialog).css('z-index', zIndexCounter);
                dialog.show();
            }
        });
        $('dialog').on('click', function(event) {
            if (event.target === this) {
                if (this.open) {
                    this.close();
                    zIndexCounter = 7;
                    $('dialog').css('z-index', zIndexCounter);
                }
            }
        });
        $('[data-copy]').click(function(){
            var copyText = $(this).data('copy');
            if (copyText) {
                navigator.clipboard.writeText(copyText).then(function() {
                    message('copied!','success');
                }).catch(function(error) {
                    console.error('Error copying text to clipboard:', error);
                });
            }
        });
        $('input.btnChcek').on('change', function () {
            if ($(this).is(':checked')) {
                $('.chk_action').prop('checked', true);
            }
            else {
                $('.chk_action').prop('checked', false);
            }
        });

        $('input.chk_action').on('change', function () {
            if ($(this).is(':checked')) {

            }
            else {
                $('.btnChcek').prop('checked', false);
            }
        });
    }
</script>
@endsection