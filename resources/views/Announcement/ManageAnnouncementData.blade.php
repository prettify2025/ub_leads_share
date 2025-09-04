@extends('layout.master')
@section('content')
<link rel="stylesheet" href="/assets/css/fancybox.css" />
<div class="lwuloa">Manage Announcement Data</div>
<div class="manage-leads-sec">
    <div class="filter-wrap">
        <form class="colA" enctype="multipart/form-data" method="get">
            <div class="col flex-100"><h6 class="mb-10">Manage Announcement Data</h6></div>
            <div class="col"> 
                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-control small">
                    <option value="25" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50</option>
                    <option value="75" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75</option>
                    <option value="100" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100</option>                           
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
            <a href="/add-upd-announcement" class="btn small"><i class="iconify" data-icon="lucide:plus"></i> Add Announcement</a>
        </div>
    </div>
</div>
<div class="main-wrap">
    <div class="team-lead-table-wrap">
        <form id="updateDisplayOrderForm" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
             @if ($Announcement->isEmpty())
                <div class="record-not-found"> <div class="rnf-wrap"> <i class="iconify" data-icon="heroicons:exclaimation-triangle"></i> <p>Record Not Found!</p> </div> </div>
             @else
                <table id="teamLeadTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>
                                <div class="inline-flex">
                                    <!-- <input type="checkbox" class="form-control btnChcek remove_modification_delete"> -->
                                    <p>Announcement</p>
                                </div>
                            </th>
                            <th>Status</th>
                            <th class="remove_modification">Actions</th>
                            <th>Create By</th>
                            <th>Create On</th>
                            <th>Updated By</th>
                            <th>Updated On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Announcement as $data)
                            <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
                                <td>
                                    <div class="wrp inline-flex" style="width:100%">
                                        <!-- <input id="chk{{ $data->loginID }}" data-delete="{{ $data->loginID }}" data-status="{{ $data->FullName }}" type="checkbox" class="form-control chk_action remove_modification_delete" /> -->
                                        @if ($data->Image != "")                                            
                                            <a class="user-ico announce_img" href="/OnlineImages/AnnouncementImages/{{ $data->Image }}" data-fancybox="gallery">
                                                <img src="/OnlineImages/AnnouncementImages/{{ $data->Image }}" alt="User Image" />
                                            </a>
                                        @else
                                             @php
                                                $firstLetterFirstName = substr($data->AnnouncementName, 0, 1);
                                                // Find the position of the space
                                                $spacePosition = strpos($data->AnnouncementName, ' ');

                                                // Get the first letter of the last name
                                                $firstLetterLastName = substr($data->FullName, $spacePosition + 1, 1);

                                                // Combine the first letters
                                                $firstLetters = $firstLetterFirstName . $firstLetterLastName;
                                            @endphp
                                            <div class="user-ico"><span>{{ $firstLetters }}</span></div>
                                        @endif
                                        <div class="inf">                                                
                                            <p><span>{{ $data->AnnouncementName }}</span></p>
                                        </div>
                                    </div>
                                </td>
                                @if ($data->ActiveStatus == 1)
                                    <td><div class="badge green light p-14">Active</div></td>
                                @else
                                    <td><div class="badge red light p-14">In-Active</div></td>
                                @endif                                                          
                                <td class="remove_modification">
                                    <a href="/add-upd-announcement?id={{ $data->AnnouncementID }}">
                                        <i class="iconify" data-icon="iconamoon:edit"></i>
                                    </a>
                                </td>                                
                                <td>{{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y h:i A') }}</td>
                                <td>{{ $data->CreatedBy }}</td>
                                @if ($data->UpdatedOn != "")  
                                    <td>{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}</td>
                                @else
                                    <td></td>
                                @endif
                                <td>{{ $data->UpdatedBy }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
             @endif
        </form>
        @if ($Announcement->isEmpty())
        @else
            <div class="bottom-filter paging_data">
                
                @if ($Announcement->count() < 25)
                    <p>Total Announcement: {{ $Announcement->total() }}</p>
                @endif
                {{$Announcement->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
<div class="loader-model modal1_1"><span class="loader"></span></div>
<script type="text/javascript" src="/assets/js/fancybox.js"></script>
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
        $("#PageSize").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#ActiveStatus").change(function() {
            $('#data_Filter').trigger('click');
        });
        AjaxCodeUsingMainJS();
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
<script>
    $(function(){
        Fancybox.bind("[data-fancybox]", {
            autoStart: false,
            contentClick: "iterateZoom",
            Images: {
                Panzoom: {
                    maxScale: 3,
                },
            },
            keyboard: true,
            Thumbs: true,
            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: ["toggle1to1", "rotateCCW", "rotateCW"],
                    right: ["close"],
                    bottom: [],
                },
            },
        });
    });
</script>
@endsection