@extends('layout.master')
@section('content')
@php $role = session('RoleID'); @endphp
<div class="lwuloa">Actvity Logs</div>
<div class="manage-leads-sec msgllv">
    <div class="filter-wrap">
        {{-- <form class="colA activity_logs" enctype="multipart/form-data" method="get">
            <div class="col flex-100"><h6 class="mb-10">Lead Listing</h6></div>
            <div class="col"> 
                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-control small">
                    <option value="25" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50</option>
                    <option value="75" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75</option>
                    <option value="100" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100</option>                           
                </select>             
            </div>
            @if (Session::get('RoleID') == 1 || Session::get('RoleID') == 2 || Session::get('RoleID') == 3 || Session::get('RoleID') == 4)
                <div class="col">
                    <select role="User" id="User" name="User" aria-controls="User" class="form-control small">
                        <option value="">Executive</option>
                        @foreach($UserData as $data)
                            @if (isset($_GET['User']) && $_GET['User'] == $data->loginID)
                                <option value="{{ $data->loginID }}" selected>{{ $data->FullName }}</option>
                            @else 
                                <option value="{{ $data->loginID }}">{{ $data->FullName }}</option>                                
                            @endif
                        @endforeach
                    </select>
                </div> 
            @endif
            <div class="col">
                <select role="Product" id="Product" name="Product" aria-controls="Product" class="form-control small">
                    <option value="">Segment</option>
                    @foreach($ProductData as $data)
                        @if (isset($_GET['Product']) && $_GET['Product'] == $data->ProductID)
                            <option value="{{ $data->ProductID }}" selected>{{ $data->ProductName }}</option>
                        @else 
                            <option value="{{ $data->ProductID }}">{{ $data->ProductName }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select role="Source" id="Source" name="Source" aria-controls="Source" class="form-control small">
                    <option value="">Source</option>
                    @foreach($SourceData as $data)
                        @if (isset($_GET['Source']) && $_GET['Source'] == $data->LeadTypeID)
                            <option value="{{ $data->LeadTypeID }}" selected>{{ $data->LeadTypeName }}</option>
                        @else 
                            <option value="{{ $data->LeadTypeID }}">{{ $data->LeadTypeName }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select role="Type" id="Type" name="Type" aria-controls="Type" class="form-control small">
                    <option value="">Type</option>
                    @foreach($TypeData as $data)
                        @if (isset($_GET['Type']) && $_GET['Type'] == $data->LeadFor)
                            <option value="{{ $data->LeadFor }}" selected>{{ $data->LeadFor }}</option>
                        @else 
                            <option value="{{ $data->LeadFor }}">{{ $data->LeadFor }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select role="Status" id="Status" name="Status" aria-controls="Status" class="form-control small">
                    <option value="">Status</option>
                    @foreach($LeadStatusData as $data)
                        @if (isset($_GET['Status']) && $_GET['Status'] == $data->LeadStatusID)
                            <option value="{{ $data->LeadStatusID }}" selected>{{ $data->LeadStatusName }}</option>
                        @else 
                            <option value="{{ $data->LeadStatusID }}">{{ $data->LeadStatusName }}</option>                                
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select role="SearchBy" id="SearchBy" name="SearchBy" aria-controls="SearchBy" class="form-control small">
                    <option value="">Search By</option>
                    <option value="Create_By" {{ isset($_GET['SearchBy']) && $_GET['SearchBy'] == "Create_By" ? 'selected' : '' }}>Create By</option>
                    <option value="Update_By" {{ isset($_GET['SearchBy']) && $_GET['SearchBy'] == "Update_By" ? 'selected' : '' }}>Update By</option>
                </select>
            </div>
            <div class="col flex-15">
                <input type="text" id="txtAllLeadDateRange" data-start="" data-end="" class="form-control small date-range full" placeholder="All time" />
                <input hidden id="hdnLeadDateStartRange" name="Start" value=""/>
                <input hidden id="hdnLeadDateEndRange" name="End" value=""/>
            </div>
            <div class="col">
                <input type="search" id="txtSearchKeyword" name="search" class="form-control small search autosuggest" placeholder="Search Keyword" value="{{ old('search', request()->get('search')) }}" />
                <button id="data_Filter" class="dt-button create-new btn btn-primary" style="float:left;width:100px;margin-right:10px; display: none;">Search</button>
            </div>
        </form> --}}
        <form class="colA lead_colA" enctype="multipart/form-data" method="get">
            <div class="col flex-100"><h6 class="mb-10">Lead Listing</h6></div>
            <div class="col"> 
                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-control small">
                    <option value="30" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 30 ? 'selected' : '' }}>30</option>
                    <option value="60" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 60 ? 'selected' : '' }}>60</option>
                    <option value="90" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 90 ? 'selected' : '' }}>90</option>
                    <option value="120" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 120 ? 'selected' : '' }}>120</option>                           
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
            <div class="col">
                <select role="SearchBy" id="SearchBy" name="SearchBy" aria-controls="SearchBy" class="form-control small">
                    <option value="">Search By</option>
                    <option value="Create_By" {{ isset($_GET['SearchBy']) && $_GET['SearchBy'] == "Create_By" ? 'selected' : '' }}>Create By</option>
                    <option value="Update_By" {{ isset($_GET['SearchBy']) && $_GET['SearchBy'] == "Update_By" ? 'selected' : '' }}>Update By</option>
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
        <div class="colB reset_data" style="margin-left:5px;">
            <a href="/activity-logs" class="btn small btn-btn-btn">Reset</a>
        </div>
    </div>
