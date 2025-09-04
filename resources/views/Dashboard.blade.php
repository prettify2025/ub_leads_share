@extends('layout.master')
@section('content')
@php
use Carbon\Carbon;
@endphp
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.css" integrity="sha512-pmAAV1X4Nh5jA9m+jcvwJXFQvCBi3T17aZ1KWkqXr7g/O2YMvO8rfaa5ETWDuBvRq6fbDjlw4jHL44jNTScaKg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="/assets/css/fancybox.css" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<div class="main-wrap">
    <div class="ceziga flex space-between">
        <h4>Dashboard</h4>
    </div>
    <div class="ceziga flex space-between">
        <div class="xrwetc ml-auto">
            <div class="tab-nav no-border">
                <button type="button" class="nav-li-tb tab_1 active" onclick="showtab('lead','today');count('.count-tab3');">Today Lead</button>
                <button type="button" class="nav-li-tb tab_2" onclick="showtab('lead','all'); count('.count-tab4');">Total Lead</button>
            </div>
        </div>
    </div>
    <div class="dashboard-secA flex card mt-15 mb-15" data-lead="today">
        <a class="col" href="/manage-leads-enquiry?Today=Yes&All=Yes">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalTodayLeads) ? $TotalTodayLeads: 0 }}'>{{ isset($TotalTodayLeads) ? $TotalTodayLeads: 0 }}</h5>
                <p class="gray">Today Fresh Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="solar:chart-outline"></i></div>
        </a>
        <a class="col" href="/manage-leads-enquiry?Today=Yes&Status[]=1" style="display: none;">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalTodayFressLeads) ? $TotalTodayFressLeads: 0 }}'>{{ isset($TotalTodayFressLeads) ? $TotalTodayFressLeads: 0 }}</h5>
                <p class="gray">Today Fresh Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="charm:tick"></i></div>
        </a>
        <a class="col" href="/manage-leads-enquiry?Today=Yes">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($upcomingLeads) ? $upcomingLeads->count() : 0 }}'>{{ isset($upcomingLeads) ? $upcomingLeads->count() : 0 }}</h5>
                <p class="gray">Today’s Follow-up</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="charm:tick"></i></div>
        </a>
        {{-- <a class="col" href="/manage-leads-enquiry?Today=Yes&Status[]=3">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalTodayMeetingSLeads) ? $TotalTodayMeetingSLeads: 0 }}'>{{ isset($TotalTodayMeetingSLeads) ? $TotalTodayMeetingSLeads: 0 }}</h5>
                <p class="gray">Total Overdue Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="iconamoon:flag-fill"></i></div>
        </a> --}}
        <a class="col" href="/manage-leads-enquiry?Today=Overdue">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($overdueLeadsConut) ? $overdueLeadsConut->count() : 0 }}'>{{ isset($overdueLeadsConut) ? $overdueLeadsConut->count() : 0 }}</h5>
                <p class="gray">Total Overdue Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="iconamoon:flag-fill"></i></div>
        </a>
        <a class="col" href="/manage-leads-enquiry?Today=Yes&Status[]=7&Convert=Yes">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalTodayFollowupLeads) ? $TotalTodayFollowupLeads: 0 }}'>{{ isset($TotalTodayFollowupLeads) ? $TotalTodayFollowupLeads: 0 }}</h5>
                <p class="gray">Today Converted</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="bi:phone"></i></div>
        </a>
    </div>
    <div class="dashboard-secA flex card mt-15 mb-15" data-lead="all" style="display:none;">
        <a class="col" href="/manage-leads-enquiry">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalLeads) ? $TotalLeads: 0 }}'>{{ isset($TotalLeads) ? $TotalLeads: 0 }}</h5>
                <p class="gray">Total Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="solar:chart-outline"></i></div>
        </a>
        <a class="col" href="/manage-leads-enquiry?Status[]=1">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalFressLeads) ? $TotalFressLeads: 0 }}'>{{ isset($TotalFressLeads) ? $TotalFressLeads: 0 }}</h5>
                <p class="gray">Total Fresh Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="charm:tick"></i></div>
        </a>
        {{-- <a class="col" href="/manage-leads-enquiry?Status=3">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalMeetingSLeads) ? $TotalMeetingSLeads: 0 }}'>{{ isset($TotalMeetingSLeads) ? $TotalMeetingSLeads: 0 }}</h5>
                <p class="gray">Total Proposal Sent</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="iconamoon:flag-fill"></i></div>
        </a> --}}
        <a class="col" href="/manage-leads-enquiry?Today=Overdue">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($overdueLeadsConut) ? $overdueLeadsConut->count() : 0 }}'>{{ isset($overdueLeadsConut) ? $overdueLeadsConut->count() : 0 }}</h5>
                <p class="gray">Total Overdue Lead</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="iconamoon:flag-fill"></i></div>
        </a>
        <a class="col" href="/manage-leads-enquiry?Status[]=7">
            <div class="inf">
                <h5 class='count count-tab3' data-count='{{ isset($TotalFollowupLeads) ? $TotalFollowupLeads: 0 }}'>{{ isset($TotalFollowupLeads) ? $TotalFollowupLeads: 0 }}</h5>
                <p class="gray">Total Converted</p>
            </div>
            <div class="ico"><i class="iconify" data-icon="bi:phone"></i></div>
        </a>
    </div>
    <div class="evqniy mb-15">
        <div class="flex" style="flex-wrap: nowrap; gap: 20px;">
            <div class="colA card">
                <div class="xnwkep card-body">
                    <div class="fmrmga flex">
                        <p class="f-bold black followupText">Today Follow Ups</p>
                        <div class="gshwjm">
                             @if (Session::get('RoleID') == 1 || Session::get('RoleID') == 2 || Session::get('RoleID') == 3 || Session::get('RoleID') == 4)
                                <div class="fgwv hide_user_For">
                                    <select role="User" id="User" name="User" aria-controls="User" class="dropdown-select" onchange="loadDashboardChart()">
                                        <option value="">Select User</option>
                                        @foreach($UserData as $data)
                                            @if (isset($_GET['User']) && $_GET['User'] == $data->loginID)
                                                <option value="{{ $data->loginID }}" selected>{{ $data->FullName }}</option>
                                            @else 
                                                <option value="{{ $data->loginID }}">{{ $data->FullName }}</option>                                
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="fgwv hide_user_date" style="display:none;">
                                    <input type="text" id="txtAllLeadDateRange" data-start="" data-end="" class="dropdown-date date-range" placeholder="select date" value="select date"  onchange="loadDashboardChart()" readonly>
                                </div>
                            @endif
                            <a href="/manage-leads-enquiry" class="primary f-medium">View All Leads</a>
                        </div>
                    </div>
                    <div class="chrt-div"><canvas id="myStuatLeadChart" height="80"></canvas></div>
                </div>
            </div>
            <div class="colB card">
                <div class="card-body">
                    <div class="upper_sec flex align-center">
                        <p class="f-bold black">Upcoming Schedule</p>
                        <input type="text" id="txtAllUpcomingScheduleDateRange" data-start="" data-end="" class="dropdown-date date-range future-range" placeholder="select date" onchange="chekWhereDateRangeSchedule()" readonly/>
                        <a href="javascript:void(0)" class="btn small f-medium" data-dialog="Add_Upd_Reminder">Add</a>
                    </div>
                    <div class="meeting_list"  id="upcomingschedulecontainer">
                        @foreach($ReminderAndNotes as $data)
                            @php
                                $date = \Carbon\Carbon::parse($data->PostedDate);
                            @endphp
                            <div class="meet">
                                <div class="date">
                                    <span>{{ $date->format('d') }}</span>
                                    <p class="mon">{{ $date->format('M Y') }}</p>
                                </div>
                                <div class="details">
                                    <p class="title">{{ $data->ReminderName }}</p>
                                    <p>{{ $data->ReminderDescription }}</p>
                                    <p>{{ $date->format('g:i A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="rrpmb">
        <div class="flex">
            <div class="hprspvffrx card new_sec">
                <div class="wdrfldb card-body">
                    <div class="flex skqlrb justify-between align-center"><p class="f-bold black f-18 mb-10">Announcement</p></div>                    
                    @if ($Announcement->isNotEmpty())
                        <div class="announcement_sec">
                            <div class="announcement_slider swiper">
                                <div class="swiper-nav swiper-group">
                                    <button type="button" class="announce-prev">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24"><path fill="#000" d="M14 17.308L8.692 12L14 6.692l.708.708l-4.6 4.6l4.6 4.6z" /></svg>
                                    </button>
                                    <button type="button" class="announce-next">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24"><path fill="#000" d="m13.292 12l-4.6-4.6l.708-.708L14.708 12L9.4 17.308l-.708-.708z" /></svg>
                                    </button>
                                </div>
                                <div class="swiper-wrapper">
                                    @foreach($Announcement as $data)
                                        <div class="item swiper-slide">
                                            <div class="content {{ !empty($data->Image) ? '' : 'no_image' }}">
                                                @if ($data->Image != "")
                                                    <a class="figure" href="{{ asset('OnlineImages/AnnouncementImages/' . $data->Image) }}" data-fancybox="gallery">
                                                        <img src="{{ asset('OnlineImages/AnnouncementImages/' . $data->Image) }}" alt="{{ $data->AnnouncementName }}" />
                                                    </a>
                                                @endif
                                                <!-- <figcaption>
                                                    <h4 class="heading">{{ $data->AnnouncementName }}</h4>
                                                    <p>{{ $data->AnnouncementTagline }}</p>
                                                </figcaption> -->
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>  
            <div class="gxhqqmr card">
                <div class="dssjmts card-body">
                    <div class="jtjzfdg flex align-center flex-gap-2 mb-10">
                        <div class="tab-nav hbrnbwcdf">
                            <button type="button" class="nav-li-tb active" onclick="showtab('lead-task','details')">Leads</button>
                        </div>
                        <a href="/manage-leads-enquiry" class="primary f-medium">View All Leads</a>
                        <a href="javascript:;" class="btn small f-medium" data-dialog="show_lead_add_pop">Add Lead</a>
                    </div>
                    @if ($ProductData->isNotEmpty())
                        <div class="mvcvpntzt" id="BindMyBar">
                            @foreach($ProductData as $data)
                                {{-- @if ($loop->iteration == 1)
                                    <div class="progress-group">
                                        <div class="nnlnzp flex justify-between">
                                            <label for="" class="black f-bold">Total Leads</label>
                                            <div class="dlqtrk f-medium"><span>{{ $data->TotalLeads }}</span> <a href="/manage-leads-enquiry" class="primary">View</a></div>
                                        </div>
                                        <div class="progress" data-max="{{ $data->TotalLeads }}" data-value="{{ $data->TotalLeads }}" style="--progress: 100%;"></div>
                                    </div>
                                @endif  --}}
                                <div class="progress-group">
                                    <div class="nnlnzp flex justify-between">
                                        <label for="" class="black f-bold">{{ $data->ProductName }}</label>
                                        <div class="dlqtrk f-medium"><span>{{ $data->TotalLeadStatusNameLead }}</span> <a href="/manage-leads-enquiry?Segment[]={{ $data->ProductID }}" class="primary">View</a></div>
                                    </div>
                                    <div class="progress" data-max="{{ $data->TotalLeads }}" data-value="{{ $data->TotalLeadStatusNameLead }}" style="--progress: 100%;"></div>
                                </div>                              
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if ($upcomingLeads->isNotEmpty())
        <div class="pskabc card mt-15 mb-15">
            <div class="agkjlh card-body">
                <div class="eaaOuEy flex align-center justify-between">
                    <div class="scOyjfg">
                        <p class="f-bold black">Today’s Follow-up ({{ isset($upcomingLeads) ? $upcomingLeads->count() : 0 }})</p>
                    </div>
                </div>
                <div class="table-div">                    
                    <div class="main-wrap">
                        <div class="team-lead-table-wrap">
                            <table class="table space-medium no-border-top" id="teamLeadTableTodayFollowUup" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="inline-flex">
                                                <p class="first-col-td">Lead</p>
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
                                        {{-- <th>Create On</th> --}}
                                        {{-- <th>Updated On</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingLeads as $data)
                                        <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }} {{ $data->IsShift === 1 ? 'colored' : '' }}">
                                            <td style="width:25%">
                                                <div class="wrp inline-flex" style="width:100%">
                                                    @php
                                                        $firstLetterFirstName = substr($data->LeadFullName, 0, 1);
                                                        // Find the position of the space
                                                        $spacePosition = strpos($data->LeadFullName, ' ');

                                                        // Get the first letter of the last name
                                                        $firstLetterLastName = substr($data->LeadFullName, $spacePosition + 1, 1);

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
                                                    <a class="user-ico" href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}"><span>{{ $firstLetters }}</span></a>
                                                    <div class="inf">  
                                                        @if ($data->LeadCompanyName != "")                                              
                                                            <p><span>{{ $data->LeadCompanyName }}</span></p>
                                                        @endif
                                                        @if ($data->LeadEmailID != "")
                                                            <p data-copy="{{ $data->LeadEmailID }}">{{ $data->LeadEmailID }}</p>
                                                            <p style="display: inline-block;" data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</p>
                                                        @else     
                                                            @if ($data->LeadMobileNo != "")                                           
                                                                <p data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</p>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                                {{-- <div class="kxzvbe">
                                                    @if ($data->LeadMobileNo != "")  
                                                        <a href="tel:+91{{ $data->LeadMobileNo }}"><i class="iconify" data-icon="fluent:call-24-filled"></i></a>    
                                                        <a href="https://api.whatsapp.com/send?phone=91{{ $data->LeadMobileNo }}" target="_blank"><i class="iconify" data-icon="ic:baseline-whatsapp"></i></a>
                                                    @endif
                                                    @if ($data->LeadEmailID != "")
                                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $data->LeadEmailID }}" target="_blank"><i class="iconify" data-icon="carbon:email"></i></a>
                                                    @endif
                                                </div> --}}
                                                <div class="sub-info">
                                                    <i class="iconify" data-icon="pepicons-pencil:dots-y"></i>
                                                    <ul>
                                                        <li><a href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}"><i class="iconify" data-icon="ph:eye"></i> Quick View</a></li>
                                                        {{-- @if (session('loginID') == $data->loginID || session('RoleID') == 1 || session('RoleID') == 2)
                                                            <li><a href="javascript:void(0);" data-dialog="upd_Lead" data-attr='{{ $data->LeadID }}' data-company="{{ $data->LeadCompanyName }}" data-name="{{ $data->LeadFullName }}" data-email="{{ $data->LeadEmailID }}" data-phone="{{ $data->LeadMobileNo }}" class="Update_user_quick_action"><i class="iconify" data-icon="iconamoon:edit"></i> Edit</a></li>
                                                        @endif --}}
                                                    </ul>
                                                </div>
                                            </td>
                                            <td><p class="cmp-name-width">{{ $data->LeadFullName }}<p></td>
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
                                            {{-- <td>{{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y') }}<br/>By {{ $data->CreatedBy }}</td> --}}
                                            {{-- <td>{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}<br/>By {{ $data->UpdatedBy }}</td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($overdueLeads->isNotEmpty())
        <div class="pskabc card mt-15 mb-15">
            <div class="agkjlh card-body">
                <div class="eaaOuEy flex align-center justify-between">
                    <div class="scOyjfg">
                        <p class="f-bold black">Overdue Leads ({{ isset($overdueLeadsConut) ? $overdueLeadsConut->count() : 0 }})</p>
                    </div>
                </div>
                <div class="table-div">                    
                    <div class="main-wrap">
                        <div class="team-lead-table-wrap">
                            <table class="table space-medium no-border-top" id="teamLeadTableOverDeu" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="inline-flex">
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
                                        {{-- <th>Create On</th> --}}
                                        {{-- <th>Updated On</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($overdueLeads as $data)
                                        <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }} {{ $data->IsShift === 1 ? 'colored' : '' }}">
                                            <td style="width:25%">
                                                <div class="wrp inline-flex" style="width:100%">
                                                    @php
                                                        $firstLetterFirstName = substr($data->LeadFullName, 0, 1);
                                                        // Find the position of the space
                                                        $spacePosition = strpos($data->LeadFullName, ' ');

                                                        // Get the first letter of the last name
                                                        $firstLetterLastName = substr($data->LeadFullName, $spacePosition + 1, 1);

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
                                                    <a class="user-ico" href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}"><span>{{ $firstLetters }}</span></a>
                                                    <div class="inf">  
                                                        @if ($data->LeadCompanyName != "")                                              
                                                            <p><span>{{ $data->LeadCompanyName }}</span></p>
                                                        @endif
                                                        @if ($data->LeadEmailID != "")
                                                            <p data-copy="{{ $data->LeadEmailID }}">{{ $data->LeadEmailID }}</p>
                                                            <p style="display: inline-block;" data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</p>
                                                        @else     
                                                            @if ($data->LeadMobileNo != "")                                           
                                                                <p data-copy="{{ $data->LeadMobileNo }}">{{ $data->LeadMobileNo }}</p>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                                {{-- <div class="kxzvbe">
                                                    @if ($data->LeadMobileNo != "")  
                                                        <a href="tel:+91{{ $data->LeadMobileNo }}"><i class="iconify" data-icon="fluent:call-24-filled"></i></a>    
                                                        <a href="https://api.whatsapp.com/send?phone=91{{ $data->LeadMobileNo }}" target="_blank"><i class="iconify" data-icon="ic:baseline-whatsapp"></i></a>
                                                    @endif
                                                    @if ($data->LeadEmailID != "")
                                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $data->LeadEmailID }}" target="_blank"><i class="iconify" data-icon="carbon:email"></i></a>
                                                    @endif
                                                </div> --}}
                                                <div class="sub-info">
                                                    <i class="iconify" data-icon="pepicons-pencil:dots-y"></i>
                                                    <ul>
                                                        <li><a href="/manage-leads-enquiry-deatils?lead={{ $data->LeadUniqueID }}"><i class="iconify" data-icon="ph:eye"></i> Quick View</a></li>
                                                        {{-- @if (session('loginID') == $data->loginID || session('RoleID') == 1 || session('RoleID') == 2)
                                                            <li><a href="javascript:void(0);" data-dialog="upd_Lead" data-attr='{{ $data->LeadID }}' data-company="{{ $data->LeadCompanyName }}" data-name="{{ $data->LeadFullName }}" data-email="{{ $data->LeadEmailID }}" data-phone="{{ $data->LeadMobileNo }}" class="Update_user_quick_action"><i class="iconify" data-icon="iconamoon:edit"></i> Edit</a></li>
                                                        @endif --}}
                                                    </ul>
                                                </div>
                                            </td>
                                            <td><p class="cmp-name-width">{{ $data->LeadFullName }}<p></td>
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
                                            {{-- <td>{{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y') }}<br/>By {{ $data->CreatedBy }}</td>                                             --}}
                                            {{-- <td>{{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y h:i A') }}<br/>By {{ $data->UpdatedBy }}</td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="bottom-filter paging_data home_pagination">
                        {{$overdueLeads->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
<dialog data-model="Add_Upd_Reminder">
    <div class="dialog-wrapper">
        <form class="lead-status-pop model-pop-medium" id="formChangeLeadReminder" name="formChangeLeadReminder" method="post" enctype="multipart/form-data">
             {{ csrf_field() }}
            <div class="title-up">
                <p class="change_text">Add Reminder</p>
                <div class="col-se">
                    <button type="button" class="close-dialog"> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--material-symbols-light" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="material-symbols-light:close" > <path fill="currentColor" d="m6.4 18.308l-.708-.708l5.6-5.6l-5.6-5.6l.708-.708l5.6 5.6l5.6-5.6l.708.708l-5.6 5.6l5.6 5.6l-.708.708l-5.6-5.6z"></path> </svg> </button>
                </div>
            </div>
            <div class="form-sec-crt-tsk card-body">
                <div class="form-wrap">
                    <div class="form form-2">
                        <div class="form-group full">
                            <label for="txtReminderName">Title*</label>
                            <input type="text" id="txtReminderName" class="form-control medium" placeholder="Reminder Title Here" name="ReminderName" value="{{ old('ReminderName') }}" />
                        </div>
                        <div class="form-group full">
                            <label for="txtReminderDescription">Description*</label>
                            <input type="text" id="txtReminderDescription" class="form-control medium" placeholder="Reminder Description Here" name="ReminderDescription" value="{{ old('ReminderDescription') }}" />
                        </div>
                        <div class="form-group full">
                            <label for="txtPostedDate">Date & Time</label>
                            <input id="txtPostedDate" name="PostedDate" class="form-control datereminder medium" placeholder="08/24/1993" maxlength="14" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="btn-wrap">
                    <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                    <button type="submit" formaction="/add-upd-reminder" class="btn small btn_save_action" style="margin-bottom: 8px; margin-left: 10px;" onclick="return PagecheckAddReminder();">Save</button>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_add_pop">
    <div class="dialog-wrapper lead-wrapper">
        <form class="model-pop-medium" id="addLeadForm" name="addLeadForm" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title">
                <p class="f-16 f-medium general-a change_text">Add Lead</p>
                <div class="clo"></div>
            </div> 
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
            <div class="hiNEqgQ">
                <div class="V0fehGJv">
                    <div class="grid-input">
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
{{-- <dialog data-model="verificationPop">
    <div class="dialog-wrapper">
        <form class="lead-status-pop verification-pop model-pop-medium" method="post" enctype="multipart/form-data">
            <div class="title-up">
                <div class="col-se">
                    <button type="button" class="close-dialog"> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--material-symbols-light" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="material-symbols-light:close" > <path fill="currentColor" d="m6.4 18.308l-.708-.708l5.6-5.6l-5.6-5.6l.708-.708l5.6 5.6l5.6-5.6l.708.708l-5.6 5.6l5.6 5.6l-.708.708l-5.6-5.6z"></path> </svg> </button>
                </div>
            </div>
            <div class="form-sec-crt-tsk card-body">
                <div class="desc">
                    Are you want to continue, Sure?
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="btn-wrap">
                    <button type="button" class="close-dialog btn small btn-btn">No</button>
                    <button type="submit" class="btn small btn_save_action1" style="margin-left: 10px;">Yes</button>
                </div>
            </div>
        </form>
    </div>
</dialog> --}}
<input type="hidden" id="Tab" value="1" />
<input type="hidden" id="TotalStatusID" value="{{ $leadStatusIDs }}" />
<input type="hidden" id="TotalStatus" value="{{ $leadStatusNames }}" />
<input type="hidden" id="TotalStatusCount" value="{{ $leadStatusCounts }}" /> 
<input type="hidden" id="TotalStatusClasss" value="{{ $LeadStatusCode }}" /> 


<input type="hidden" id="TodayTotalStatusID" value="{{ $TodayleadStatusIDs }}" />
<input type="hidden" id="TodayTotalStatus" value="{{ $TodayleadStatusNames }}" />
<input type="hidden" id="TodayTotalStatusCount" value="{{ $TodayleadStatusCounts }}" /> 
<input type="hidden" id="TodayTotalStatusClasss" value="{{ $TodayLeadStatusCode }}" />

<input type="hidden" id="IDs" value="{{ $TodayleadStatusIDs }}" />
<input type="hidden" id="Status" value="{{ $TodayleadStatusNames }}" />
<input type="hidden" id="StatusCount" value="{{ $TodayleadStatusCounts }}" /> 
<input type="hidden" id="StatusClasss" value="{{ $TodayLeadStatusCode }}" />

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
                let new1 = "verificationPop"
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
                    if(dialogValue == "show_lead_add_pop"){
                        var dialog = $('dialog[data-model="' + new1 + '"]')[0];
                        if (dialog) {
                            zIndexCounter++;
                            $(dialog).css('z-index', zIndexCounter);
                            dialog.show();
                        }
                    }
                }
            }
        });
    </script>
@endif
@endsection
@section('script')
<script type="text/javascript" src="/assets/js/chart.js"></script>
<script type="text/javascript" src="/assets/js/fancybox.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js" integrity="sha512-Ysw1DcK1P+uYLqprEAzNQJP+J4hTx4t/3X2nbVwszao8wD+9afLjBQYjz7Uk4ADP+Er++mJoScI42ueGtQOzEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    new Swiper(".announcement_slider", {
        navigation: {
            nextEl: ".announce-next",
            prevEl: ".announce-prev",
        },
        loop: true,
        slidesPerView: 1,
        spaceBetween: 20,
        speed: 2000,
        autoplay: {
            delay: 3000,
            pauseOnMouseEnter: true
        },
    });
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
<script type="text/javascript">    
    var myStuatLeadChartInstance = null;
    $(".chk_color_name").click(function () {
        $('#hdnColorName').val($(this).attr('data-cls'));
    });
    $(function () {
        $('.modal1_1').fadeOut(100);
        myStuatLeadChart();
        AjaxCodeUsingMainJS();
    });
    var followText = $('.followupText')
    $(".tab_1").click(function () {
        followText.text("Total Follow Ups")
        $('#Tab').val("1");
        var today = moment().format('YYYY-MM-DD');
        $('#txtAllLeadDateRange').attr('data-start', today);
        $('#txtAllLeadDateRange').attr('data-end', today);
        $('.hide_user_date').hide();
        $('#Status').val($('#TodayTotalStatus').val());
        $('#StatusCount').val($('#TodayTotalStatusCount').val());
        $('#StatusClasss').val($('#TodayTotalStatusClasss').val());
        console.log("Tab1 -> Status", $('#Status').val());
        myStuatLeadChart();

    });

    $(".tab_2").click(function () {
        followText.text("Total Leads")
        $('#Tab').val("2");
        $('.hide_user_date').show();
        $('#User').val('').change();
        $('.txtAllLeadDateRange').val('');
        $('#txtAllLeadDateRange').attr('data-start', '');
        $('#txtAllLeadDateRange').attr('data-end', '');
        console.log("Tab2 clicked → loading chart via AJAX");
        // $('#Status').val($('#TotalStatus').val());
        // $('#StatusCount').val($('#TotalStatusCount').val());
        // $('#StatusClasss').val($('#TotalStatusClasss').val());
        // myStuatLeadChart();
        loadDashboardChart();  
    });
</script>
<!-- Lead Dashboard Start Here-->
<script type="text/javascript">
    Chart.register(ChartDataLabels);
    function myStuatLeadChart(){  
        const arTotal_Lead_Status_Name = $("#Status").val().split(',').filter(Boolean);
        const arTotal_Lead_Status_Count = $("#StatusCount").val().split(',').map(Number).filter(n => !isNaN(n));
        const arTotal_Lead_Status_Class = $("#StatusClasss").val().split(',').filter(Boolean);

        if (myStuatLeadChartInstance) {
            myStuatLeadChartInstance.destroy();
        }

        let barThickness = window.innerWidth <= 767 ? 15 : 60;
        let fontSize = window.innerWidth <= 767 ? 8 : 13;

        myStuatLeadChartInstance = new Chart(document.getElementById('myStuatLeadChart'), {
            type: 'bar',
            data: {
                labels: arTotal_Lead_Status_Name,
                datasets: [{
                    data: arTotal_Lead_Status_Count,
                    backgroundColor: arTotal_Lead_Status_Class,
                    barThickness: barThickness,
                    borderRadius: 5
                }]
            },
            options: {
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            display: false,
                            font: {
                                family: "Inter", 
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { display: true, borderDash: [1, 1] },
                        ticks: {
                            font: {
                                family: "Inter",
                            }
                        }
                    }
                },
                plugins: {
                    legend: { 
                        display: false,
                        labels: {
                            font: {
                                family: "Inter" 
                            }
                        }
                    },
                    tooltip: { 
                        enabled: false,
                        titleFont: { family: "Inter" },
                        bodyFont: { family: "Inter" }  
                     },
                    datalabels: {                
                        display: true,
                        anchor: 'start',
                        align: 'top',
                        color: '#000',
                        font: {
                            family: "Inter",
                            // weight: 'bold'
                        },
                        formatter: function(value) {
                            return value.toLocaleString(); 
                        },
                        offset: 2
                    }
                }
            },
            plugins: [verticalLabelsPlugin, ChartDataLabels]
        });
    }

    function PagecheckAddReminder() {       
        if (!req(document.getElementById("txtReminderName"), "Please enter title."))
            return false;
        if (!req(document.getElementById("txtReminderDescription"), "Please enter description."))
            return false;
        if (!req(document.getElementById("txtPostedDate"), "Please select date."))
            return false;
        $('.modal1_1').fadeIn(100);
    }

    function initializeDataTableNew() {
        if ($(window).width() > 991) {
            $('#teamLeadTableOverDeu').DataTable({
                fixedColumns: {
                    start: 1,
                },
                searching: false,
                ordering: false,
                info: false,
                paging: false,
                scrollX: true,
                scrollY: 300
            });
        } else {
            $('#teamLeadTableOverDeu').DataTable({
                searching: false,
                ordering: false,
                info: false,
                paging: false,
                scrollX: true,
                scrollY: 300
            });
        }
    }

    function initializeDataTableFollowUup() {
        if ($(window).width() > 991) {
            $('#teamLeadTableTodayFollowUup').DataTable({
                fixedColumns: {
                    start: 1,
                },
                searching: false,
                ordering: false,
                info: false,
                paging: false,
                scrollX: true,
                scrollY: 300
            });
        } else {
            $('#teamLeadTableTodayFollowUup').DataTable({
                searching: false,
                ordering: false,
                info: false,
                paging: false,
                scrollX: true,
                scrollY: 300
            });
        }
    }

    function AjaxCodeUsingMainJS() {       
        initializeDataTable();
        initializeDataTableNew();
        initializeDataTableFollowUup();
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
<script>
    const verticalLabelsPlugin = {
    id: 'verticalLabels',
    afterDatasetsDraw(chart) {
        const {
            ctx,
            data,
            chartArea: { top, bottom },
            scales: { x }
        } = chart;

        const fixedY = bottom - 30;

        ctx.save();
        data.labels.forEach((label, index) => {
            const xPos = x.getPixelForValue(index);

            ctx.save();
            ctx.translate(xPos, fixedY);
            ctx.rotate(-Math.PI / 2); // 90° clockwise (sideways-lr)
            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#000';
            ctx.font = '600 12px Inter';
            ctx.fillText(label, 0, 0);
            ctx.restore();
        });
        ctx.restore();
    }
};
</script>
<script type="text/javascript">  
    function chekWhereDateRangeAllChart() {
        setTimeout(function() {
            loadDashboardChart();
        }, 500);
    }

    function loadDashboardChart() {
        $('.modal1_1').fadeIn(100);
        const userIDs = $('#User').val(); // e.g., "1,2"
        const startDate = $('#txtAllLeadDateRange').attr('data-start');
        const endDate = $('#txtAllLeadDateRange').attr('data-end');
        $.ajax({            
            url: `/dashboard/chart?userIDs=${userIDs}&startDate=${startDate}&endDate=${endDate}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                //console.log("Chart Data:", response);
                $('#Status').val(response.LeadStatusNames);
                $('#StatusCount').val(response.LeadStatusCounts);
                $('#StatusClasss').val(response.LeadStatusColors);
                myStuatLeadChart();
                $('.modal1_1').fadeOut(100);                
            },
            error: function(xhr) {
                console.error("Error loading chart:", xhr.responseText);
            }
        });
    }

    function chekWhereDateRangeSchedule() {
        setTimeout(function() {
            UpcomingScheduleDashboard();
        }, 500);
    }

    function UpcomingScheduleDashboard() {
        $('.modal1_1').fadeIn(100);
        const startDate = $('#txtAllUpcomingScheduleDateRange').attr('data-start');
        const endDate = $('#txtAllUpcomingScheduleDateRange').attr('data-end');
        $.ajax({            
            url: `/dashboard/schedule?startDate=${startDate}&endDate=${endDate}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log("Schedule Data:", response);
                $('.modal1_1').fadeOut(100);
                const container = $('#upcomingschedulecontainer');
                container.empty(); // Clear previous content

                if (response.ReminderAndNotes && response.ReminderAndNotes.length > 0) {
                    response.ReminderAndNotes.forEach(function(item) {
                        const dateObj = new Date(item.PostedDate);
                        
                        const day = dateObj.getDate().toString().padStart(2, '0');
                        const monthYear = dateObj.toLocaleString('default', { month: 'long', year: 'numeric' });
                        const time = dateObj.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });

                        const html = `
                            <div class="meet">
                                <div class="date">
                                    <span>${day}</span>
                                    <p class="mon">${monthYear}</p>
                                </div>
                                <div class="details">
                                    <p class="title">${item.ReminderName}</p>
                                    <p>${item.ReminderDescription}</p>
                                    <p>${time}</p>
                                </div>
                            </div>
                        `;

                        container.append(html);
                    });
                } else {
                    container.html('<p>No upcoming schedules found.</p>');
                }
            },
            error: function(xhr) {
                $('.modal1_1').fadeOut(100);
                console.error("Error loading schedule:", xhr.responseText);
            }
        });
    }
</script> 
<script type="text/javascript">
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
</script>
<script type="text/javascript">
    function chekWhereDateRangeLeadConverted() {
        setTimeout(function () {
            TotalConvertByAjax();
        }, 500);
    }

    function TotalConvertByAjax() {
        $('.modal1_1').fadeIn(100);
        const startDate = $('#txtAllLeadConvertedDateRange').attr('data-start');
        const endDate = $('#txtAllLeadConvertedDateRange').attr('data-end');

        $.ajax({
            url: `/dashboard/convert?startDate=${startDate}&endDate=${endDate}`,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                const container = $('#LeadConvertedData');
                container.empty();
                
                $('.modal1_1').fadeOut(500);
                if (response.LeadConverted && response.LeadConverted.length > 0) {
                    response.LeadConverted.forEach(data => {
                        let firstLetters = '';
                        if (data.FullName) {
                            const names = data.FullName.trim().split(' ');
                            const firstNameLetter = names[0]?.charAt(0) || '';
                            const lastNameLetter = names[1]?.charAt(0) || '';
                            firstLetters = firstNameLetter + lastNameLetter;
                        }

                        const userImageHtml = data.Image
                            ? `<img src='/OnlineImages/UserImages/${data.Image}'/>`
                            : `<span>${firstLetters}</span>`;

                        const rowHtml = `
                            <tr>
                                <td>
                                    <div class="inline-flex align-center">
                                        <div class='user-ico'>${userImageHtml}</div>
                                        <p class="f-medium black">${data.FullName}</p>
                                    </div>
                                </td>
                                <td>${data.TotalAssignLead}</td>
                                <td>${data.TotalLeadStatusNameLead}</td>
                            </tr>
                        `;

                        container.append(rowHtml);
                    });
                } else {
                    container.html('<p>No converted leads found in this date range.</p>');
                }
            },
            error: function (xhr) {
                console.error("Error loading converted lead data:", xhr.responseText);
            }
        });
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
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var LeadStatus = $('#hdnLeadStatusID').val();
        var followDate = $('#txtDateRangeForApply').val();
        if (followDate !== "") {
            $('#txtDateRangeForApply').val(followDate);
        }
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

                    } else if (xhr.status === 401) {
                        var Error_Type = "error";
                        var Error_Msg = xhr.responseJSON.message;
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