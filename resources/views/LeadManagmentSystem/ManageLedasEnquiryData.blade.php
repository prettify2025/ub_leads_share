@php
use Carbon\Carbon;
@endphp
@extends('layout.master')
@section('content')
<div class="lwuloa">Lead Listing</div>
<div class="manage-leads-sec leads-sec">
    <div class="filter-wrap">
        <form class="colA lead_colA" enctype="multipart/form-data" method="get">
            <div class="col flex-100"><h6 class="mb-10">Lead Listing</h6></div>
            <div class="col"> 
                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-control small">
                    <option value="25" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50</option>
                    <option value="75" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75</option>
                    <option value="100" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100</option>                           
                </select>             
            </div>
            <div class="selectCat col">
                @php
                    // Always make sure we have an array of IDs
                    $selectedUsersRaw = $_GET['User'] ?? [];
                    if (is_string($selectedUsersRaw)) {
                        $selectedUsers = explode(',', $selectedUsersRaw);
                    } elseif (is_array($selectedUsersRaw) && count($selectedUsersRaw) === 1 && str_contains($selectedUsersRaw[0], ',')) {
                        $selectedUsers = explode(',', $selectedUsersRaw[0]);
                    } else {
                        $selectedUsers = (array) $selectedUsersRaw;
                    }
                @endphp
                @if(!empty($selectedUsers))
                    <div class="sltcnt">{{ count($selectedUsers) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Executive" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">  
                        @php
                            $sortedUsers = collect($UserData)->sortByDesc(function($user) use ($selectedUsers) {
                                return in_array($user->loginID, $selectedUsers);
                            });
                        @endphp                     
                        @foreach($sortedUsers as $data)
                            <li>
                                <input 
                                    id="user-{{ $data->loginID }}" 
                                    data-attr="{{ $data->loginID }}" 
                                    type="checkbox" 
                                    class="chk_user"
                                    @if(in_array($data->loginID, $selectedUsers)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $data->FullName }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedUsers))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="userHiddenInputs">
                                @foreach($selectedUsers as $uid)
                                    <input type="hidden" name="User[]" value="{{ $uid }}">
                                @endforeach
                            </div> 
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="userHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    // Always make sure we have an array of IDs
                    $selectedSourceRaw = $_GET['Source'] ?? [];
                    if (is_string($selectedSourceRaw)) {
                        $selectedSource = explode(',', $selectedSourceRaw);
                    } elseif (is_array($selectedSourceRaw) && count($selectedSourceRaw) === 1 && str_contains($selectedSourceRaw[0], ',')) {
                        $selectedSource = explode(',', $selectedSourceRaw[0]);
                    } else {
                        $selectedSource = (array) $selectedSourceRaw;
                    }
                @endphp
                @if(!empty($selectedSource))
                    <div class="sltcnt">{{ count($selectedSource) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Source" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">   
                        @php
                            $sortedLeadTypes = collect($LeadTypeModelData)->sortByDesc(function($leadType) use ($selectedSource) {
                                return in_array($leadType->LeadTypeID, $selectedSource);
                            });
                        @endphp                     
                        @foreach($sortedLeadTypes as $data)  
                            <li>
                                <input 
                                    id="source-{{ $data->LeadTypeID }}" 
                                    data-attr="{{ $data->LeadTypeID }}" 
                                    type="checkbox" 
                                    class="chk_source"
                                    @if(in_array($data->LeadTypeID, $selectedSource)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $data->LeadTypeName }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedSource))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="sourceHiddenInputs">
                                @foreach($selectedSource as $uid)
                                    <input type="hidden" name="Source[]" value="{{ $uid }}">
                                @endforeach
                            </div> 
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="sourceHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    $selectedTypesRaw = request('Type', []);
                    if (is_string($selectedTypesRaw)) {
                        $selectedTypes = explode(',', $selectedTypesRaw);
                    } elseif (is_array($selectedTypesRaw) && count($selectedTypesRaw) === 1 && str_contains($selectedTypesRaw[0], ',')) {
                        $selectedTypes = explode(',', $selectedTypesRaw[0]);
                    } else {
                        $selectedTypes = (array) $selectedTypesRaw;
                    }
                @endphp
                @if(!empty($selectedTypes))
                    <div class="sltcnt">{{ count($selectedTypes) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Type" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">                        
                        @php
                            $types = ['Hot', 'Warm', 'Cold'];
                            $sortedTypes = collect($types)->sortByDesc(function($t) use ($selectedTypes) {
                                return in_array($t, $selectedTypes);
                            });
                        @endphp
                        @foreach($sortedTypes as $type)
                            <li>
                                <input 
                                    id="type-{{ strtolower($type) }}" 
                                    data-attr="{{ $type }}" 
                                    type="checkbox" 
                                    class="chk_type"
                                    @if(in_array($type, $selectedTypes)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $type }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedTypes))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="typeHiddenInputs">
                                @foreach($selectedTypes as $type)
                                    <input type="hidden" name="Type[]" value="{{ $type }}">
                                @endforeach
                            </div>
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="typeHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    $selectedSegmentsRaw = request('Segment', []);
                    if (is_string($selectedSegmentsRaw)) {
                        $selectedSegments = explode(',', $selectedSegmentsRaw);
                    } elseif (is_array($selectedSegmentsRaw) && count($selectedSegmentsRaw) === 1 && str_contains($selectedSegmentsRaw[0], ',')) {
                        $selectedSegments = explode(',', $selectedSegmentsRaw[0]);
                    } else {
                        $selectedSegments = (array) $selectedSegmentsRaw;
                    }
                @endphp
                @if(!empty($selectedSegments))
                    <div class="sltcnt">{{ count($selectedSegments) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Segment" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">                        
                        @php
                            $sortedProducts = collect($ProductData)->sortByDesc(function($product) use ($selectedSegments) {
                                return in_array($product->ProductID, $selectedSegments);
                            });
                        @endphp
                        @foreach($sortedProducts as $data)
                            <li>
                                <input 
                                    id="segment-{{ $data->ProductID }}" 
                                    data-attr="{{ $data->ProductID }}" 
                                    type="checkbox" 
                                    class="chk_segment"
                                    @if(in_array($data->ProductID, $selectedSegments)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $data->ProductName }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedSegments))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="segmentHiddenInputs">
                                @foreach($selectedSegments as $seg)
                                    <input type="hidden" name="Segment[]" value="{{ $seg }}">
                                @endforeach
                            </div>
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="segmentHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    $selectedStatusRaw = request('Status', []);
                    if (is_string($selectedStatusRaw)) {
                        $selectedStatus = explode(',', $selectedStatusRaw);
                    } elseif (is_array($selectedStatusRaw) && count($selectedStatusRaw) === 1 && str_contains($selectedStatusRaw[0], ',')) {
                        $selectedStatus = explode(',', $selectedStatusRaw[0]);
                    } else {
                        $selectedStatus = (array) $selectedStatusRaw;
                    }
                @endphp
                @if(!empty($selectedStatus))
                    <div class="sltcnt">{{ count($selectedStatus) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Status" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">
                        @php
                            $sortedLeadStatus = collect($LeadStatusData)->sortByDesc(function($status) use ($selectedStatus) {
                                return in_array($status->LeadStatusID, $selectedStatus);
                            });
                        @endphp
                        @foreach($sortedLeadStatus as $data)
                            <li>
                                <input 
                                    id="status-{{ $data->LeadStatusID }}" 
                                    data-attr="{{ $data->LeadStatusID }}" 
                                    type="checkbox" 
                                    class="chk_status"
                                    @if(in_array($data->LeadStatusID, $selectedStatus)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $data->LeadStatusName }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedStatus))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="statusHiddenInputs">
                                @foreach($selectedStatus as $status)
                                    <input type="hidden" name="Status[]" value="{{ $status }}">
                                @endforeach
                            </div>
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="statusHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    $selectedCategoryRaw = request('Category', []);
                    if (is_string($selectedCategoryRaw)) {
                        $selectedCategories = explode(',', $selectedCategoryRaw);
                    } elseif (is_array($selectedCategoryRaw) && count($selectedCategoryRaw) === 1 && str_contains($selectedCategoryRaw[0], ',')) {
                        $selectedCategories = explode(',', $selectedCategoryRaw[0]);
                    } else {
                        $selectedCategories = (array) $selectedCategoryRaw;
                    }
                @endphp
                @if(!empty($selectedCategories))
                    <div class="sltcnt">{{ count($selectedCategories) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="Category" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">                        
                        @php
                            $sortedLeadCategories = collect($LeadCategoryData)->sortByDesc(function($category) use ($selectedCategories) {
                                return in_array($category->LeadCategoryID, $selectedCategories);
                            });
                        @endphp
                        @foreach($sortedLeadCategories as $data)
                            <li>
                                <input 
                                    id="category-{{ $data->LeadCategoryID }}" 
                                    data-attr="{{ $data->LeadCategoryID }}" 
                                    type="checkbox" 
                                    class="chk_category"
                                    @if(in_array($data->LeadCategoryID, $selectedCategories)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $data->LeadCategoryName }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedCategories))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="categoryHiddenInputs">
                                @foreach($selectedCategories as $cat)
                                    <input type="hidden" name="Category[]" value="{{ $cat }}">
                                @endforeach
                            </div>
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="categoryHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="selectCat col">
                @php
                    $allStates = [
                        "Andaman and Nicobar Islands", "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar",
                        "Chandigarh", "Chhattisgarh", "Dadra and Nagar Haveli and Daman and Diu", "Delhi", "Goa",
                        "Gujarat", "Haryana", "Himachal Pradesh", "Jammu and Kashmir", "Jharkhand", "Karnataka",
                        "Kerala", "Ladakh", "Lakshadweep", "Madhya Pradesh", "Maharashtra", "Manipur", "Meghalaya",
                        "Mizoram", "Nagaland", "Odisha", "Puducherry", "Punjab", "Rajasthan", "Sikkim", "Tamil Nadu",
                        "Telangana", "Tripura", "Uttar Pradesh", "Uttarakhand", "West Bengal"
                    ];

                    $selectedStateRaw = request('State', []);
                    if (is_string($selectedStateRaw)) {
                        $selectedStates = explode(',', $selectedStateRaw);
                    } elseif (is_array($selectedStateRaw) && count($selectedStateRaw) === 1 && str_contains($selectedStateRaw[0], ',')) {
                        $selectedStates = explode(',', $selectedStateRaw[0]);
                    } else {
                        $selectedStates = (array) $selectedStateRaw;
                    }
                @endphp
                @if(!empty($selectedStates))
                    <div class="sltcnt">{{ count($selectedStates) }}</div>
                @endif
                <div class="input_wrap placeholder">
                    <input placeholder="State" type="text" />
                </div>
                <div class="dropdown__wrap">
                    <ul class="dropdown_menu">
                        @php
                            $sortedStates = collect($allStates)->sortByDesc(function($st) use ($selectedStates) {
                                return in_array($st, $selectedStates);
                            });
                        @endphp
                        @foreach($sortedStates as $state)
                            <li>
                                <input 
                                    id="state-{{ Str::slug($state, '-') }}" 
                                    data-attr="{{ $state }}" 
                                    type="checkbox" 
                                    class="chk_state"
                                    @if(in_array($state, $selectedStates)) checked @endif
                                />
                                <div class="in-bx"></div>
                                <span>{{ $state }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="btn_wrap">
                        @if(!empty($selectedStates))
                            <button type="button" class="btn small cancel_now">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="stateHiddenInputs">
                                @foreach($selectedStates as $state)
                                    <input type="hidden" name="State[]" value="{{ $state }}">
                                @endforeach
                            </div>
                        @else
                            <button type="button" class="btn small cancel_now" style="display : none">Cancel</button>
                            <button type="button" class="btn small apply_now">Apply</button>
                            <div id="stateHiddenInputs"></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col">
                <select role="Transferred" id="Transferred" name="Transferred" aria-controls="Transferred" class="form-control small">
                    <option value="">All Lead</option>
                    @if (isset($_GET['Transferred']) && $_GET['Transferred'] == "Yes")
                        <option value="Yes" selected>Transferred Lead</option>
                    @else 
                        <option value="Yes">Transferred Lead</option>                                
                    @endif
                </select>
            </div>
            <div class="col flex-10">                
                @php
                    $start = request()->get('Start');
                    $end   = request()->get('End');
                @endphp

                @if ($start && $end)
                    <input type="hidden" id="hdnLeadDateStartRange" name="Start" value="{{ $start }}"/>
                    <input type="hidden" id="hdnLeadDateEndRange" name="End" value="{{ $end }}"/>
                @else
                    <input type="hidden" id="hdnLeadDateStartRange" name="Start" value=""/>
                    <input type="hidden" id="hdnLeadDateEndRange" name="End" value=""/>
                @endif

                <input 
                    type="text" 
                    id="txtAllLeadDateRange" 
                    data-start="{{ $start }}" 
                    data-end="{{ $end }}" 
                    class="form-control small date-range full" 
                    placeholder="All time" 
                    autocomplete="off" 
                    value="{{ $start && $end ? $start.' - '.$end : '' }}" 
                />
            </div>
            <div class="col search">
                <input type="search" id="txtSearchKeyword" name="search" class="form-control small search autosuggest" placeholder="Search Keyword" value="{{ old('search', request()->get('search')) }}" />                
                <button id="data_Filter" class="dt-button create-new btn btn-primary" style="float:left;width:100px;margin-right:10px; display: none;">Search</button>
            </div>
            @if (isset($_GET['Today']) && $_GET['Today'] === "Overdue")
                <input type="hidden" id="Today" name="Today" value="{{ $_GET['Today'] }}" />
            @elseif (isset($_GET['Today']) && $_GET['Today'] === "Yes")
                <input type="hidden" id="Today" name="Today" value="Yes" />
            @endif
        </form>
        @if (Session::get('RoleID') == 1 || Session::get('RoleID') == 2)
            <div class="colB">
                <div data-dropdown="">
                    <a href="javascript:void(0);" class="btn small"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--lucide" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="lucide:plus"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7v14"></path></svg> Action</a>
                    <div class="dropdown-menu">
                        <ul>
                            <li><a href="javascript:void(0);" data-dialog="show_lead_add_pop">Add Lead</a></li>
                            <li><a class="bind_url" href="/lead-export-to-excel" target="_blank">Export to Excel</a></li>
                            <!-- <li><a href="javascript:void(0);" data-dialog="show_lead_add_import_excel_pop">Import Excel</a></li> -->
                        </ul>
                    </div>
                </div>
            </div>
            <div class="colB reset_data" style="margin-left:5px;">
                <a href="/manage-leads-enquiry" class="btn small btn-btn-btn">Reset</a>
            </div>
        @else
            <div class="colB">
                <a href="javascript:void(0);" class="btn small" data-dialog="show_lead_add_pop"><i class="iconify" data-icon="lucide:plus"></i> Add</a>
                <a href="/manage-leads-enquiry" class="btn small btn-btn-btn reset_data" style="margin-left:5px;">Reset</a>
            </div>
        @endif
    </div>
</div>
<div class="main-wrap">
    <div class="team-lead-table-wrap">
        <form id="updateDisplayOrderForm" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
             @if ($LeadData->isEmpty())
                <div class="record-not-found"> <div class="rnf-wrap"> <i class="iconify" data-icon="heroicons:exclaimation-triangle"></i> <p>Record Not Found!</p> </div> </div>
             @else
                <table id="teamLeadTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>
                                <div class="inline-flex">
                                    @if (session('RoleID') == 1 || session('RoleID') == 2)
                                        <input type="checkbox" class="form-control btnChcek remove_modification_delete">
                                    @endif
                                    <p>Lead</p>
                                </div>
                            </th>
                            <th>Name</th>
                            <th>Lead ID</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Next Follow Up</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Lead Assigned</th>
                            <th>Segment</th>
                            <th class="feedback-col">Remark</th>
                            {{-- <th>Create On</th>
                            <th>Updated On</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($LeadData as $data)
                            <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }} {{ $data->IsShift === 1 ? 'colored' : '' }}">
                                <td>
                                    <div class="wrp inline-flex" style="width:100%">
                                        @if (session('RoleID') == 1 || session('RoleID') == 2)
                                            <input id="chk{{ $data->LeadID }}" data-attr="{{ $data->LeadID }}" data-status="{{ $data->status->LeadStatusName }}" data-Msg="lead ID:{{ $data->LeadUniqueID }}, segment:{{ $data->product->ProductName }} owned by {{ $data->assignedUser->FullName }}" type="checkbox" class="form-control chk_action" />
                                        @endif
                                        @php
                                            $firstLetterFirstName = substr($data->LeadFullName, 0, 1);

                                            // Find the position of the space (if any)
                                            $spacePosition = strpos($data->LeadFullName, ' ');
                                            $firstLetterLastName = '';
                                            if ($spacePosition !== false && $spacePosition < strlen($data->LeadFullName) - 1) {
                                                $firstLetterLastName = substr($data->LeadFullName, $spacePosition + 1, 1);
                                            }

                                            // Combine the first letters
                                            $firstLetters = $firstLetterFirstName . $firstLetterLastName;

                                            $color = match($data->LeadFor) {
                                                'Hot' => '#99420d',
                                                'Cold' => '#022a4c',
                                                'Warm' => '#744a02',
                                                default => 'black',
                                            };
                                            $background = match($data->LeadFor) {
                                                'Hot' => '#F7BF9C',
                                                'Cold' => '#95C8F3',
                                                'Warm' => '#F7E1BC',
                                                default => 'black',
                                            };

                                        @endphp

                                        <a class="user-ico" href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}">
                                            <span>{{ $firstLetters }}</span>
                                        </a>

                                        <div class="inf">  
                                            @if (!empty($data->LeadCompanyName))                                              
                                                <p><span>{{ $data->LeadCompanyName }}</span></p>
                                            @endif

                                            @if (!empty($data->LeadEmailID))
                                                <p data-copy="{{ $data->LeadEmailID }}">{{ $data->LeadEmailID }}</p>
                                                <span data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</span>
                                            @else     
                                                @if (!empty($data->LeadMobileNo))                                           
                                                    <p data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</p>
                                                @endif
                                            @endif
                                        </div>

                                        <div class="sub-info">
                                            <i class="iconify" data-icon="pepicons-pencil:dots-y"></i>
                                            <ul>
                                                <li>
                                                    <a href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}">
                                                        <i class="iconify" data-icon="ph:eye"></i> Quick View
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                                <td><p class="cmp-name-width">{{ $data->LeadFullName }}</p></td>
                                <td><a href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}">{{ $data->LeadUniqueID }}</a></td>
                                <td><div class="badge p-14" style="color:{{ $data->leadtype->ColorCodeText }}; background:{{ $data->leadtype->ColorBackgroundText }}">{{ $data->leadtype->LeadTypeName }}</div></td>
                                <td>
                                    <div class="{{ $data->status->LeadStatusClass }} light p-14 status_show_for_change" data-dialog="show_lead_status" data-leadID="{{ $data->LeadUniqueID }}" data-project="{{ $data->product->ProductName }}" data-attr="{{ $data->LeadStatusID }}" data-name="{{ $data->status->LeadStatusName }}">{{ $data->status->LeadStatusName }}</div>
                                </td>
                                <td>
                                    @if ($data->FollowUp != "") 
                                        {{ \Carbon\Carbon::parse($data->FollowUp)->format('d M Y') }}
                                    @endif
                                </td>                      
                                <td><div class="badge p-14 type_show_for_change" style="color:{{ $color }}; background:{{ $background }}" data-dialog="show_lead_for" data-for="{{ $data->LeadFor }}" data-leadID="{{ $data->LeadUniqueID }}">{{ $data->LeadFor }}</div></td>
                                <td><div class="badge p-14 category_show_for_change" data-dialog="show_lead_category" data-cat="{{ $data->LeadCategoryID }}" data-leadID="{{ $data->LeadUniqueID }}" style="color:{{ $data->category->ColorCodeText }}; background:{{ $data->category->ColorBackgroundText }}">{{ $data->category->LeadCategoryName }}</div></td>
                                @if (session('RoleID') == 1 || session('RoleID') == 2 || session('RoleID') == 3 || session('RoleID') == 4)
                                    <td class='show_other_user_lsit' data-dialog='show_other_owner_lsit' data-attr='{{ $data->LeadUniqueID }}'>{{ $data->assignedUser->FullName }}</td>
                                @else
                                    <td>{{ $data->assignedUser->FullName }}</td>
                                @endif
                                {{-- <td>{{ $data->executive }}</td> --}}
                                <td>{{ $data->product->ProductName }}</td>
                                <td>{!! !empty($data->Lead_Remarks) ? $data->Lead_Remarks : '--' !!}</td>
                                {{-- <td>{{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y') }}<br/>By {{ $data->CreatedBy }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}<br/>By {{ $data->UpdatedBy }}</td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
             @endif
        </form>
        <div class="bottom-filter paging_data">
            @if ($LeadData->count() < 25)
                <p>Total Leads: {{ $LeadData->total() }}</p>
            @endif
            {{$LeadData->appends(request()->query())->links('pagination::bootstrap-5') }}
            
            @if (Session::get('RoleID') == 1 )
                <div class="pfYBEx0 action_btn">
                    <button type='button' class='btn small btn-green btn_in_shift shift_cls' style='display:none;' data-dialog='show_other_owner_lsit_bul_shift'>Lead Shift</button>
                    <form action="{{ url('/bulk-delete-lead') }}" id="formValidationDelete" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" id="hdnBulkLeadDelete" name="BulkLeadDelete" value="0" />
                        <input type="hidden" id="hdnBulkLeadDeleteMSg" name="BulkLeadDeleteMSg" value="0" />
                        <button type='button' class='btn small btn-red shift_cls' style='display:none;' onclick="return PagecheckForLeadDelete();">Delete Lead</button>
                    </form>
                </div>
            @elseif (Session::get('RoleID') == 2)
                <div class="pfYBEx0 action_btn">
                    <button type='button' class='btn small btn-green btn_in_shift shift_cls' style='display:none;' data-dialog='show_other_owner_lsit_bul_shift'>Lead Shift</button>
                </div>
            @endif
        </div>        
    </div>
</div>
<dialog data-model="show_lead_add_pop">
    <div class="dialog-wrapper lead-wrapper">
        <form class="model-pop-medium" id="addLeadForm" name="addLeadForm" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title">
                <p class="f-16 f-medium general-a change_text">Add Lead</p>
                <div class="clo"></div>
            </div>
            <div class="hiNEqgQ">
                <div class="V0fehGJv">
                    <div class="grid-input">
                        <div class="main_dialog" style="display: none;">
                            <div class="dialog-wrapper show_exits">
                                <div class="lead-status-pop verification-pop model-pop-medium">
                                    <div class="title-up">
                                        <div class="col-se">
                                            <button type="button" class="close-dialog"> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--material-symbols-light" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="material-symbols-light:close" > <path fill="currentColor" d="m6.4 18.308l-.708-.708l5.6-5.6l-5.6-5.6l.708-.708l5.6 5.6l5.6-5.6l.708.708l-5.6 5.6l5.6 5.6l-.708.708l-5.6-5.6z"></path> </svg> </button>
                                        </div>
                                    </div>
                                    <div class="form-sec-crt-tsk card-body">
                                        <div class="desc text_Msg">Are you want to duplicate lead, Sure?</div>
                                    </div>
                                    <div class="submt-task-rw">
                                        <div class="btn-wrap">
                                            <button type="button" class="close-dialog btn small btn-btn btn_no1">No</button>
                                            <button type="submit" class="btn small btn_save_action1" style="margin-left: 10px;">Yes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                        </div>    
                        {{-- Lead Type --}}
                        <div class="tmbYPPJC">
                            <label for="DDLeadType" class="f-13 d-block f-bold general-c mb-8">Select Source*</label>
                            <div class="gNdwVfnm">
                                <select id="DDLeadType" name="LeadType" class="form-control">
                                    <option value="0">Select Source</option>
                                    @foreach($LeadTypeModelAdd as $data)
                                        <option value="{{ $data->LeadTypeID }}" {{ old('LeadType') == $data->LeadTypeID ? 'selected' : '' }}>
                                            {{ $data->LeadTypeName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Lead For --}}
                        <div class="tmbYPPJC">
                            <label for="DDLeadFor" class="f-13 d-block f-bold general-c mb-8">Select Type*</label>
                            <div class="gNdwVfnm">
                                <select id="DDLeadFor" name="LeadFor" class="form-control">
                                    <option value="0">Select Type</option>
                                    <option value="Hot" {{ old('LeadFor') == 'Hot' ? 'selected' : '' }}>Hot</option>
                                    <option value="Warm" {{ old('LeadFor') == 'Warm' ? 'selected' : '' }}>Warm</option>
                                    <option value="Cold" {{ old('LeadFor') == 'Cold' ? 'selected' : '' }}>Cold</option>
                                </select>
                            </div>
                        </div>

                        {{-- Lead Status --}}
                        <div class="tmbYPPJC">
                            <label for="AddLeadStatusID" class="f-13 d-block f-bold general-c mb-8">Status*</label>
                            <div class="gNdwVfnm">
                                <select id="AddLeadStatusID" name="AddLeadStatusID" class="form-control">
                                    <option value="0">Select Status</option>
                                    <option value="1">New</option>
                                    @foreach($LeadStatusAdd as $data)
                                        <option value="{{ $data->LeadStatusID }}" {{ old('AddLeadStatusID') == $data->LeadStatusID ? 'selected' : '' }}>
                                            {{ $data->LeadStatusName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- User --}}
                        <div class="tmbYPPJC">
                            <label for="loginIDDD" class="f-13 d-block f-bold general-c mb-8">Executive*</label>
                            <div class="gNdwVfnm">
                                <select id="loginIDDD" name="loginID" class="form-control">
                                    <option value="0">Select Executive</option>
                                    @foreach($UserForAdd as $data)
                                        <option value="{{ $data->loginID }}" {{ old('loginID') == $data->loginID ? 'selected' : '' }}>
                                            {{ $data->FullName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Product Segment --}}
                        <div class="tmbYPPJC">
                            <label for="DDProject" class="f-13 d-block f-bold general-c mb-8">Select Segment*</label>
                            <div class="gNdwVfnm">
                                <select id="DDProject" name="ProductID" class="form-control">
                                    <option value="0">Select Segment</option>
                                    @foreach($ProductForAdd as $data)
                                        <option value="{{ $data->ProductID }}" {{ old('ProductID') == $data->ProductID ? 'selected' : '' }}>
                                            {{ $data->ProductName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="tmbYPPJC">
                            <label for="DDLeadCategory" class="f-13 d-block f-bold general-c mb-8">Select Category*</label>
                            <div class="gNdwVfnm">
                                <select id="DDLeadCategory" name="LeadCategoryID" class="form-control">
                                    <option value="0">Select Category</option>
                                    @foreach($LeadCategoryAdd as $data)
                                        <option value="{{ $data->LeadCategoryID }}" {{ old('LeadCategoryID') == $data->LeadCategoryID ? 'selected' : '' }}>
                                            {{ $data->LeadCategoryName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Company Name --}}
                        <div class="tmbYPPJC">
                            <label for="txtLeadCompanyName" class="f-13 d-block f-bold general-c mb-8">Company Name</label>
                            <div class="gNdwVfnm">
                                <input type="text" id="txtLeadCompanyName" name="LeadCompanyName" class="form-control full" placeholder="Uniform Bucket" value="{{ old('LeadCompanyName') }}" />
                            </div>
                        </div>

                        {{-- Full Name --}}
                        <div class="tmbYPPJC">
                            <label for="txtLeadFullName" class="f-13 d-block f-bold general-c mb-8">Full Name</label>
                            <div class="gNdwVfnm">
                                <input type="text" id="txtLeadFullName" name="LeadFullName" class="form-control full" placeholder="John Doe" value="{{ old('LeadFullName') }}" />
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="tmbYPPJC">
                            <label for="txtLeadMobileNo" class="f-13 d-block f-bold general-c mb-8">Phone No.*</label>
                            <div class="gNdwVfnm">
                                <input type="tel" id="txtLeadMobileNo" name="LeadMobileNo" class="form-control full" placeholder="1234567890" onkeypress="return numeralsOnly(event)" maxlength="14" value="{{ old('LeadMobileNo') }}" />
                            </div>
                        </div>
                    </div>
                    {{-- Second Column --}}
                    <div class="grid-input">
                        {{-- Email --}}
                        <div class="tmbYPPJC">
                            <label for="txtLeadEmailID" class="f-13 d-block f-bold general-c mb-8">Email ID</label>
                            <div class="gNdwVfnm">
                                <input type="email" id="txtLeadEmailID" name="LeadEmailID" class="form-control full" placeholder="JohnDoen@gmail.com.com" value="{{ old('LeadEmailID') }}" />
                            </div>
                        </div>
                        {{-- Next Follow-up --}}
                        <div class="tmbYPPJC">
                            <label for="txtSaveNewDateRangeForApply" class="f-13 d-block f-bold general-c mb-8">Next Follow-Up Date*</label>
                            <div class="gNdwVfnm">
                                <input type="text" id="txtSaveNewDateRangeForApply" name="SaveNewDateRangeForApply" class="form-control date full" placeholder="Date" value="{{ old('SaveNewDateRangeForApply') }}" />
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtNoOfUniforms" class="f-13 d-block f-bold general-c mb-8">Staff</label>
                            <div class="gNdwVfnm">
                                <input type="tel" id="txtNoOfUniforms" name="NoOfUniforms" class="form-control full" placeholder="50" onkeypress="return numeralsOnly(event)" maxlength="14" value="{{ old('NoOfUniforms') }}" />
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="StateNameDD" class="f-13 d-block f-bold general-c mb-8">State</label>
                            <div class="gNdwVfnm">
                                <select id="StateNameDD" name="StateName" class="form-control">
                                    <option value="">Select State</option>
                                    <option value="Andaman and Nicobar Islands" {{ old('StateName') == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                                    <option value="Andhra Pradesh" {{ old('StateName') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                    <option value="Arunachal Pradesh" {{ old('StateName') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                    <option value="Assam" {{ old('StateName') == 'Assam' ? 'selected' : '' }}>Assam</option>
                                    <option value="Bihar" {{ old('StateName') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                    <option value="Chandigarh" {{ old('StateName') == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                    <option value="Chhattisgarh" {{ old('StateName') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                    <option value="Dadra and Nagar Haveli and Daman and Diu" {{ old('StateName') == 'Dadra and Nagar Haveli and Daman and Diu' ? 'selected' : '' }}>Dadra and Nagar Haveli and Daman and Diu</option>
                                    <option value="Delhi" {{ old('StateName') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                    <option value="Goa" {{ old('StateName') == 'Goa' ? 'selected' : '' }}>Goa</option>
                                    <option value="Gujarat" {{ old('StateName') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                    <option value="Haryana" {{ old('StateName') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                    <option value="Himachal Pradesh" {{ old('StateName') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                    <option value="Jammu and Kashmir" {{ old('StateName') == 'Jammu and Kashmir' ? 'selected' : '' }}>Jammu and Kashmir</option>
                                    <option value="Jharkhand" {{ old('StateName') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                                    <option value="Karnataka" {{ old('StateName') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                    <option value="Kerala" {{ old('StateName') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                    <option value="Ladakh" {{ old('StateName') == 'Ladakh' ? 'selected' : '' }}>Ladakh</option>
                                    <option value="Lakshadweep" {{ old('StateName') == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                                    <option value="Madhya Pradesh" {{ old('StateName') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                                    <option value="Maharashtra" {{ old('StateName') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                    <option value="Manipur" {{ old('StateName') == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                                    <option value="Meghalaya" {{ old('StateName') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                                    <option value="Mizoram" {{ old('StateName') == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                                    <option value="Nagaland" {{ old('StateName') == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                                    <option value="Odisha" {{ old('StateName') == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                                    <option value="Puducherry" {{ old('StateName') == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
                                    <option value="Punjab" {{ old('StateName') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                    <option value="Rajasthan" {{ old('StateName') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                    <option value="Sikkim" {{ old('StateName') == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                                    <option value="Tamil Nadu" {{ old('StateName') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                    <option value="Telangana" {{ old('StateName') == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                                    <option value="Tripura" {{ old('StateName') == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                                    <option value="Uttar Pradesh" {{ old('StateName') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                    <option value="Uttarakhand" {{ old('StateName') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                                    <option value="West Bengal" {{ old('StateName') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                                </select>
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtFullAddress" class="f-13 d-block f-bold general-c mb-8">Full Address</label>
                            <div class="gNdwVfnm">
                                <input type="text" id="txtFullAddress" name="FullAddress" class="form-control full" placeholder="" value="{{ old('FullAddress') }}" />
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtAdditionalNote" class="f-13 d-block f-bold general-c mb-8">Additional Note</label>
                            <div class="gNdwVfnm">
                                <input type="text" id="txtAdditionalNote" name="AdditionalNote" class="form-control full" placeholder="" value="{{ old('AdditionalNote') }}" />
                            </div>
                        </div>
                    </div>
                    {{-- Lead Message --}}
                    <div class="tmbYPPJC">
                        <label for="txtLeadMessage" class="f-13 d-block f-bold general-c mb-8">If any Remarks</label>
                        <div class="gNdwVfnm">
                            <input type="text" id="txtLeadMessage" name="LeadMessage" class="form-control full" value="{{ old('LeadMessage') }}" />
                        </div>
                    </div>
                    <div class="title flex-100">
                        <p class="f-16 f-medium general-a">Other Contact Detail</p>
                    </div>
                    <div class="grid-input four-grid-col">
                        <div class="tmbYPPJC">
                            <label for="txtLeadContactName" class="f-13 d-block f-bold general-c mb-8">Name</label>
                            <div class="gNdwVfnm">
                                <input name="LeadContactName[]" type="text" id="txtLeadContactName1" class="form-control full" placeholder="John Doe" value="{{ old('LeadContactName') }}"/>
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtLeadContactDesignation" class="f-13 d-block f-bold general-c mb-8">Designation</label>
                            <div class="gNdwVfnm">
                                <input name="LeadContactDesignation[]" type="text" id="txtLeadContactDesignation1" class="form-control full" placeholder="VC" value="{{ old('LeadContactDesignation') }}"/>
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtLeadContactPhone" class="f-13 d-block f-bold general-c mb-8">Phone</label>
                            <div class="gNdwVfnm">
                                <input name="LeadContactPhone[]" type="tel" id="txtLeadContactPhone1" onkeypress="return numeralsOnly(event)" placeholder="1234567890" class="form-control full" maxlength="14" value="{{ old('LeadContactPhone') }}"/>
                            </div>
                        </div>
                        <div class="tmbYPPJC">
                            <label for="txtLeadContactEmail" class="f-13 d-block f-bold general-c mb-8">Email</label>
                            <div class="gNdwVfnm">
                                <input name="LeadContactEmail[]" type="email" id="txtLeadContactEmail1" placeholder="test@gmail.com" class="form-control full" value="{{ old('LeadContactEmail') }}"/>
                            </div>
                        </div>
                    </div>
                    <div class="dltrt_ftrm"  id="TextBoxContainer"></div>
                    <div class="add-more-btn">
                        <button type="button" id="addMoreContact" class="btn small btn_save_action" onclick="AddTextBox()">Add More</button>
                        {{-- <button type="button" id="addMoreContact" class="btn del-btn small btn_save_action ">Delete</button> --}}
                    </div>
                </div>
            </div>            
            <div class="btn-wrap">
                <input type="hidden" id="hdnTotalAdd" name="TotalAdd" value="1" />
                <input type="hidden" id="hdnDuplicateLead" name="AddDuplicateLead" value="0" />
                <button type="button" class="btn btn-btn small close-dialog add_upd_location_close_dialog">Close</button>
                {{-- <button type="submit" name="submitButton" class="btn small btn_save_action" formaction="/add-new-lead" onclick="return PagecheckSaveNewLeadDataFromCall();">Save</button> --}}
                <button type="submit" name="submitButton" class="btn small btn_save_action">Save</button>
                {{-- formaction="/add-new-lead" onclick="return PagecheckSaveNewLeadDataFromCall();" --}}
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_status">
    <div class="dialog-wrapper change_lead_pop">
        <form class="lead-status-pop" id="formChangeLeadStatus" name="formChangeLeadStatus" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Lead Status</p>
                <div class="col-se" style="display:none;">
                    <select name="DDTaskTYpe" id="DDTaskTYpe" class="form-control small">
                        <option value="Phone Call" selected>Phone Call</option>
                    </select>
                    <button type="button" class="close-dialog cancel_lead_status"><i class="iconify" data-icon="material-symbols-light:close"></i></button>
                </div>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead">
                    @foreach($LeadStatusAdd as $data)
                        <div class="ld-col radio-label">
                            <input type="radio" data-date="{{ $data->LeadFollowUp }}" class="red_chk_change" name="lead-radio" id="rdo_{{ $data->LeadStatusID }}" data-attr="{{ $data->LeadStatusID }}" data-name="{{ $data->LeadStatusName }}"/>
                            <span class="radio-dot"></span>
                            <label for="rdo_{{ $data->LeadStatusID }}">{{ $data->LeadStatusName }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="task-wrap-strip hide_date" style="display: none;">
                <div class="task-wrap-dgl">
                    <div class="flex align-center">
                        <small for="txtDateRangeForApply" class="f-14 f-bold">Next Follow-Up Date</small>
                        <input type="text" name="DateRangeForApply" id="txtDateRangeForApply" class="form-control medium date" placeholder="Date" autocomplete="off" value="{{ old('DateRangeForApply') }}"/>
                    </div>
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="subt-wrp">
                    <div class="upper-filter">
                        <small>Note (Minimum 10 letters)</small>
                        <ul class="radio_wrap">  
                            <li class="red">
                                <input type="radio" class="chk_color_name" name="color" id="RodRed" data-cls="red">
                                <div class="in-bx"></div>
                                <span>Red</span>
                            </li>
                            <li class="green">
                                <input type="radio" class="chk_color_name" name="color" id="RodGreen" data-cls="green">
                                <div class="in-bx"></div>
                                <span>Green</span>
                            </li>
                            <li class="blue">
                                <input type="radio" class="chk_color_name" name="color" id="RodBlue" data-cls="blue">
                                <div class="in-bx"></div>
                                <span>Blue</span>
                            </li>
                        </ul>
                    </div>
                    <textarea name="StatusLeadMessage" id="txtLeadMessageStatus" class="form-control" height="63" placeholder="Add a note">{{ old('StatusLeadMessage') }}</textarea>
                    <div class="btn-wrap">
                        <input type="hidden" id="hdnDateValidation" name="DateValidation" value="{{ old('LeadStatusID') }}"/>           
                        <input type="hidden" id="hdnleadID" name="leadID" value="{{ old('leadID', 0) }}" />
                        <input type="hidden" id="hdnLeadStatusID" name="LeadStatusID" value="{{ old('LeadStatusID') }}" />
                        <input type="hidden" id="hdnLeadStatusName" name="LeadStatusName" value="{{ old('LeadStatusName') }}" />
                        <input type="hidden" id="hdnColorName" name="ColorName" value="" />
                        <button type="button" class="close-dialog btn small btn-btn cancel_lead_status">Cancel</button>
                        <button type="submit"  formaction="/upd-lead-status" class="btn small change_lead_status" onclick="return PagecheckUpdateStatus();">Save</a>
                    </div>
                </div>
            </div> 
        </form>
    </div>
</dialog>
<dialog data-model="show_other_owner_lsit">
    <div class="dialog-wrapper">
        <form class="lead-status-pop" action="{{ url('/lead-shift') }}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Owner</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead fzoZiCs" id="BindUserForShifting">
                    @foreach($UserForAdd as $data)
                        <div class="OqIVc-I radio-label-2">
                            <input type="radio" name="RDONewloginID" id="rdobtn{{ $data->loginID }}" class="chkshift" value="{{ $data->loginID }}" data-name="{{ $data->FullName }}" {{ old('RDONewloginID') == $data->loginID ? 'checked' : '' }} />
                            <span class="radio-dot"></span>
                            <div class="inf">
                                <p class="f-14 f-medium general-c lh-18">{{ $data->FullName }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="task-wrap-strip">
                <div class="task-wrap-dgl">
                    <div class="flex">
                        <div class="btm-btn">
                            <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                            <input type="hidden" id="hdnNewleadID" name="NewleadID" value="{{ old('NewleadID', 0) }}" />
                            <input type="hidden" id="hdnNewloginID" name="NewloginID" value="{{ old('NewloginID') }}" />
                            <input type="hidden" id="hdnFullName" name="FullName" value="{{ old('FullName') }}" />
                            <button type="submit" name="submitButton" class="btn small btn_submit_shift" onclick="return PagecheckShiftFromCall();">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_for">
    <div class="dialog-wrapper change_lead_pop">
        <form class="lead-status-pop" id="formChangeLeadFor" name="formChangeLeadFor" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Lead Type</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead">
                    @php
                        $selectedLeadType = old('lead-radio-type'); // previously submitted value
                    @endphp

                    <div class="ld-col radio-label show_type" data-attr="Hot">
                        <input type="radio" class="red_chk_type" name="lead-radio-type" id="rdo_Hot" data-attr="Hot" data-name="Hot"
                               value="Hot" {{ $selectedLeadType === 'Hot' ? 'checked' : '' }}/>
                        <span class="radio-dot"></span>
                        <label for="rdo_Hot">Hot</label>
                    </div>

                    <div class="ld-col radio-label show_type" data-attr="Cold">
                        <input type="radio" class="red_chk_type" name="lead-radio-type" id="rdo_Cold" data-attr="Cold" data-name="Cold"
                               value="Cold" {{ $selectedLeadType === 'Cold' ? 'checked' : '' }}/>
                        <span class="radio-dot"></span>
                        <label for="rdo_Cold">Cold</label>
                    </div>

                    <div class="ld-col radio-label show_type" data-attr="Warm">
                        <input type="radio" class="red_chk_type" name="lead-radio-type" id="rdo_Warm" data-attr="Warm" data-name="Warm"
                               value="Warm" {{ $selectedLeadType === 'Warm' ? 'checked' : '' }}/>
                        <span class="radio-dot"></span>
                        <label for="rdo_Warm">Warm</label>
                    </div>
                </div>
            </div>

            <div class="submt-task-rw">
                <div class="subt-wrp">
                    <div class="btn-wrap">
                        <input type="hidden" id="hdnForleadID" name="ForleadID" value="{{ old('ForleadID', 0) }}" />
                        <input type="hidden" id="hdnLeadFor" name="ForLeadFor" value="{{ old('ForLeadFor') }}" />
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" formaction="/upd-lead-for" class="btn small" onclick="return PagecheckUpdateLeadFor();">Save</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_category">
    <div class="dialog-wrapper change_lead_pop">
        <form class="lead-status-pop" id="formChangeLeadCategory" name="formChangeLeadCategory" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Lead Category</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead">
                    @php
                        $selectedCategoryID = old('lead-radio-cat'); // previously selected category ID
                    @endphp
                    @foreach($LeadCategoryAdd as $data)
                        <div class="ld-col radio-label show_cat" data-attr="{{ $data->LeadCategoryID }}">
                            <input type="radio"
                                   class="red_chk_category"
                                   name="lead-radio-cat"
                                   id="rdo_{{ $data->LeadCategoryID }}"
                                   value="{{ $data->LeadCategoryID }}"
                                   data-attr="{{ $data->LeadCategoryID }}"
                                   data-name="{{ $data->LeadCategoryName }}"
                                   {{ $selectedCategoryID == $data->LeadCategoryID ? 'checked' : '' }} />
                            <span class="radio-dot"></span>
                            <label for="rdo_{{ $data->LeadCategoryID }}">{{ $data->LeadCategoryName }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="subt-wrp">
                    <div class="btn-wrap">       
                        <input type="hidden" id="hdnCategoryleadID" name="CategoryleadID" value="{{ old('CategoryleadID', 0) }}" />
                        <input type="hidden" id="hdnLeadCategoryID" name="NewLeadCategoryID" value="{{ old('NewLeadCategoryID') }}" />
                        <input type="hidden" id="hdnLeadCategoryName" name="LeadCategoryName" value="{{ old('LeadCategoryName') }}" />
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" formaction="/upd-lead-category" class="btn small" onclick="return PagecheckUpdateLeadCategory();">Save</button>
                    </div>
                </div>
            </div> 
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_add_import_excel_pop">
    <div class="dialog-wrapper">
        <form class="lead-status-pop" id="formValidationImportExamples" name="formValidationImportExamples" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Upload Excel Data</p>
                <a href="/OnlineImages/OtherImages/LeadExcelColdCall.xlsx" style="margin-left: auto;color: #000;" title="Download Temlate"><i class="iconify" data-icon="ic:round-download"></i> Lead Excel Sample</a>
            </div>
            <div class="card-body">
                <div class="tmbYPPJC">
                    <label for="DDLeadType" class="f-13 d-block f-bold general-c mb-8">Select Source*</label>
                    <div class="gNdwVfnm">
                        <select role="LeadType" id="DDExcelLeadType" name="ExcelLeadType" class="form-control">
                            <option value="0">Select Source</option>
                            <option value="Call">Call</option>
                            <option value="Email">Email</option>
                            <option value="Campaign">Campaign</option>
                            <option value="LinkedIn">LinkedIn</option>
                            <option value="Referral">Referral</option>
                            <option value="Website">Website</option>
                            <option value="Whats App">Whats App</option>
                            <option value="Other">Other</option>                                
                        </select>
                    </div>
                </div>
                <div class="tmbYPPJC">
                    <label for="DDLeadFor" class="f-13 d-block f-bold general-c mb-8">Select Type*</label>
                    <div class="gNdwVfnm">
                        <select role="LeadFor" id="DDExcelLeadFor" name="ExcelLeadFor" class="form-control">
                            <option value="0">Select Type</option>
                            <option value="Hot">Hot</option>
                            <option value="Warm">Warm</option>
                            <option value="Cold">Cold</option>                               
                        </select>
                    </div>
                </div>
                <div class="tmbYPPJC">
                    <label for="DDAddLeaduser" class="f-13 d-block f-bold general-c mb-8">User*</label>
                    <div class="gNdwVfnm">
                        <select role="loginIDDD" id="ExcelloginIDDD" name="ExcelloginID" aria-controls="User" class="form-control">
                            <option value="">Select User</option>
                            @foreach($UserForAdd as $data)
                                <option value="{{ $data->loginID }}" {{ Session::get('loginID') == $data->loginID ? 'selected' : '' }}>
                                    {{ $data->FullName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="tmbYPPJC">
                    <label for="DDExcelProduct" class="f-13 d-block f-bold general-c mb-8">Select For*</label>
                    <div class="gNdwVfnm">
                        <select role="ExcelProductID" id="DDExcelProduct" name="ExcelProductID" class="form-control">
                            <option value="">Select For</option>
                            @foreach($ProductForAdd as $data)
                                <option value="{{ $data->ProductID }}">{{ $data->ProductName }}</option>     
                            @endforeach
                        </select>
                    </div>
                </div>                        
                <div class="tmbYPPJC">
                    <label for="DDExcelLeadCategory" class="f-13 d-block f-bold general-c mb-8">Select Category*</label>
                    <div class="gNdwVfnm">
                        <select role="LeadCategoryID" id="DDExcelLeadCategory" name="ExcelLeadCategoryID" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($LeadCategoryAdd as $data)
                                <option value="{{ $data->LeadCategoryID }}">{{ $data->LeadCategoryName }}</option>     
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="tmbYPPJC">
                    <label for="DDProject" class="f-13 d-block f-bold general-c mb-8">Select Excel*</label>
                    <div class="gNdwVfnm">
                        <input type="file" name="excel_file" class="form-control" id="fileColdCallData" accept=".csv,.xlsx" required />
                    </div>
                </div>
            </div>
            <div class="task-wrap-strip">
                <div class="task-wrap-dgl">
                    <div class="flex">
                        <div class="btm-btn">
                            <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                            <button type="submit" name="submitExcelButton" class="btn small btn_save_action" formaction="/import-excel-lead" onclick="return PagecheckSaveNewImporrtLeadDataFromCall();">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_other_owner_lsit_bul_shift">
    <div class="dialog-wrapper">
        <div class="lead-status-pop">
            <div class="title-up">
                <p>Change Owner</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead fzoZiCs">
                    @foreach($UserForAdd as $data)
                        <div class="OqIVc-I radio-label-2">
                            <input type="radio" name="h0dm2Nk12" id='rdobtn{{ $data->loginID }}' class='chkshift1' data-attr='{{ $data->loginID }}' data-name='{{ $data->FullName }}' /> <span class="radio-dot"></span>
                            <div class="inf">
                                <p class="f-14 f-medium general-c lh-18">{{ $data->FullName }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <form class="task-wrap-strip" id="formBulkShift" name="formBulkShift" method="post" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="task-wrap-dgl">
                    <div class="flex">
                        <div class="btm-btn">       
                            <input type="hidden" id="hdnBulkLeadShift" name="BulkLeadShift" value="{{ old('BulkLeadShift', 0) }}" />
                            <input type="hidden" id="hdnBulkLeadShiftMSg" name="BulkLeadShiftMSg" value="{{ old('BulkLeadShiftMSg', 0) }}" />
                            <input type="hidden" id="hdnBulkLeadUserID" name="BulkLeadUserID" value="{{ old('BulkLeadUserID') }}" />
                            <input type="hidden" id="hdnBulkLeadUserName" name="BulkLeadUserName" value="{{ old('BulkLeadUserName') }}" />
                            
                            <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                            <button type="submit" formaction="/bulk-lead-shift" class="btn small" onclick="return PagecheckForLeadUpdate();">Save</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</dialog>
<dialog data-model="upd_Lead">
    <div class="dialog-wrapper">
        <form class="model-pop-medium" id="formChangeLeadCategory" name="formChangeLeadCategory" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title">
                <p class="f-16 f-medium general-a change_text">Update Lead<spna class="Lead_id"></spna></p>
                <div class="clo"></div>
            </div>
            <div class="hiNEqgQ">
                <div class="V0fehGJv">                                
                    <div class="tmbYPPJC" style="display: none;">
                        <label for="txtUpdateLeadCompanyName" class="f-13 d-block f-bold general-c mb-8">Company Name</label>
                        <div class="gNdwVfnm">
                            <input type="text" id="txtUpdateLeadCompanyName" class="form-control full" placeholder="Uniform Bucket" name="UpdateLeadCompanyName" value="{{ old('UpdateLeadCompanyName') }}" />
                        </div>
                    </div>
                    <div class="tmbYPPJC">
                        <label for="txtUpdateLeadFullName" class="f-13 d-block f-bold general-c mb-8">Full Name</label>
                        <div class="gNdwVfnm">
                            <input type="text" id="txtUpdateLeadFullName" class="form-control full" placeholder="John Doe" name="UpdateLeadFullName" value="{{ old('UpdateLeadFullName') }}" />
                        </div>
                    </div>
                    <div class="tmbYPPJC">
                        <label for="txtUpdateLeadEmailID" class="f-13 d-block f-bold general-c mb-8">Email ID</label>
                        <div class="gNdwVfnm">
                            <input type="email" id="txtUpdateLeadEmailID" class="form-control full" placeholder="JohnDoen@gmail.com.com" name="UpdateLeadEmailID" value="{{ old('UpdateLeadEmailID') }}" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="btn-wrap">      
                <input type="hidden" id="hdnUpdateleadID" name="UpdateleadID" value="0" />
                <button type="submit" formaction="/upd-lead-deatils" class="btn small" onclick="return PagecheckUpdateLeadData();">Save</a>
                <button type="button" class="btn btn-btn small close-dialog add_upd_location_close_dialog">Close</button>
            </div>
        </form>
    </div>
</dialog>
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
@if(session('fail'))
    <script>
        $(function () {
            var Error_Type = "error";
            var Error_Msg = @json(session('fail'));

            if (Error_Msg !== "") {
                message(Error_Msg, Error_Type);
            }

            var PageType = @json(session('Type'));
            if (PageType !== "") {
                var zIndexCounter = 7;
                let dialogValue = "";

                switch (PageType) {
                    case "Save":
                        dialogValue = "show_lead_add_pop";
                        break;
                    case "Satus":
                        dialogValue = "show_lead_status";
                        break;
                    case "LeadShift":
                        dialogValue = "show_other_owner_lsit";
                        break;
                    case "LeadType":
                        dialogValue = "show_lead_for";
                        break;
                    case "BulkLeadCategory":
                        dialogValue = "show_lead_category";
                        break;
                    case "BulkLeadUpdate":
                        dialogValue = "BulkLeadUpdate";
                        break;
                }

                if (dialogValue !== "") {
                    var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];
                    if (dialog) {
                        zIndexCounter++;
                        $(dialog).css('z-index', zIndexCounter);
                        dialog.show();
                    }
                }
            }
        });
    </script>
@endif
@endsection
@section('script')
<script type="text/javascript">
    $(".chk_color_name").click(function () {
        $('#hdnColorName').val($(this).attr('data-cls'));
    });

    $(function () {
        var queryParams = new URLSearchParams(location.search);
        var todayFilter = queryParams.get("Today");

        if (todayFilter === "Yes") {
            var today = moment().format('YYYY-MM-DD');
            $('#txtAllLeadDateRange').attr('data-start', today);
            $('#txtAllLeadDateRange').attr('data-end', today);
            $('#txtAllLeadDateRange').val(`${today} - ${today}`).change();
            $('#hdnLeadDateStartRange').val(`${today}`).change();
            $('#hdnLeadDateEndRange').val(`${today}`).change();
        }
        // User Data
        $('.chk_user').on('change', function () {
            var ar1 = [];
            $(this).toggleClass('checkmark-a1');

            $(".chk_user:checked").each(function () {
                ar1.push($(this).attr('data-attr'));
            });
            if (ar1.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }
            $('#userHiddenInputs').empty(); // clear old
            ar1.forEach(function (id) {
                $('#userHiddenInputs').append('<input type="hidden" name="User[]" value="' + id + '">');
            });
        });

        // Source Data
        $('.chk_source').on('change', function () {
            var ar1 = [];
            $(".chk_source:checked").each(function () {
                ar1.push($(this).attr('data-attr'));
            });
            if (ar1.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }
            $('#sourceHiddenInputs').empty(); // clear old
            ar1.forEach(function (id) {
                $('#sourceHiddenInputs').append('<input type="hidden" name="Source[]" value="' + id + '">');
            });
        });
        // Type Data
        $('.chk_type').on('change', function () {
            var ar1 = [];
            $(".chk_type:checked").each(function () {
                ar1.push($(this).attr('data-attr'));
            });
            if (ar1.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }
            $('#typeHiddenInputs').empty(); // clear old
            ar1.forEach(function (id) {
                $('#typeHiddenInputs').append('<input type="hidden" name="Type[]" value="' + id + '">');
            });
        });

        //Segment Data
        $('.chk_segment').on('change', function () {
            var selected = [];
            $(".chk_segment:checked").each(function () {
                selected.push($(this).data('attr'));
            });
            if (selected.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }
            // Clear old hidden inputs
            $('#segmentHiddenInputs').empty();
            // Append new hidden inputs
            selected.forEach(function (val) {
                $('#segmentHiddenInputs').append('<input type="hidden" name="Segment[]" value="' + val + '">');
            });
        });

        //Status Data
        $('.chk_status').on('change', function () {
            var selected = [];
            $(".chk_status:checked").each(function () {
                selected.push($(this).data('attr'));
            });
            if (selected.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }
            // Clear old hidden inputs
            $('#statusHiddenInputs').empty();
            // Append new hidden inputs
            selected.forEach(function (val) {
                $('#statusHiddenInputs').append('<input type="hidden" name="Status[]" value="' + val + '">');
            });
        });

        //State Data
        $('.chk_state').on('change', function () {
            var selected = [];

            $(".chk_state:checked").each(function () {
                selected.push($(this).data('attr'));
            });
            if (selected.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }

            // Clear old hidden inputs
            $('#stateHiddenInputs').empty();

            // Append new hidden inputs
            selected.forEach(function (val) {
                $('#stateHiddenInputs').append('<input type="hidden" name="State[]" value="' + val + '">');
            });
        });

        //Category Data
        $('.chk_category').on('change', function () {
            var selected = [];

            $(".chk_category:checked").each(function () {
                selected.push($(this).data('attr'));
            });
            if (selected.length > 0) {
                $(".cancel_now").show();
            } else {
                $(".cancel_now").hide();
            }

            // Clear old hidden inputs
            $('#categoryHiddenInputs').empty();

            // Append new hidden inputs
            selected.forEach(function (val) {
                $('#categoryHiddenInputs').append('<input type="hidden" name="Category[]" value="' + val + '">');
            });
        });

        $(".apply_now").click(function() {
            $('#data_Filter').trigger('click');
        });
        $(".cancel_now").click(function() {
            $(this).siblings('div').empty();
            //$("#userHiddenInputs").empty();
            $('#data_Filter').trigger('click');
        })

        $('.modal1_1').fadeOut(100);
        $('.bind_url').attr("href", "lead-export-to-excel"+location.search);
        $("#PageSize").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#User").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Status").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Segment").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Type").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Source").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#txtAllLeadDateRange").change(function() {
            setTimeout(function() {
                $('#data_Filter').trigger('click');
            }, 300);
        });
        $("#Transferred").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#State").change(function() {
            $('#data_Filter').trigger('click');
        });
        $("#Category").change(function() {
            $('#data_Filter').trigger('click');
        });
        
        AjaxCodeUsingMainJS();

        $('input.btnChcek').on('change', function () {
            if ($(this).is(':checked')) {
                $('.chk_action').prop('checked', true);
                $('.shift_cls').show();
            }
            else {
                $('.chk_action').prop('checked', false);
                $('.shift_cls').hide();
            }
        });

        $('input.chk_action').on('change', function () {
            if ($(this).is(':checked')) {
                $('.shift_cls').show();
            }
            else {
                $('.shift_cls').show();
                $('.btnChcek').prop('checked', false);
            }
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

    function PagecheckSaveNewLeadDataFromCall() {
        var txtPhoneContactUs = document.getElementById("txtLeadMobileNo").value;
        if (!chkValue(document.getElementById("DDLeadType"), 0, "Please select source."))
            return false;
        if (!chkValue(document.getElementById("DDLeadFor"), 0, "Please select type."))
            return false;
        if (!chkValue(document.getElementById("AddLeadStatusID"), 0, "Please select status."))
            return false;
        if (!chkValue(document.getElementById("loginIDDD"), 0, "Please select user."))
            return false;
        if (!chkValue(document.getElementById("DDProject"), 0, "Please select segment."))
            return false;  
        if (!chkValue(document.getElementById("DDLeadCategory"), 0, "Please select category."))
            return false;        
        // if (!req(document.getElementById("txtLeadCompanyName"), "Please enter company name."))
        //     return false;
        // if (!req(document.getElementById("txtLeadFullName"), "Please enter full name."))
        //     return false;
        if (!req(document.getElementById("txtLeadMobileNo"), "Please enter valid mobile no."))
            return false;
        if (txtPhoneContactUs.length < 10) {
            alert("Please enter 10 digits mobile number.");
            document.getElementById("txtLeadMobileNo").focus();
            return false;
        }
        // if (!req(document.getElementById("txtLeadEmailID"), "Please enter email."))
        //     return false;
        // if (!isEmail(document.getElementById("txtLeadEmailID"), "Please enter correct email id."))
        //     return false;
        if (!req(document.getElementById("txtSaveNewDateRangeForApply"), "Please select next follow-up date."))
            return false;
        // if (!req(document.getElementById("txtNoOfUniforms"), "Please enter no. of uniforms."))
        //     return false;
        // if (!chkValue(document.getElementById("StateNameDD"), 0, "Please select state."))
        //     return false;
        // if (!req(document.getElementById("txtFullAddress"), "Please enter full address."))
        //     return false;
        if($('#txtLeadContactName1').val().trim() != "" || $('#txtLeadContactDesignation1').val().trim() != "" || $('#txtLeadContactPhone1').val().trim() != ""){
            var txtPhoneContactUs1 = document.getElementById("txtLeadContactPhone").value;
            if (!req(document.getElementById("txtLeadContactName1"), "Please enter full name."))
                return false;
            if (!req(document.getElementById("txtLeadContactDesignation1"), "Please enter designation."))
                return false;
            if (!req(document.getElementById("txtLeadContactPhone1"), "Please enter valid mobile no."))
                return false;
            if (txtPhoneContactUs1.length < 10) {
                alert("Please enter 10 digits mobile number.");
                document.getElementById("txtLeadContactPhone1").focus();
                return false;
            }
        }
        $('.modal1_1').fadeIn(100);
    }

    var totalRow = 1;
    function GetDynamicTextBox(value, totalRow) {
        return '<div class="tmbYPPJC">' +
                    '<label for="txtLeadContactName" class="f-13 d-block f-bold general-c mb-8">Name</label>' +
                    '<div class="gNdwVfnm">' +
                        '<input name="LeadContactName[]" type="text" id="txtLeadContactName' + totalRow + '" class="form-control full" placeholder="John Doe" value="{{ old('LeadContactName') }}"/>' +
                    '</div>' +
                '</div>' +
                '<div class="tmbYPPJC">' +
                    '<label for="txtLeadContactDesignation" class="f-13 d-block f-bold general-c mb-8">Designation</label>' +
                ' <div class="gNdwVfnm">' +
                        '<input name="LeadContactDesignation[]" type="text" id="txtLeadContactDesignation' + totalRow + '" class="form-control full" placeholder="VC" value="{{ old('LeadContactDesignation') }}"/>' +
                    '</div>' +
                '</div>' +
                '<div class="tmbYPPJC">' +
                    '<label for="txtLeadContactPhone" class="f-13 d-block f-bold general-c mb-8">Phone</label>' +
                    '<div class="gNdwVfnm">' +
                        '<input name="LeadContactPhone[]" type="tel" id="txtLeadContactPhone' + totalRow + '" onkeypress="return numeralsOnly(event)" placeholder="1234567890" class="form-control full" maxlength="14" value="{{ old('LeadContactPhone') }}"/>' +
                    '</div>' +
                '</div>' +
                '<div class="tmbYPPJC">' +
                    '<label for="txtLeadContactEmail" class="f-13 d-block f-bold general-c mb-8">Email</label>' +
                    '<div class="gNdwVfnm">' +
                        '<input name="LeadContactEmail[]" type="email" id="txtLeadContactEmail' + totalRow + '" placeholder="test@gmail.com" class="form-control full" value="{{ old('LeadContactEmail') }}"/>' +
                    '</div>' +
                    '<button type="button" class="btn del-btn small abcXYZ del-newbtn">Delete</button>' +
                '</div>';
    }

    function AddTextBox() {
        var txtPhoneContactUs1 = document.getElementById("txtLeadContactPhone"+totalRow+"").value;
        var txtLeadContactEmail = document.getElementById("txtLeadContactEmail"+totalRow+"").value;
        if (!req(document.getElementById("txtLeadContactName"+totalRow+""), "Please enter full name."))
            return false;
        if (!req(document.getElementById("txtLeadContactDesignation"+totalRow+""), "Please enter designation."))
            return false;
        if (!req(document.getElementById("txtLeadContactPhone"+totalRow+""), "Please enter valid mobile no."))
            return false;
        if (txtPhoneContactUs1.length < 10) {
            alert("Please enter 10 digits mobile number.");
            document.getElementById("txtLeadContactPhone"+totalRow+"").focus();
            return false;
        }
        if (txtLeadContactEmail.length > 0) {
            if (!isEmail(document.getElementById("txtLeadContactEmail"+totalRow+""), "Please enter correct email id."))
                return false;
        }
        totalRow = totalRow + 1;
        //$('.abcXYZ').hide();
        var div = document.createElement('DIV');
        div.className = 'grid-input four-grid-col';
        div.innerHTML = GetDynamicTextBox("", totalRow);
        document.getElementById("TextBoxContainer").appendChild(div);
        JoinDate();
    }

    $('.dltrt_ftrm').on('click', '.abcXYZ', function () {
        $(this).parents('.tmbYPPJC').parent('div').prev('div').find('.abcXYZ').show();
        $(this).parents('.tmbYPPJC').parent('div').remove();
        totalRow = totalRow - 1;

    });
    
    function PagecheckSaveNewImporrtLeadDataFromCall() {
        if (!chkValue(document.getElementById("DDExcelLeadType"), 0, "Please select source."))
            return false;
        if (!chkValue(document.getElementById("DDExcelLeadFor"), 0, "Please select type."))
            return false;
        if (!chkValue(document.getElementById("ExcelloginIDDD"), 0, "Please select user."))
            return false;
        if (!chkValue(document.getElementById("DDExcelProduct"), 0, "Please select project."))
            return false;  
        if (!chkValue(document.getElementById("DDExcelLeadCategory"), 0, "Please select category."))
            return false;        
        if (!req(document.getElementById("fileColdCallData"), "Please upload excel."))
        return false;
        $('.modal1_1').fadeIn(100);
    }

    $('input.red_chk_change[type=radio]').change(function () {
        var ShowDate = $(this).attr("data-date");
        if(ShowDate == "1"){
            $('.hide_date').show();
            $('#hdnDateValidation').val('1');
        }else{
            $('.hide_date').hide();
            $('#hdnDateValidation').val('0');
        }
    });
    
    $(".status_show_for_change").click(function () {
        $('.red_chk_change[data-attr="'+$(this).attr('data-attr')+'"]').prop('checked', true);
        $('.hide_date').show();
        $('#hdnDateValidation').val('1');
        $('.red_chk_change[data-attr="'+$(this).attr('data-attr')+'"]').trigger('click');
        $('#hdnleadID').val($(this).attr('data-leadID'));
    });
    
    $(".red_chk_change").click(function () {
        $('#hdnLeadStatusID').val($(this).attr('data-attr'));
        $('#hdnLeadStatusName').val($(this).attr('data-name'));
    });

    $(".show_other_user_lsit").click(function () {
        $('#hdnNewleadID').val($(this).attr('data-attr'));
    });
    
    $(".chkshift").click(function () {
        $('#hdnNewloginID').val($(this).attr('value'));
        $('#hdnFullName').val($(this).attr('data-name'));
    });

    //hdnleadID hdnLeadStatusID   hdnDateValidation
    function PagecheckUpdateStatus() {
        const leadID = document.getElementById('hdnleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        const LeadStatusID = document.getElementById('hdnLeadStatusID').value;
        if (!LeadStatusID) {
            alert("Please select a status.");
            return false;
        }
        if($('#hdnDateValidation').val() == "1"){            
            if (!req(document.getElementById("txtDateRangeForApply"), "Please select date."))
            return false;
        }
        if (!req(document.getElementById("txtLeadMessageStatus"), "Please enter reamrks."))
            return false;
        $('.modal1_1').fadeIn(100);
    }

    function PagecheckShiftFromCall() {
        // Example validation: ensure user is selected
        const loginID = document.getElementById('hdnNewloginID').value;
        if (!loginID) {
            alert("Please select a user.");
            return false;
        }

        const leadID = document.getElementById('hdnNewleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        // ✅ All good
        return true;
        $('.modal1_1').fadeIn(100);
    }

    $(".type_show_for_change").click(function () {
        $('.show_type').show();
        $('.show_type[data-attr="' + $(this).attr('data-for') + '"]').hide();
        $('#hdnForleadID').val($(this).attr('data-leadID'));
    });

    $(".red_chk_type").click(function () {
        $('#hdnLeadFor').val($(this).attr('data-attr'));
    });

    function PagecheckUpdateLeadFor() {
        const leadID = document.getElementById('hdnForleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        const LeadStatusID = document.getElementById('hdnLeadFor').value;
        if (!LeadStatusID) {
            alert("Please select a type.");
            return false;
        }
        // ✅ All good
        return true;
        $('.modal1_1').fadeIn(100);
    }

    $(".category_show_for_change").click(function () {
        $('.show_cat').show();
        $('.show_cat[data-attr="' + $(this).attr('data-cat') + '"]').hide();
        $('#hdnCategoryleadID').val($(this).attr('data-leadID'));
    });

    $(".red_chk_category").click(function () {
        $('#hdnLeadCategoryID').val($(this).attr('data-attr'));
        $('#hdnLeadCategoryName').val($(this).attr('data-name'));
    });

    function PagecheckUpdateLeadCategory() {
        const leadID = document.getElementById('hdnCategoryleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        const LeadStatusID = document.getElementById('hdnLeadCategoryID').value;
        if (!LeadStatusID) {
            alert("Please select a category.");
            return false;
        }
        // ✅ All good
        return true;
        $('.modal1_1').fadeIn(100);
    }
</script>
<script type="text/javascript">
    function PagecheckForLeadUpdate() {
        var ar = new Array();
        var ar1 = new Array();
        $('input.chk_action[type=checkbox]').each(function () {
            if (this.checked) {
                ar.push($(this).attr('data-attr'));
                ar1.push($(this).attr('data-Msg'));
            }
        });
        if (ar.toString() == "") {
            alert("Please check lead for shift");
            return false;
        }
        else {
            $('#hdnBulkLeadShift').val(ar.toString());
            $('#hdnBulkLeadShiftMSg').val(ar1.toString());
        }
        $('input.chkshift1[type=radio]').each(function () {
            if (this.checked) {
                $('#hdnBulkLeadUserID').val($(this).attr('data-attr'));
                $('#hdnBulkLeadUserName').val($(this).attr('data-name'));
            }
        });
        if ($('#hdnBulkLeadUserID').val() == "") {
            alert("Please select user for shifting");
            return false;
        }
        console.loginID($('#hdnBulkLeadUserID').val());
        return false;
        $('.modal1_1').fadeIn(100);
    }

    function PagecheckForLeadDelete() {
        var selectedLeads = [];
        var deleteMsgs = [];

        $('input.chk_action[type=checkbox]').each(function () {
            if (this.checked) {
                selectedLeads.push($(this).attr('data-attr'));
                deleteMsgs.push($(this).attr('data-Msg'));
            }
        });
        if (selectedLeads.length === 0) {
            alert("Please select at least one lead to delete.");
            return false;
        }

        $('#hdnBulkLeadDelete').val(selectedLeads.join(','));
        $('#hdnBulkLeadDeleteMSg').val(deleteMsgs.join(','));

        // Optional confirmation before deletion
        if (confirm("Are you sure you want to delete the selected leads?")) {
            $('#formValidationDelete').submit();
            $('.modal1_1').fadeIn(100);
        }
        return false; // prevent default button behavior
    }

    function PagecheckUpdateLeadData() {
        // 
        //var txtPhoneContactUs = document.getElementById("txtLeadMobileNo").value;      
        // if (!req(document.getElementById("txtLeadCompanyName"), "Please enter company name."))
        //     return false;
        if (!req(document.getElementById("txtUpdateLeadFullName"), "Please enter full name."))
            return false;
        if (!req(document.getElementById("txtUpdateLeadEmailID"), "Please enter email."))
            return false;
        if (!isEmail(document.getElementById("txtUpdateLeadEmailID"), "Please enter correct email id."))
            return false;
        $('.modal1_1').fadeIn(100);
    }

    $(".Update_user_quick_action").click(function () {
        $('#hdnUpdateleadID').val($(this).attr('data-attr'));
        $('#txtUpdateLeadCompanyName').val($(this).attr('data-company'));
        $('#txtUpdateLeadFullName').val($(this).attr('data-name'));
        $('#txtUpdateLeadEmailID').val($(this).attr('data-email'));
    });
  

   $('.input_wrap').on('click', function (e) {
        e.stopPropagation();
        $('.dropdown__wrap').removeClass('active');
        $(this).siblings('.dropdown__wrap').addClass("active");
    });

    $('.input_wrap input').on('input', function () {
        const searchVal = $(this).val().toLowerCase();
        const $dropdown = $(this).closest('.selectCat').find('.dropdown_menu li');

        $dropdown.each(function () {
            const text = $(this).find('span').text().toLowerCase();
            if (text.includes(searchVal)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.selectCat').length) {
            $('.dropdown__wrap').removeClass('active');
        }
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var LeadStatus = $('#hdnLeadStatusID').val();
        if (LeadStatus != "") {
            $('.red_chk_change[data-attr="'+LeadStatus+'"]').prop('checked', true);
            $('.hide_date').show();
        }
    });

    $(".btn_save_action1").click(function () {
        $('#hdnDuplicateLead').val(1);
    });

    $(".btn_no1").click(function () {
        $('#hdnDuplicateLead').val(0);
    });

    $(document).ready(function () {
        $("#addLeadForm").on("submit", function (e) {

            var txtPhoneContactUs = document.getElementById("txtLeadMobileNo").value;
            if (!chkValue(document.getElementById("DDLeadType"), 0, "Please select source."))
                return false;
            if (!chkValue(document.getElementById("DDLeadFor"), 0, "Please select type."))
                return false;
            if (!chkValue(document.getElementById("AddLeadStatusID"), 0, "Please select status."))
                return false;
            if (!chkValue(document.getElementById("loginIDDD"), 0, "Please select user."))
                return false;
            if (!chkValue(document.getElementById("DDProject"), 0, "Please select segment."))
                return false;  
            if (!chkValue(document.getElementById("DDLeadCategory"), 0, "Please select category."))
                return false;        
            // if (!req(document.getElementById("txtLeadCompanyName"), "Please enter company name."))
            //     return false;
            // if (!req(document.getElementById("txtLeadFullName"), "Please enter full name."))
            //     return false;
            if (!req(document.getElementById("txtLeadMobileNo"), "Please enter valid mobile no."))
                return false;
            if (txtPhoneContactUs.length < 10) {
                alert("Please enter 10 digits mobile number.");
                document.getElementById("txtLeadMobileNo").focus();
                return false;
            }
            // if (!req(document.getElementById("txtLeadEmailID"), "Please enter email."))
            //     return false;
            // if (!isEmail(document.getElementById("txtLeadEmailID"), "Please enter correct email id."))
            //     return false;
            if (!req(document.getElementById("txtSaveNewDateRangeForApply"), "Please select next follow-up date."))
                return false;
            // if (!req(document.getElementById("txtNoOfUniforms"), "Please enter no. of uniforms."))
            //     return false;
            // if (!chkValue(document.getElementById("StateNameDD"), 0, "Please select state."))
            //     return false;
            // if (!req(document.getElementById("txtFullAddress"), "Please enter full address."))
            //     return false;
            if($('#txtLeadContactName1').val().trim() != "" || $('#txtLeadContactDesignation1').val().trim() != "" || $('#txtLeadContactPhone1').val().trim() != ""){
                var txtPhoneContactUs1 = document.getElementById("txtLeadContactPhone1").value;
                if (!req(document.getElementById("txtLeadContactName1"), "Please enter full name."))
                    return false;
                if (!req(document.getElementById("txtLeadContactDesignation1"), "Please enter designation."))
                    return false;
                if (!req(document.getElementById("txtLeadContactPhone1"), "Please enter valid mobile no."))
                    return false;
                if (txtPhoneContactUs1.length < 10) {
                    alert("Please enter 10 digits mobile number.");
                    document.getElementById("txtLeadContactPhone1").focus();
                    return false;
                }
            }
            $('.modal1_1').fadeIn(100);

            e.preventDefault(); // stop normal form submit

            let form = $(this)[0];
            let formData = new FormData(form);
            console.log(formData);
            $.ajax({
                url: "/add-new-lead",
                type: "POST",
                data: formData,
                processData: false, // don't convert FormData to string
                contentType: false, // let browser set content type                
                success: function (response) {
                    $('.modal1_1').fadeOut(100);
                    var Error_Type = "success";
                    var Error_Msg = "Lead added successfully!";
                    if (Error_Msg !== "") {
                        message(Error_Msg, Error_Type);
                    }
                    setTimeout(function () {
                        window.location.href = '/manage-leads-enquiry';
                    }, 1000);
                },
                error: function (xhr) {                    
                    $('.modal1_1').fadeOut(100);

                    if (xhr.status === 422) {
                        // Laravel validation error
                        let errors = xhr.responseJSON.errors || {};
                        let errorText = "";
                        $.each(errors, function (key, value) {
                            errorText += value[0] + "\n";
                        });
                        //alert("Validation failed:\n" + errorText);
                        var Error_Type = "error";
                        var Error_Msg = errorText;
                        if (Error_Msg !== "") {
                            message(Error_Msg, Error_Type);
                        }                        
                        if (Error_Msg.includes("lead already exists in") || Error_Msg.includes("Lead already exists with same details.")) {
                            $('.show_exits').show();

                        }else{
                            $('.show_exits').hide();
                        }
                        $('.text_Msg').text(Error_Msg);

                    } else if (xhr.status === 401) {
                        var Error_Type = "error";
                        var Error_Msg = xhr.responseJSON.message;
                        // if (Error_Msg !== "") {
                        //     message(Error_Msg, Error_Type);
                        // }
                        // if (Error_Msg.includes("lead already exists in") || Error_Msg.includes("Lead already exists with same details.")) {
                        //     $('.main_dialog').css("display" ,"flex");
                        //     $('.lead-wrapper').css("overflow-y" ,"hidden");
                        //     $('#hdnDuplicateLead').val(1);

                        // }else{
                        //     $('.main_dialog').hide();
                        //     $('.lead-wrapper').css("overflow-y" ,"auto");
                        //     $('#hdnDuplicateLead').val(0);
                        // }
                        if (Error_Msg !== "") {                       
                            if (Error_Msg.includes("lead already exists in") || Error_Msg.includes("Lead already exists with same details.")) {
                                $('.main_dialog').css("display" ,"flex");
                                $('.lead-wrapper').css("overflow-y" ,"hidden");
                                $('#hdnDuplicateLead').val(1);

                            }else{
                                $('.main_dialog').hide();
                                $('.lead-wrapper').css("overflow-y" ,"auto");
                                $('#hdnDuplicateLead').val(0);
                                message(Error_Msg, Error_Type);
                            }
                            $('.text_Msg').text(Error_Msg);
                         }
                        $('.text_Msg').text(Error_Msg);

                    } else {
                        var Error_Type = "error";
                        var Error_Msg = "An error occurred. Please try again.";
                        if (Error_Msg !== "") {
                            message(Error_Msg, Error_Type);
                        }
                    }
                }
            });
        });
    });
</script>
@endsection