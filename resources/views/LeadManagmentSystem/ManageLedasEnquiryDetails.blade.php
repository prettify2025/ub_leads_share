@php
use Carbon\Carbon;
@endphp
@extends('layout.master')
@section('content')
<dialog data-model="show_user_quick_view" open="" style="z-index: 8;">
    <div class="dialog-wrapper full">
        <div class="quick-detail-wrap">
            <div class="qck-dtl-secA">
                <div class="upper-sec SLerzno">
                    <div class="flex">
                        <div class="colA">
                            <div class="erp-fgt lead_details">
                                <a href="javascript:void(0);" class="black f-16 inline-flex align-center lh-20 f-medium mb-5 aqMEp58 bind_name">{{ $LeadData->LeadCompanyName }}</a>
                                <a href="javascript:void(0);" class="inline-flex align-center f-14 lh-20 general-b bind_phone"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--fluent" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32" data-icon="fluent:phone-32-regular"><path fill="currentColor" d="M10.25 2A3.25 3.25 0 0 0 7 5.25v21.5A3.25 3.25 0 0 0 10.25 30h11.5A3.25 3.25 0 0 0 25 26.75V5.25A3.25 3.25 0 0 0 21.75 2zM9 5.25C9 4.56 9.56 4 10.25 4h11.5c.69 0 1.25.56 1.25 1.25v21.5c0 .69-.56 1.25-1.25 1.25h-11.5C9.56 28 9 27.44 9 26.75zM14 24a1 1 0 1 0 0 2h4a1 1 0 1 0 0-2z"></path></svg> +91-{{ $LeadData->LeadMobileNo }}</a>
                                @if ($LeadData->LeadEmailID != "")
                                    <a href="javascript:void(0);" class="inline-flex align-center f-14 lh-20 general-b bind_email"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--material-symbols" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="material-symbols:mail-outline"><path fill="currentColor" d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20zm8-7L4 8v10h16V8zm0-2l8-5H4zM4 8V6v12z"></path></svg> {{ $LeadData->LeadEmailID }}</a>
                                @endif
                            </div>
                        </div>
                        <div class="colB">
                            <div class="col-md-dtl-ld">
                                <p class="f-16 black f-bold black mb-9">Lead ID : <span class="lead_id_fornew" data-copy="{{ $LeadData->LeadUniqueID }}">{{ $LeadData->LeadUniqueID }}</span></p>
                            </div>
                            <div class="btn-wrp lead_details">
                                <a href="javascript:void(0);" class="btn btn-btn medium phone_no"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--fluent" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="fluent:call-24-filled"><path fill="currentColor" d="m7.772 2.439l1.077-.344c1.008-.322 2.086.199 2.518 1.217l.86 2.028c.375.883.167 1.922-.514 2.568L9.82 9.706q.175 1.614 1.084 3.177a8.7 8.7 0 0 0 2.271 2.595l2.276-.76c.862-.287 1.801.044 2.33.821l1.232 1.81c.616.904.505 2.15-.258 2.916l-.818.821c-.814.817-1.976 1.114-3.052.778q-3.808-1.188-7.003-7.053q-3.199-5.875-2.258-9.968c.264-1.148 1.082-2.063 2.15-2.404"></path></svg> Call</a>
                                <a href="javascript:void(0);" class="btn btn-btn medium Whatsapp_no"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--ic" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="ic:baseline-whatsapp"><path fill="currentColor" d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01m-7.01 15.24c-1.48 0-2.93-.4-4.2-1.15l-.3-.18l-3.12.82l.83-3.04l-.2-.31a8.26 8.26 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24c2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c.02 4.54-3.68 8.23-8.22 8.23m4.52-6.16c-.25-.12-1.47-.72-1.69-.81c-.23-.08-.39-.12-.56.12c-.17.25-.64.81-.78.97c-.14.17-.29.19-.54.06c-.25-.12-1.05-.39-1.99-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.14-.25-.02-.38.11-.51c.11-.11.25-.29.37-.43s.17-.25.25-.41c.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31c-.22.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74c.59.26 1.05.41 1.41.52c.59.19 1.13.16 1.56.1c.48-.07 1.47-.6 1.67-1.18c.21-.58.21-1.07.14-1.18s-.22-.16-.47-.28"></path></svg> Whatsapp</a>
                                <a href="javascript:void(0);" class="btn btn-btn medium email_no" ><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--carbon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32" data-icon="carbon:email"><path fill="currentColor" d="M28 6H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h24a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2m-2.2 2L16 14.78L6.2 8ZM4 24V8.91l11.43 7.91a1 1 0 0 0 1.14 0L28 8.91V24Z"></path></svg> Email</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bn-pr-ld-sc-inf">
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Name</p>
                       {{-- <p class="l3Z0H40 create_on">{{ $LeadData->LeadFullName }}</p>    --}}
                        <input type="text" value="{{ $LeadData->LeadFullName }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="LeadFullName" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->LeadFullName }}" >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>               
                    </div>
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Email ID</p>
                        {{-- <p class="l3Z0H40 create_on">{{ $LeadData->LeadEmailID }}</p> --}}
                        <input type="text" value="{{ $LeadData->LeadEmailID }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="LeadEmailID" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->LeadEmailID }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Phone No.</p>
                       {{-- <p class="l3Z0H40 create_on">{{ $LeadData->LeadMobileNo }}</p> --}}
                        <input type="text" value="{{ $LeadData->LeadMobileNo }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="LeadMobileNo" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->LeadMobileNo }}" >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Company Name</p>
                        {{-- <p class="l3Z0H40 create_on">{{ $LeadData->LeadCompanyName }}</p>                   --}}
                        <input type="text" value="{{ $LeadData->LeadCompanyName }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="LeadCompanyName" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->LeadCompanyName }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-mc status_show_for_change with_out_status" data-dialog="show_lead_status" data-leadID="{{ $LeadData->LeadUniqueID }}" data-project="{{ $LeadData->product->ProductName }}" data-attr="{{ $LeadData->LeadStatusID }}" data-name="{{ $LeadData->status->LeadStatusName }}">
                        <p class="f-bold general-c yNVN2Wo ">Status</p>
                        <div class="{{ $LeadData->status->LeadStatusClass }} flex justify-between with_status">
                            <p class="status-pl-0">{{ $LeadData->status->LeadStatusName }}</p>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </div>
                    </div>                                   
                    <div class="col-mc with_out_status" data-dialog="FkFDshc ">
                        <p class="f-bold general-c yNVN2Wo">Next Follow Up</p>
                        <p class="l3Z0H40  {{ $LeadData->status->LeadStatusClass }} ">
                            @if ($LeadData->FollowUp != "") 
                                {{ \Carbon\Carbon::parse($LeadData->FollowUp)->format('d M Y') }}
                            @endif
                        </p>
                    </div>                    
                    <div class="col-mc" data-dialog="ibbBji4">
                        <p class="f-bold general-c yNVN2Wo">Owner</p>
                        @if (session('RoleID') == 1 || session('RoleID') == 2 || session('RoleID') == 3 || session('RoleID') == 4)
                            <div class="badge flex justify-between with_status">
                                <p class="l3Z0H40 " data-dialog='show_other_owner_lsit'>{{ $LeadData->assignedUser->FullName }}</p>
                            </div>
                            <button type="button" class="edit-btn">
                                <svg data-dialog='show_other_owner_lsit' xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                            </button>
                        @else
                            <p class="l3Z0H40 ">{{ $LeadData->assignedUser->FullName }}</p>
                        @endif                        
                    </div>
                    <div class="col-mc " data-dialog="FkFDshc">
                        <p class="f-bold general-c yNVN2Wo">Source</p>
                        <div class="badge flex justify-between with_out_status" style="color:{{ $LeadData->leadtype->ColorCodeText }}; background:{{ $LeadData->leadtype->ColorBackgroundText }}">
                            <p data-dialog="show_lead_type">{{ $LeadData->leadtype->LeadTypeName }}</p>
                            <svg data-dialog="show_lead_type" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </div>
                    </div>
                    <div class="col-mc" data-dialog="ei7MTcw">
                        <p class="f-bold general-c yNVN2Wo">Segment</p>
                        <div class="badge flex justify-between with_out_status3">
                            <p class="l3Z0H40 project_name" data-dialog="show_lead_segment">{{ $LeadData->product->ProductName }}</p>
                        </div>
                        <button type="button" class="edit-btn">
                            <svg data-dialog="show_lead_segment" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                    </div>                    
                    <div class="col-mc" data-dialog="FkFDshc">
                        <p class="f-bold general-c yNVN2Wo">Type</p>
                        <div class="badge flex justify-between with_status">
                            <p class="l3Z0H40 source_name  with_out_status" data-dialog="show_lead_for">{{ $LeadData->LeadFor }}</p>
                        </div>
                        <button type="button" class="edit-btn">
                            <svg data-dialog="show_lead_for" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                    </div>  
                    <div class="col-mc " data-dialog="FkFDshc">
                        <p class="f-bold general-c yNVN2Wo">Category</p>
                        <div class="badge flex justify-between with_out_status" style="color:{{ $LeadData->category->ColorCodeText }}; background:{{ $LeadData->category->ColorBackgroundText }}">
                            <p class="source_name badge" data-dialog="show_lead_category">{{ $LeadData->category->LeadCategoryName }}</p>
                            <svg data-dialog="show_lead_category" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </div>
                    </div>                    
                    <div class="col-mc" data-dialog="FkFDshc">
                        <p class="f-bold general-c yNVN2Wo">State</p>
                        {{-- @if ($LeadData->StateName != "" && $LeadData->StateName != "0") 
                            <p class="l3Z0H40 source_name">{{ $LeadData->StateName }}</p>
                        @endif --}}
                        <!-- <input type="text" value="{{ $LeadData->StateName }}" readonly class="inventory-input"> -->
                         <select id="StateNameDD" name="StateName" class="form-control small">
                            <option value="">Select State</option>
                            <option value="Andaman and Nicobar Islands" {{ $LeadData->StateName == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                            <option value="Andhra Pradesh" {{ $LeadData->StateName == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                            <option value="Arunachal Pradesh" {{ $LeadData->StateName == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                            <option value="Assam" {{ $LeadData->StateName == 'Assam' ? 'selected' : '' }}>Assam</option>
                            <option value="Bihar" {{ $LeadData->StateName == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                            <option value="Chandigarh" {{ $LeadData->StateName == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                            <option value="Chhattisgarh" {{ $LeadData->StateName == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                            <option value="Dadra and Nagar Haveli and Daman and Diu" {{ $LeadData->StateName == 'Dadra and Nagar Haveli and Daman and Diu' ? 'selected' : '' }}>Dadra and Nagar Haveli and Daman and Diu</option>
                            <option value="Delhi" {{ $LeadData->StateName == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                            <option value="Goa" {{ $LeadData->StateName == 'Goa' ? 'selected' : '' }}>Goa</option>
                            <option value="Gujarat" {{ $LeadData->StateName == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                            <option value="Haryana" {{ $LeadData->StateName == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                            <option value="Himachal Pradesh" {{ $LeadData->StateName == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                            <option value="Jammu and Kashmir" {{ $LeadData->StateName == 'Jammu and Kashmir' ? 'selected' : '' }}>Jammu and Kashmir</option>
                            <option value="Jharkhand" {{ $LeadData->StateName == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                            <option value="Karnataka" {{ $LeadData->StateName == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                            <option value="Kerala" {{ $LeadData->StateName == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                            <option value="Ladakh" {{ $LeadData->StateName == 'Ladakh' ? 'selected' : '' }}>Ladakh</option>
                            <option value="Lakshadweep" {{ $LeadData->StateName == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                            <option value="Madhya Pradesh" {{ $LeadData->StateName == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                            <option value="Maharashtra" {{ $LeadData->StateName == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                            <option value="Manipur" {{ $LeadData->StateName == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                            <option value="Meghalaya" {{ $LeadData->StateName == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                            <option value="Mizoram" {{ $LeadData->StateName == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                            <option value="Nagaland" {{ $LeadData->StateName == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                            <option value="Odisha" {{ $LeadData->StateName == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                            <option value="Puducherry" {{ $LeadData->StateName == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
                            <option value="Punjab" {{ $LeadData->StateName == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                            <option value="Rajasthan" {{ $LeadData->StateName == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                            <option value="Sikkim" {{ $LeadData->StateName == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                            <option value="Tamil Nadu" {{ $LeadData->StateName == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                            <option value="Telangana" {{ $LeadData->StateName == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                            <option value="Tripura" {{ $LeadData->StateName == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                            <option value="Uttar Pradesh" {{ $LeadData->StateName == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                            <option value="Uttarakhand" {{ $LeadData->StateName == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                            <option value="West Bengal" {{ $LeadData->StateName == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                        </select>
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="StateName" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->StateName }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>                    
                    <div class="col-mc" data-dialog="FkFDshc">
                        <p class="f-bold general-c yNVN2Wo">Staff</p>
                        {{-- @if ($LeadData->NoOfUniforms != "0" && $LeadData->NoOfUniforms != "") 
                            <p class="l3Z0H40 source_name">{{ $LeadData->NoOfUniforms }}</p>
                        @endif --}}
                        <input type="text" value="{{ $LeadData->NoOfUniforms }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="NoOfUniforms" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->NoOfUniforms }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                                   
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Create On</p>
                        <p class="l3Z0H40 create_on">{{ \Carbon\Carbon::parse($LeadData->CreatedOn)->format('d M Y h:i A') }}<br/>By {{ $LeadData->CreatedBy }}</p>
                    </div>
                    <div class="col-mc">
                        <p class="f-bold general-c yNVN2Wo">Updated On</p>
                        <p class="l3Z0H40 updated_on">{{ \Carbon\Carbon::parse($LeadData->UpdatedOn)->format('d M Y h:i A') }}<br/>By {{ $LeadData->UpdatedBy }}</p>
                    </div>
                    <div class="col-mc address-col" data-dialog="FkFDshc" >
                        <p class="f-bold general-c yNVN2Wo">Address</p>
                        {{-- @if ($LeadData->FullAddress != "") 
                            <p class="l3Z0H40 source_name">{{ $LeadData->FullAddress }}</p>
                        @endif --}}
                        <input type="text" value="{{ $LeadData->FullAddress }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="FullAddress" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->FullAddress }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-mc address-col" data-dialog="FkFDshc" >
                        <p class="f-bold general-c yNVN2Wo">Additional Note</p>
                        {{-- @if ($LeadData->AdditionalNote != "") 
                            <p class="l3Z0H40 source_name">{{ $LeadData->AdditionalNote }}</p>
                        @endif --}}
                        <input type="text" value="{{ $LeadData->AdditionalNote }}" readonly class="inventory-input">
                        <button class="edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--iconamoon" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="iconamoon:edit"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 16l-1 4l4-1L19.586 7.414a2 2 0 0 0 0-2.828l-.172-.172a2 2 0 0 0-2.828 0zM15 6l3 3m-5 11h8"></path></svg>
                        </button>
                        <div class="action-btns" style="display: none;">
                            <button class="done-btn save_data" data-type="AdditionalNote" data-attr="{{ $LeadData->LeadUniqueID }}" data-old="{{ $LeadData->AdditionalNote }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="#ffffff" d="M9.84 17.08a1 1 0 0 1-.707-.293l-3.84-3.84a1 1 0 1 1 1.414-1.414l3.133 3.133l7.453-7.453a1 1 0 0 1 1.414 1.414l-8.16 8.16a1 1 0 0 1-.707.293"/></svg>
                            </button>
                            <button class="cancel-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 32 32"><path fill="#ffffff" d="M24.879 2.879A3 3 0 1 1 29.12 7.12l-8.79 8.79a.125.125 0 0 0 0 .177l8.79 8.79a3 3 0 1 1-4.242 4.243l-8.79-8.79a.125.125 0 0 0-.177 0l-8.79 8.79a3 3 0 1 1-4.243-4.242l8.79-8.79a.125.125 0 0 0 0-.177l-8.79-8.79A3 3 0 0 1 7.12 2.878l8.79 8.79a.125.125 0 0 0 .177 0z" stroke-width="1" stroke="#ffffff"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-mc address-col" data-dialog="FkFDshc" >
                        <p class="f-bold general-c yNVN2Wo">2nd Mobile(Temporary)</p>
                        <input type="text" value="{{ $LeadData->mobile2 }}" readonly class="inventory-input">
                    </div>
                </div>
                <div class="tab-wrap">
                    <div class="tab-nav">
                        <button type="button" class="nav-li-tb active" onclick="showtab('tabledetail','contacts')">Add Contacts</button>
                    </div>
                    <div class="table-content">
                        <div class="tabs-gd" data-tabledetail="contacts">
                            <table class="contact_table">
                                <tbody>                        
                                    @foreach ($LeadData->contacthistorydata as $item)
                                        <tr>
                                            <td>{{ $item->LeadContactName }} ({{ $item->LeadContactDesignation }})</td>
                                            <td>{{ $item->LeadContactPhone }}</td>
                                            <td>{{ $item->LeadContactEmail }}</td>
                                            <td>
                                                <li><a href="javascript:void(0);" class="Update_contact_quick_action" data-attr='{{ $item->LeadContactHistoryID }}' data-name="{{ $item->LeadContactName }}" data-designation="{{ $item->LeadContactDesignation }}" data-phone="{{ $item->LeadContactPhone }}" data-email="{{ $item->LeadContactEmail }}"><i class="iconify" data-icon="iconamoon:edit"></i></a></li>
                                                @if (session('RoleID') == 1 || session('RoleID') == 2 || session('IsDelete') == 1)
                                                    <form action="{{ url('/contact-delete/'.$item->LeadContactHistoryID) }}" method="POST">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        <li>
                                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this record?')">
                                                                <i class="iconify" data-icon="material-symbols:delete-outline"></i>
                                                            </button>
                                                        </li>
                                                    </form>
                                                @endif
                                                {{-- IsDelete --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table> 
                            <div class="hiNEqgQ">
                                <div class="V0fehGJv">
                                    <form class="tmbYPPJC" id="formValidationExamples" name="formValidationExamples" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        <div class="full dltrt_ftrm" id="TextBoxContainer">
                                            <div class="full flex flex-gap-4 align-end mb-10 four-grid">
                                                <div class="form-group ">
                                                    <label for="txtLeadContactName"><b>Name*</b></label>
                                                    <input name="LeadContactName" type="text" id="txtLeadContactName" class="form-control medium" placeholder="John Doe" value="{{ old('LeadContactName') }}"/>
                                                </div>
                                                <div class="form-group ">
                                                    <label for="txtLeadContactDesignation"><b>Designation</b></label>
                                                    <input name="LeadContactDesignation" type="text" id="txtLeadContactDesignation" class="form-control medium" placeholder="VC" value="{{ old('LeadContactDesignation') }}"/>
                                                </div>
                                                <div class="form-group ">
                                                    <label for="txtLeadContactPhone"><b>Phone</b></label>
                                                    <input name="LeadContactPhone" type="tel" id="txtLeadContactPhone" onkeypress="return numeralsOnly(event)" placeholder="1234567890" class="form-control medium" maxlength="14" value="{{ old('LeadContactPhone') }}"/>
                                                </div> 
                                                <div class="form-group email">
                                                    <label for="txtLeadContactEmail"><b>Email</b></label>
                                                    <input name="LeadContactEmail" type="email" id="txtLeadContactEmail" placeholder="test@gmail.com" class="form-control full" value="{{ old('LeadContactEmail') }}"/>
                                                </div>
                                                <div class="btn-sbmt text-right save-btn">
                                                    <input type="hidden" id="hdnleadID" name="ContactleadID" value="{{ $LeadData->LeadUniqueID }}" />
                                                    <input type="hidden" id="hdnLeadContactHistoryID" name="LeadContactHistoryID" value="{{ old('LeadContactHistoryID') }}" />
                                                    <button type="submit" name="submitButton" class="btn medium" formaction="/add-new-contact" onclick="return PagecheckContactHistory();">Save</button>
                                                </div>
                                            </div>
                                        </div>                        
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="qck-dtl-secB">
                <div class="ttl-kjssoi">
                    <p class="f-medium general-d LgldxGE">Lead History</p>
                    <div class="back_icon flex align-center flex-gap-3">
                        <a href="/" class="btn small">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--eva" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="eva:home-outline"><path fill="#fff" d="M20.42 10.18L12.71 2.3a1 1 0 0 0-1.42 0l-7.71 7.89A2 2 0 0 0 3 11.62V20a2 2 0 0 0 1.89 2h14.22A2 2 0 0 0 21 20v-8.38a2.07 2.07 0 0 0-.58-1.44M10 20v-6h4v6Zm9 0h-3v-7a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v7H5v-8.42l7-7.15l7 7.19Z"></path></svg>
                        </a>
                        <a href="{{session('PreviousUrl')}}" class="btn small"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="m7.825 13l4.9 4.9q.3.3.288.7t-.313.7q-.3.275-.7.288t-.7-.288l-6.6-6.6q-.15-.15-.213-.325T4.426 12t.063-.375t.212-.325l6.6-6.6q.275-.275.688-.275t.712.275q.3.3.3.713t-.3.712L7.825 11H19q.425 0 .713.288T20 12t-.288.713T19 13z"/></svg> Back</a>
                    </div>
                </div>
                <div class="lead-history-list" id="BindHistrioy">
                    @foreach ($LeadData->history as $item)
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
                                    @php
                                        $colorMap = [
                                            'red' => '#FF0000',
                                            'green' => '#00A000',
                                            'blue' => '#1E5EFF',
                                        ];
                                        $color = $colorMap[$item->ColorName] ?? '#7e84a3';
                                    @endphp

                                    <p class="general-d {{ $item->ColorName }}" 
                                    style="color: {{ $item->ColorName ? $color : 'inherit' }}">
                                        <b>Remark:</b> {!! $item->LeadHistoryMessage !!}
                                    </p>
                                @endif
                                <p class="general-d mJomifU"><span>{{ $item->CreatedBy }}</span> | {{ \Carbon\Carbon::parse($item->CreatedOn)->format('d M Y h:i A') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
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
                        <input type="text" name="DateRangeForApply" id="txtDateRangeForApply" class="form-control medium date" placeholder="Date">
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
                    <textarea name="StatusLeadMessage" id="txtLeadMessageStatus" class="form-control" height="63" placeholder="Add a note"></textarea>
                    <div class="btn-wrap">
                        <input type="hidden" id="hdnDateValidation" name="DateValidation" />           
                        <input type="hidden" id="hdnleadID" name="leadID" value="{{ $LeadData->LeadUniqueID }}" />
                        <input type="hidden" id="hdnLeadStatusID" name="LeadStatusID" value="" />
                        <input type="hidden" id="hdnLeadStatusName" name="LeadStatusName" value="" />
                        <input type="hidden" id="hdnColorName" name="ColorName" value="" />
                        <button type="button" class="close-dialog btn small btn-btn cancel_lead_status">Cancel</button>
                        <button type="submit"  formaction="/upd-lead-status" class="btn small change_lead_status" onclick="return PagecheckUpdateStatus();">Save</a>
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
                        <input type="hidden" id="hdnForleadID" name="ForleadID" value="{{ $LeadData->LeadUniqueID }}" />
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
                        <input type="hidden" id="hdnCategoryleadID" name="CategoryleadID" value="{{ $LeadData->LeadUniqueID }}" />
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
                            <input type="hidden" id="hdnNewleadID" name="NewleadID" value="{{ $LeadData->LeadUniqueID }}" />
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
<dialog data-model="show_lead_type">
    <div class="dialog-wrapper change_lead_pop">
        <form class="lead-status-pop" id="formChangeLeadFor" name="formChangeLeadFor" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Lead Source</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead">
                    @php
                        $selectedSourceID = old('lead-radio-source'); // previously selected Type ID
                    @endphp
                    @foreach($LeadTypeAdd as $data)
                        <div class="ld-col radio-label show_cat" data-attr="{{ $data->LeadTypeID }}">
                            <input type="radio"
                                   class="red_chk_source"
                                   name="lead-radio-source"
                                   id="rdo_{{ $data->LeadTypeID }}"
                                   value="{{ $data->LeadTypeID }}"
                                   data-attr="{{ $data->LeadTypeID }}"
                                   data-name="{{ $data->LeadTypeName }}"
                                   {{ $selectedSourceID == $data->LeadTypeID ? 'checked' : '' }} />
                            <span class="radio-dot"></span>
                            <label for="rdo_{{ $data->LeadTypeID }}">{{ $data->LeadTypeName }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="subt-wrp">
                    <div class="btn-wrap">
                        <input type="hidden" id="hdnTypeleadID" name="TypeleadID" value="{{ $LeadData->LeadUniqueID }}" />
                        <input type="hidden" id="hdnTypeLeadType" name="TypeLeadType" value="{{ old('TypeLeadType') }}" />
                        <input type="hidden" id="hdnTypeLeadName" name="TypeLeadName" value="{{ old('TypeLeadName') }}" />
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" formaction="/upd-lead-type" class="btn small" onclick="return PagecheckUpdateLeadType();">Save</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog data-model="show_lead_segment">
    <div class="dialog-wrapper change_lead_pop">
        <form class="lead-status-pop" id="formChangeLeadFor" name="formChangeLeadFor" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="title-up">
                <p>Change Lead Segment</p>
            </div>
            <div class="wrap-div-sec">
                <div class="div-sec-lead">
                    @php
                        $selectedSegmentID = old('lead-radio-segment'); // previously selected Type ID
                    @endphp
                    @foreach($ProductForAdd as $data)
                        <div class="ld-col radio-label show_cat" data-attr="{{ $data->ProductID }}">
                            <input type="radio"
                                   class="red_chk_segment"
                                   name="lead-radio-segment"
                                   id="rdo_{{ $data->ProductID }}"
                                   value="{{ $data->ProductID }}"
                                   data-attr="{{ $data->ProductID }}"
                                   data-name="{{ $data->ProductName }}"
                                   {{ $selectedSegmentID == $data->ProductID ? 'checked' : '' }} />
                            <span class="radio-dot"></span>
                            <label for="rdo_{{ $data->ProductID }}">{{ $data->ProductName }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="submt-task-rw">
                <div class="subt-wrp">
                    <div class="btn-wrap">
                        <input type="hidden" id="hdnSegmentleadID" name="SegmentleadID" value="{{ $LeadData->LeadUniqueID }}" />
                        <input type="hidden" id="hdnSegmentProduct" name="SegmentLeadSegment" value="{{ old('SegmentLeadSegment') }}" />
                        <input type="hidden" id="hdnSegmentLeadName" name="SegmentLeadName" value="{{ old('SegmentLeadName') }}" />
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" formaction="/upd-lead-segment" class="btn small" onclick="return PagecheckUpdateLeadSegment();">Save</button>
                    </div>
                </div>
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
            var PageType = @json(session('Type'));
            if(PageType != ""){ 
                if(PageType == "Contact"){ 
                    $('.nav-li-tb.active').removeClass('active').siblings().addClass('active');
                    $('.tabs-gd').hide();
                    $('.tabs-gd[data-tabledetail="contacts"]').show();
                }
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
            if(PageType != ""){                
                if(PageType == "Contact"){ 
                    $('.nav-li-tb.active').removeClass('active').siblings().addClass('active');
                    $('.tabs-gd').hide();
                    $('.tabs-gd[data-tabledetail="contacts"]').show();
                }
                else if(PageType == "Satus"){
                    var zIndexCounter = 7;
                    var dialogValue = 'show_lead_status';
                    var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];   
                    if (dialog) {
                        zIndexCounter++;
                        $(dialog).css('z-index', zIndexCounter);
                        dialog.show();
                    }
                }                
                else if(PageType == "Save"){
                    var zIndexCounter = 7;
                    var dialogValue = 'show_lead_status';
                    var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];   
                    if (dialog) {
                        zIndexCounter++;
                        $(dialog).css('z-index', zIndexCounter);
                        dialog.show();
                    }
                }
                else if(PageType == "LeadSource"){
                    var zIndexCounter = 7;
                    var dialogValue = 'show_lead_type';
                    var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];   
                    if (dialog) {
                        zIndexCounter++;
                        $(dialog).css('z-index', zIndexCounter);
                        dialog.show();
                    }
                } 
                else if(PageType == "LeadSegment"){
                    var zIndexCounter = 7;
                    var dialogValue = 'show_lead_segment';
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
    $(function () {
        $('.modal1_1').fadeOut(100);
    });

    $(".chk_color_name").click(function () {
        $('#hdnColorName').val($(this).attr('data-cls'));
    });

    $(".red_chk_change").click(function () {
        $('#hdnLeadStatusID').val($(this).attr('data-attr'));
        $('#hdnLeadStatusName').val($(this).attr('data-name'));
    });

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
        $('.red_chk_change[data-attr="'+$(this).attr('data-attr')+'"]').trigger('click');
        $('.hide_date').show();
        $('#hdnDateValidation').val('1');
    });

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
         
    $(".Update_contact_quick_action").click(function () {
        $('#hdnLeadContactHistoryID').val($(this).attr('data-attr'));
        $('#txtLeadContactName').val($(this).attr('data-name'));
        $('#txtLeadContactDesignation').val($(this).attr('data-designation'));
        $('#txtLeadContactPhone').val($(this).attr('data-phone'));
        $('#txtLeadContactEmail').val($(this).attr('data-email'));
    });

    function PagecheckContactHistory() {
        var txtPhoneContactUs = document.getElementById("txtLeadContactPhone").value;
        var txtLeadContactEmail = document.getElementById("txtLeadContactEmail").value;
        if (!req(document.getElementById("txtLeadContactName"), "Please enter full name."))
            return false;
        //if (!req(document.getElementById("txtLeadContactDesignation"), "Please enter designation."))
            //return false;
        //if (!req(document.getElementById("txtLeadContactPhone"), "Please enter valid mobile no."))
            //return false;
         if (txtPhoneContactUs.length > 0) {
            if (txtPhoneContactUs.length < 10) {
                alert("Please enter 10 digits mobile number.");
                document.getElementById("txtLeadContactPhone").focus();
                return false;
            }
        }
        if (txtLeadContactEmail.length > 0) {
            if (!isEmail(document.getElementById("txtLeadContactEmail"), "Please enter correct email id."))
            return false;
        }
    }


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

    $(".chkshift").click(function () {
        $('#hdnNewloginID').val($(this).attr('value'));
        $('#hdnFullName').val($(this).attr('data-name'));
    });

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

    $(".red_chk_source").click(function () {
        $('#hdnTypeLeadType').val($(this).attr('data-attr'));
        $('#hdnTypeLeadName').val($(this).attr('data-name'));
    });

    function PagecheckUpdateLeadType() {
        const leadID = document.getElementById('hdnTypeleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        const LeadStatusID = document.getElementById('hdnTypeLeadType').value;
        if (!LeadStatusID) {
            alert("Please select a source.");
            return false;
        }
        // ✅ All good
        return true;
        $('.modal1_1').fadeIn(100);
    }

    $(".red_chk_segment").click(function () {
        $('#hdnSegmentProduct').val($(this).attr('data-attr'));
        $('#hdnSegmentLeadName').val($(this).attr('data-name'));
    });

    function PagecheckUpdateLeadSegment() {
        const leadID = document.getElementById('hdnSegmentleadID').value;
        if (!leadID || leadID == "0") {
            alert("Please select a lead.");
            return false;
        }
        const LeadStatusID = document.getElementById('hdnSegmentProduct').value;
        if (!LeadStatusID) {
            alert("Please select a source.");
            return false;
        }
        // ✅ All good
        return true;
        $('.modal1_1').fadeIn(100);
    }

</script>
<script type="text/javascript">
    $('#StateNameDD').select2().prop('disabled', true);
    // Edit button click
    $('.edit-btn').on('click', function () {
        $('#StateNameDD').prop('disabled', false);  // enable select
        $('#StateNameDD').select2();
        $(this).siblings('.inventory-input').prop('readonly', false);
        $(this).siblings('.inventory-input').focus();
        $(this).hide();
        $(this).siblings('.action-btns').css('display', 'inline');
    });

    // Cancel button click
    $('.cancel-btn').on('click', function () {
        $(this).closest('.action-btns').siblings('.inventory-input').prop('readonly', true);
        $(this).closest('.action-btns').css('display', 'none');
        $(this).closest('.action-btns').siblings('.edit-btn').show();
    });
</script>
<script type="text/javascript">
    $(".save_data").click(function () {
        var attr = $(this).attr("data-attr");
        var type = $(this).attr("data-type");
        var oldValue = $(this).attr("data-old"); // store old value in HTML attribute
        var newValue = $(this).parent().siblings(".inventory-input").val();
        if(type == "StateName"){
            newValue = $('#StateNameDD').val();
        }else{
            newValue = $(this).parent().siblings(".inventory-input").val();
        }
        $.ajax({
            url: "/update-lead-data", // your Laravel route
            type: "POST",
            data: {
                attr: attr,
                type: type,
                old_value: oldValue,
                new_value: newValue,
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            beforeSend: function () {
                $(".modal1_1").fadeIn(100);
            },
            success: function (response) {
                $('.modal1_1').fadeOut(100);
                if (response.success) {
                    var Error_Type = "success";
                    var Error_Msg = response.message;
                    if (Error_Msg !== "") {
                        message(Error_Msg, Error_Type);
                    }
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }
            },
            error: function (xhr) {
                $(".modal1_1").fadeOut(100);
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
                        message(Error_Msg, Error_Type);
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
</script>
@endsection