</div>
<div class="main-wrap height_wrap">
    <div class="team-lead-table-wrap mb-25" style="background: none;">
        <div class="card card-body">
            <div class="acticity-log-grid-wrap" id="BindData">
                @foreach($LeadData as $data)
                    <div class="col-md-c border-card">
                        <p class="oDPDzclx">{{ $data->LeadFullName }}({{ $data->LeadUniqueID }})</p>
                        <p class="TFqGTS_D">{!! $data->Lead_Remarks !!}</p>
                        <p class="TFqGTS_D">{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}</p>
                        @if (isset($_GET['SearchBy']) && $_GET['SearchBy'] == "Create_By")
                            <p class="TFqGTS_D">Created On {{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y h:i A') }}</p>
                        @endif
                        <div class="S28y4u6l">
                            <p class="{{ $data->status->LeadStatusClass }}" style='background: #fff;'>{{ $data->status->LeadStatusName }}</p>
                            <p class="voQN2paT"><i class="iconify" data-icon="iconoir:user"></i>{{ $data->assignedUser->FullName }}</p>
                        </div>
                        <div class="GvlScBd1 show_user_quick_action"><a href="javascript:void(0)" class="btn btn-btn-btn small" data-dialog="jweuz{{ $data->LeadID }}">View</a></div>
                        <div class="tjwek">
                            <i class="iconify" data-icon="ic:outline-info"></i>
                            <div class="tjwek-pop">
                                <div class="erp-fgt">
                                    <a href="javascript:void(0)" class="black f-14 inline-flex align-center lh-20 f-bold mb-10 aqMEp58">{{ $data->LeadFullName }}</a>
                                    <a href="tel:{{ $data->LeadMobileNo }}" class="inline-flex align-center f-13 lh-20 general-b"><i class="iconify" data-icon="fluent:phone-32-regular"></i>+91{{ $data->LeadMobileNo }}</a>
                                    @if ($data->LeadEmailID != "")
                                        <a href="mailto:{{ $data->LeadEmailID }}" class="inline-flex align-center f-13 lh-20 general-b"><i class="iconify" data-icon="material-symbols:mail-outline"></i>{{ $data->LeadEmailID }}</a>
                                    @endif
                                </div>
                                <ul class="aladj">
                                    <li>
                                        <b>Status:</b>
                                        <p class="{{ $data->status->LeadStatusClass }}" style='background: #fff;'>{{ $data->status->LeadStatusName }}</p>
                                    </li>
                                    <li>
                                        <b>Product:</b>
                                        <p>{{ $data->product->ProductName }}</p>
                                    </li>
                                    <li>
                                        <b>Source:</b>
                                        <p>{{ $data->leadtype->LeadTypeName }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <dialog data-model="jweuz{{ $data->LeadID }}">
                            <div class="dialog-wrapper">
                                <div class="model-pop-large">
                                    <div class="usvqm flex align-center">
                                        <p class="f-16 black f-bold">Task Activity For Lead - <span class="lead_id_fornew">{{ $data->LeadUniqueID }}</span></p>
                                        <div class="xyufk ml-auto flex align-center">
                                            <a href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}"><i style="font-size: 32px;" class="iconify" data-icon="ph:eye"></i></a> 
                                            <button type="button" class="close-dialog"><i style="font-size: 32px;" class="iconify" data-icon="material-symbols-light:close"></i></button>
                                            {{-- Quick View --}}
                                        </div>
                                    </div>
                                    <div class="flex gukqp">
                                        <div class="puzsr">
                                            <div class="bjbet">
                                                <p class="f-16 f-bold black bind_name"></p>
                                                <ul>
                                                    <li><a href="javascript:void(0)" class="inline-flex align-center f-14 lh-20 general-b bind_phone">{{ $data->LeadMobileNo }}</a></li>
                                                    @if ($data->LeadEmailID != "")
                                                        <li><a href="javascript:void(0)" class="inline-flex align-center f-14 lh-20 general-b bind_email">{{ $data->LeadEmailID }}</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            <div class="olpfz">
                                                <div class="xrdja">
                                                    <span>Remarks</span>
                                                    <p  class="remarks">{!! $data->Lead_Remarks !!}</p>
                                                </div>
                                                @if ($data->FollowUp != "") 
                                                    <div class="xrdja"><span>Next Follow Up Date</span><p class="reminder">{{ \Carbon\Carbon::parse($data->FollowUp)->format('d M Y') }}</div>
                                                @endif
                                                <div class="xrdja"><span>Status</span><p class="status_name">{{ $data->status->LeadStatusName }}</p></div>
                                                <div class="xrdja"><span>Segment</span><p class="project_name">{{ $data->product->ProductName }}</p></div>
                                                <div class="xrdja"><span>Source</span><p class="source_owner">{{ $data->leadtype->LeadTypeName }}</p></div>
                                                <div class="xrdja"><span>Assigned to</span><p class="owner_name">{{ $data->assignedUser->FullName }}</p></div>
                                            </div>
                                        </div>
                                        <div class="puzsr">
                                            <div class="ttl-kjssoi">
                                                <p class="f-medium general-d upalj">Notes</p>
                                            </div>
                                            <div class="lead-history-list" id="BindHistrioy">
                                                @foreach ($data->history as $item)
                                                    <div class="lead-his">
                                                        @if ($item->LeadHistoryStatus == "Added")
                                                            <i class="iconify" data-icon="ic:baseline-plus"></i>
                                                        @elseif ($item->LeadHistoryStatus == "Lead Status Update")
                                                            <i class="iconify" data-icon="guidance:time"></i>
                                                        @elseif ($item->LeadHistoryStatus == "Lead Shift")
                                                            <i class="iconify" data-icon="lineicons:shift-right"></i>
                                                        @elseif ($item->LeadHistoryStatus == "Contact Details")
                                                            <i class="iconify" data-icon="lineicons:phone"></i>
                                                        @elseif ($item->LeadHistoryStatus == "Lead Update")
                                                            <i class="iconify" data-icon="material-symbols:leaderboard-outline"></i>
                                                        @elseif ($item->LeadHistoryStatus == "Lead Profile Update")
                                                            <i class="iconify" data-icon="solar:user-id-line-duotone"></i>
                                                        @else
                                                            <i class="iconify" data-icon="ion:document-outline"></i>    
                                                        @endif                                                
                                                        <div class="inf">
                                                            {{-- //LeadHistoryStatus --}}
                                                            <p class="medium general-c VnvZQ2g">{{ $item->LeadHistoryStatus }}</p>
                                                            <p class="general-d">{{ $item->LeadHistoryAction }}</p>
                                                            @if ($item->LeadHistoryMessage != "")    
                                                                <p class='general-d'><b>Remark:</b> {!! $item->LeadHistoryMessage !!}</p>
                                                            @endif
                                                            <p class="general-d mJomifU"><span>{{ $item->CreatedBy }}</span> | {{ \Carbon\Carbon::parse($item->CreatedOn)->format('d M Y h:i A') }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </dialog>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="pagination_wrap mt-10">
            {{$LeadData->appends(request()->query())->links('pagination::bootstrap-5') }}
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
<script type="text/javascript">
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
@endsection