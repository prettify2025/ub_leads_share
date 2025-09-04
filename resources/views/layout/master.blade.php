<!DOCTYPE html>
<html lang="en">
<head runat="server">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Uniform Bucket CRM Web Portal | Dashboard</title>
    <link rel="shortcut icon" href="/assets/img/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="/assets/fonts/font.css" />
    <!-- Select 2 css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- datepicker css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.css" integrity="sha512-rBi1cGvEdd3NmSAQhPWId5Nd6QxE8To4ADjM2a6n0BrqQdisZ/RPUlm0YycDzvNL1HHAh1nKZqI0kSbif+5upQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- datatable css -->
    <link rel="stylesheet" href="/assets/css/datatables.min.css" />
    <!-- Style css -->
    <link rel="stylesheet" href="/assets/sass/style.css" />
    <style>
        .Open_Data{display:none; !important}
        html, body {
            -webkit-user-select: text; /* Disable text selection */
            -webkit-touch-callout: text; /* Disable text callout */
            -webkit-user-drag: none; /* Disable dragging */
        }

      /* Blur effect when taking screenshots (for certain tools) */
      @media (forced-colors: active) {
        body {
          filter: blur(10px);
        }
      }
    </style>
    <!-- Jquery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Iconify -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/iconify/2.0.0/iconify.min.js" integrity="sha512-lYMiwcB608+RcqJmP93CMe7b4i9G9QK1RbixsNu4PzMRJMsqr/bUrkXUuFzCNsRUo3IXNUr5hz98lINURv5CNA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- DatePicker -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <!-- Data Tables -->
    <script type="text/javascript" src="/assets/js/datatables.min.js"></script>
    <!-- Main Js -->
    <script type="text/javascript" src="/assets/js/main.js"></script>
    <script type="text/javascript" src="/assets/js/Validation.js"></script>
</head>
<body>
    @if(session('loginID'))
        @php
            $CategoryControllerData = new \App\Http\Controllers\OtheController();
            $FooterData = $CategoryControllerData->SelectNotification();
            $NotificationModel = $FooterData['NotificationModel'];
            $NotificationModelZero = $FooterData['NotificationModelCountWithZero'];
        @endphp
    @else
        <script>
            window.location.href = "{{ url('/login') }}";
        </script>
    @endif
    @if(session('fail_password'))
        <div class="alert alert-danger">
            {{ session('fail') }}
        </div>
        <script>
            var dialogValue = "change_password";
            var dialog = $('dialog[data-model="' + dialogValue + '"]')[0];        
            if (dialog) {
                zIndexCounter++;
                $(dialog).css('z-index', zIndexCounter);
                dialog.show();
            }
        </script>
    @endif
    @php $role = session('RoleID'); @endphp
    <div class="loader-model modal1_1" style="display:none;"><span class="loader"></span></div>
    <header>                 
        <div class="header-wrapper">
            <div class="colA">
                <a href="/dashboard" class="logo">
                    <img src="/assets/img/logo.png" alt="LMS" style="height: 64px;"/>
                </a>
            </div>
            <div class="colB">
                <ul>
                    <li>
                        <div class="search_wrapper">
                            <div class="search_wrap">
                                <div class="search_input_wrap">
                                    <input type="text" name="search" class="search_input" placeholder="Search Company, Phone" id="" />
                                    <button type="button" class="search_btn"><img src="assets/icon/search-black.svg" class="search-open-img" alt="" /> <img src="assets/icon/close.svg" class="search-close-img" style="display: none;" alt="" /></button>
                                </div>
                                <div class="search_dropdown_menu">
                                    <div class="dropdown_wrap">
                                        <div class="dropdown_data" id="BindSerchData"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @if (!empty($NotificationModel) && count($NotificationModel) != "0")
                        <li><div class='notification-div update_data' data-dialog='show_notification'><img src='assets/icon/notification.svg' alt=''><span class="show_count">{{ $NotificationModelZero }}</span></div></li> 
                    @else
                        <li><div class='notification-div'><img src='assets/icon/notification.svg' alt=''><span>0</span></div></li>
                    @endif
                    <li>
                        <div class="dropdown-wrap inline-flex align-center">
                            <div class="user-ico">
                                @if (!empty(session('Image')))
                                    <img src="{{ asset('OnlineImages/UserImages/' . session('Image')) }}" alt="User Image" />
                                @else
                                    <span>{{ session('NameKeywords') }}</span>
                                @endif
                            </div>
                            <div data-dropdown>
                                <span class="title">{{session('FullName')}}</span>                                        
                                <span class="design-ekgrgb">{{session('RoleName')}}</span>
                                <div class="dropdown-menu">
                                    <ul>
                                        {{-- @if ($role != "1")
                                            <li><a href='/my-profile'>My Profile</a></li>
                                        @endif --}}
                                        @if ($role == "1" || $role == "2")
                                            <li><a href="javascript:void(0);" data-dialog="change_password">Change Password</a></li>
                                        @endif
                                        <li><a href="/logout" onclick="return confirm('Are you sure you want to log out?')">Log Out</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <aside>
        <div class="aside-wrap">
            <div class="aside-col">
                <ul class="Header_nav_Active">
                    @if ($role == "1")
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/manage-leads-enquiry' class="{{ 'manage-leads-enquiry' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='solar:chart-linear'></i>Leads</a></li>
                        <li><a href='/manage-user-list' class="{{ 'manage-user-list' == request()->path() || 'add-upd-user-list' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='ph:user'></i>User</a></li>
                        <li><a href='/activity-logs' class="{{ 'activity-logs' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='tabler:message'></i>Activity</a></li>
                        <li class='hasDropdown' data-position='right'>
                            <a href='javascript:void(0)' class="{{ 'manage-segments' == request()->path() || 'add-upd-segment' == request()->path() || 'manage-source' == request()->path() || 'add-upd-source' == request()->path() || 'manage-categorys' == request()->path() || 'add-upd-category' == request()->path() || 'manage-leads-status' == request()->path() || 'add-upd-lead-status' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='subway:four-box'></i>Create</a>
                            <div class='hasDropdown-menu-wrap' data-tooltip=''>
                                <div class='hasDropdown-menu'>
                                    <ul>
                                        <li><a href='/manage-segments'>Segments</a></li>
                                        <li><a href='/manage-source'>Source</a></li>
                                        <li><a href='/manage-categorys'>Category</a></li>
                                        {{-- <li><a href='/manage-leads-status'>Status</a></li> --}}
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li><a href='/manage-announcements' class="{{ 'manage-announcements' == request()->path() ||  'add-upd-announcement' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='streamline-plump:announcement-megaphone'></i>Announcement</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @elseif ($role == "2")
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/manage-leads-enquiry' class="{{ 'manage-leads-enquiry' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='solar:chart-linear'></i>Leads</a></li>
                        <li><a href='/activity-logs' class="{{ 'activity-logs' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='tabler:message'></i>Activity</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @elseif ($role == "3")
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/manage-leads-enquiry' class="{{ 'manage-leads-enquiry' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='solar:chart-linear'></i>Leads</a></li>
                        <li><a href='/activity-logs' class="{{ 'activity-logs' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='tabler:message'></i>Activity</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @elseif ($role == "4")
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/manage-leads-enquiry' class="{{ 'manage-leads-enquiry' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='solar:chart-linear'></i>Leads</a></li>
                        <li><a href='/activity-logs' class="{{ 'activity-logs' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='tabler:message'></i>Activity</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @elseif ($role == "5")
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/manage-leads-enquiry' class="{{ 'manage-leads-enquiry' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='solar:chart-linear'></i>Leads</a></li>
                        <li><a href='/activity-logs' class="{{ 'activity-logs' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='tabler:message'></i>Activity</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @else
                        <li><a href='/dashboard' class="{{ 'dashboard' == request()->path() ? 'active':'' }}"><i class='iconify' data-icon='eva:home-outline'></i>Home</a></li>
                        <li><a href='/logout' onclick="return confirm('Are you sure you want to log out?')"><i class='iconify' data-icon='hugeicons:logout-04'></i>Log Out</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </aside>
    <button type="button" class="aside-collapse-btn hide_menu" data-login-id="{{ session('loginID') }}" data-menu="{{ session('MenuHide') }}" ><i class="iconify" data-icon="ic:round-play-arrow"></i></button>
    <main>@yield('content')</main>
    @if ($role == "1" || $role == "2")
    <dialog data-model="change_password">
        <div class="dialog-wrapper">
            <form action="/change-password" method="post"  class="lead-status-pop model-pop-medium">
                @csrf
                <div class="title-up">
                    <p>Change Password</p>
                    <div class="col-se">
                        <button type="button" class="close-dialog change_password_close_dialog"> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--material-symbols-light" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24" data-icon="material-symbols-light:close" > <path fill="currentColor" d="m6.4 18.308l-.708-.708l5.6-5.6l-5.6-5.6l.708-.708l5.6 5.6l5.6-5.6l.708.708l-5.6 5.6l5.6 5.6l-.708.708l-5.6-5.6z"></path> </svg> </button>
                    </div>
                </div>
                <div class="form-sec-crt-tsk card-body">
                    <div class="form-wrap">
                        <div class="form form-2">
                            <div class="form-group full">
                                <label for="txtOldPassword">Old Password*</label>
                                <div class="password-wrap">
                                    <input type="password" id="txtOldPassword" class="form-control medium" placeholder="Old Password" name="oldPassword" value="{{old('oldPassword')}}" />
                                    <button class="show-hide-password" type="button">
                                        <img src="assets/icon/eye.svg" alt="" />
                                        <img src="assets/icon/eye-disable.svg" alt="" style="display: none;" />
                                    </button>
                                </div>
                            </div>
                            <div class="form-group full">
                                <label for="txtNewPassword">New Password*</label>
                                <div class="password-wrap">
                                    <input type="password" id="txtNewPassword" class="form-control medium" placeholder="New Password" name="newPassword" value="{{old('newPassword')}}" />
                                    <button class="show-hide-password" type="button">
                                        <img src="assets/icon/eye.svg" alt="" />
                                        <img src="assets/icon/eye-disable.svg" alt="" style="display: none;" />
                                    </button>
                                </div>
                            </div>
                            <div class="form-group full">
                                <label for="txtConfirmPassword">Confirm Password*</label>
                                <div class="password-wrap">
                                    <input type="password" id="txtConfirmPassword" class="form-control medium" placeholder="Confirm Password" name="newPassword_confirmation" value="{{old('newPassword_confirmation')}}" />
                                    <button class="show-hide-password" type="button">
                                        <img src="assets/icon/eye.svg" alt="" />
                                        <img src="assets/icon/eye-disable.svg" alt="" style="display: none;" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="submt-task-rw">
                    <div class="btn-wrap">
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" class="btn small" onclick="return pagecheckChangePassword();" style="margin-bottom: 8px; margin-left: 10px;">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </dialog>
    @endif
    @if (!empty($NotificationModel) && count($NotificationModel) != "0")
    <dialog data-model="show_notification" class="notification-model">
        <div class="notification-div-wrap">
            <div class="ydpqo flex">
                <div class="colA">
                    <h6>Notifications</h6>
                </div>
                <div class="colB ml-auto flex align-center">
                    {{-- <a href="/notification" class="btn medium">View All</a> --}}
                    <button type="button" class="close-dialog close-medium"><i class="iconify" data-icon="material-symbols-light:close"></i></button>
                </div>
            </div>
            <div class="ubcnw">
                <div class="tab-nav">
                    <button type="button" class="nav-li-tb active" onclick="showtab('noti','whatsapp')">Notification</button>
                </div>
                <div class="yuflq" data-noti="whatsapp">
                    <div class="lead-history-list">
                        @foreach($NotificationModel as $data)
                            <div class="lead-his">
                                <i class="iconify" data-icon="basil:notification-outline"></i>
                                <div class="inf">
                                    <div class="flex justify-between align-center">
                                        <p class="f-bold general-c">{{ $data->PushNotificationTitle }}</p>
                                        <p class="general-d tiegf"><span>{{ $data->notificationaddby->FullName }}</span> | <b>{{ $data->notificationaddby->PhoneNo }}</b></p>
                                    </div>
                                    <p class="general-d VnvZQ2g">{!! $data->PushNotificationMessage !!}</p>
                                    <ul class="onqwn">
                                        <!-- <li><b>Sent :</b> {{ \Carbon\Carbon::parse($data->PostedDate)->diffForHumans() }}</li>
                                        | -->
                                        <li><b class="gray">Delivered :</b> {{ \Carbon\Carbon::parse($data->PostedDate)->format('d M Y h:i A') }}</li>
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </dialog>
    @endif
    <dialog data-model="meetingPop" class="meetingPop">
        <div class="dialog-wrapper">
            <div class="lead-status-pop model-pop-medium">
                <div class="title-up">
                    <p class="change_text">Meeting Schedule</p>
                    <div class="col-se">
                        <button type="button" class="close-dialog add_upd_Reminder_close_dialog">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                aria-hidden="true"
                                role="img"
                                class="iconify iconify--material-symbols-light"
                                width="1em"
                                height="1em"
                                preserveAspectRatio="xMidYMid meet"
                                viewBox="0 0 24 24"
                                data-icon="material-symbols-light:close"
                            >
                                <path fill="currentColor" d="m6.4 18.308l-.708-.708l5.6-5.6l-5.6-5.6l.708-.708l5.6 5.6l5.6-5.6l.708.708l-5.6 5.6l5.6 5.6l-.708.708l-5.6-5.6z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="card-body" id="BindMeeting"></div>
                {{-- <div class="submt-task-rw">
                    <div class="btn-wrap">
                        <button type="button" class="close-dialog btn small btn-btn">Cancel</button>
                        <button type="submit" class="btn small btn_save_action" style="margin-bottom: 8px; margin-left: 10px;" onclick="return PagecheckAddReminder();">Save</button>
                    </div>
                </div> --}}
            </div>
        </div>
    </dialog>
    <div class="dropdown-select-menu"></div>
    <input type="hidden" id="hndSnoozID" name="SnoozID" />
    <input type="hidden" id="hndMenuID" name="MenuID" />
    <input type="hidden" id="hdnErrorType" name="ErrorType" />
    <input type="hidden" id="hdnErrorMsg" name="ErrorMsg" />
    <input type="hidden" id="togglesidebar" name="togglesidebar" value="{{ session('MenuHide') }}" />
    <script type="text/javascript">
            //show_count update_data

        $(".update_data").click(function () {
            $.ajax({
                url: `/read-now`,
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'Done') {
                        $('.show_count').text('0');
                    }
                },
                error: function (xhr) {
                    console.error("Reminder fetch error:", xhr.responseText);
                }
            });
        });

        $('input.search_input').on('keyup change', function () {
             const inputValue = $.trim($(this).val());
             const notFoundMessage = `<a href="javascript:;" class="searched_pro"> <div class="team_col"> <div class="user-ico"> <span>NA</span> </div> <div class="info"> <h6>${inputValue}</h6> <p>Not Found!</p> </div> </div> </a>`;
             $.ajax({
                url: '/lead-search/' + inputValue,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var newData = Array.isArray(data) ? data : JSON.parse(Object.values(data)[0]);
                    var Search_List = "";
                    if (newData.length === 0) {
                        $('.search_dropdown_menu').show();
                        $('#BindSerchData').html(notFoundMessage);
                    }
                    else {
                        newData.forEach((item, index) => {
                            Search_List += `<a href="/manage-leads-enquiry-deatils?lead=${item.LeadUniqueID}" class="searched_pro">
                                                <div class="team_col">
                                                    <div class="user-ico"><span>${ item.LeadCompanyName .split(' ') .map(word => word.charAt(0).toUpperCase()) .slice(0, 2) .join('') }</span></div>
                                                    <div class="info">
                                                        <h6>${item.LeadCompanyName}</h6>
                                                        <p>LeadID: ${item.LeadUniqueID}</p>
                                                    </div>
                                                </div>
                                            </a>`;
                        });
                    }
                    $('#BindSerchData').html(Search_List);
                    $('.search_dropdown_menu').show();
                },
                error: function() {
                    $('.search_dropdown_menu').show();
                    $('#BindSerchData').html(notFoundMessage);
                }
            });
        });
    </script>
    <script type="text/javascript">
        if(location.search == "") {
            $('.reset_data').addClass('d_none');
        }
        else{
            $('.reset_data').removeClass('d_none');
        }
        $(function () {
            let sidebar = $('#togglesidebar').val();
            if (sidebar === '0') {
                $('.aside-collapse-btn, aside, :root').addClass('collapse');
            } else if (sidebar === '1') {
                $('.aside-collapse-btn, aside, :root').removeClass('collapse');
            }

            $('.aside-collapse-btn').on('click', function() {
                $(this).toggleClass('collapse');
                $('aside, :root').toggleClass('collapse');
                $('#togglesidebar').val((i, val) => val === '0' ? '1' : '0');
            });
        });
        $(document).on('click', '.hide_menu', function () {
            const loginID = $(this).data('login-id');
            const currentMenuState = $(this).data('menu'); // 1 = visible, 0 = hidden
            const newMenuState = currentMenuState == 1 ? 0 : 1;

            $.ajax({
                url: '/update-menu-hide',
                method: 'POST',
                data: {
                    loginID: loginID,
                    menuHide: newMenuState,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        // Optionally update button state/UI
                        $('.hide_menu').data('menu', newMenuState);
                        location.reload(); // or update DOM to reflect the change
                    }
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(function () {
            $.fn.toggleType = function (type1, type2) {
                return this.each(function () {
                    $(this).attr('type', function (_, type) {
                        return type === type1 ? type2 : type1;
                    });
                });
            };
            $('.show-hide-password').click(function () {
                $(this).find('img').toggle();
                $('#txtPasswords').toggleType('password', 'text');
            });
        });        

        function TokenSaveForPushNotification(Token) {
            const userIDs = Token;
            $.ajax({            
                url: `/save/push-notification-token?userIDs=${userIDs}`,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log("Chart Data");           
                },
                error: function(xhr) {
                    console.error("Error loading chart:", xhr.responseText);
                }
            });
        }
    </script>
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
        import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "AIzaSyBersROrs76w0tybRvA8TZzcDV4RjZikT4",
            authDomain: "ub-leads-app.firebaseapp.com",
            projectId: "ub-leads-app",
            messagingSenderId: "509206624943",
            appId: "1:509206624943:web:8c7433ab9ec8eb9eb8725a"
        };

        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Register service worker and get FCM token
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/assets/js/firebase-messaging-sw.js')
            .then(async (registration) => {
                console.log('✅ Service Worker registered:', registration);

                const permission = await Notification.requestPermission();
                if (permission === 'granted') {
                const currentToken = await getToken(messaging, {
                    vapidKey: "BMQngo7MOdQbbwG1Rxj3woQoqvS0-7ETX0M9rBrPJkvM886sS06ouVNM7FXbK57rHcK8MDYZFHl37kZPPMatRQU",
                    serviceWorkerRegistration: registration
                });

                if (currentToken) {
                    console.log("📱 FCM Token:", currentToken);
                    TokenSaveForPushNotification(currentToken); // Your custom function to store the token
                } else {
                    console.warn("⚠️ Failed to get FCM token.");
                }
                } else {
                    console.warn("❌ Notification permission denied.");
                }
            })
            .catch((err) => {
                console.error("❌ Service Worker registration failed:", err);
            });
        }

        // Handle foreground messages and show native notification
        onMessage(messaging, (payload) => {
            //console.log("📩 Foreground message received:", payload);
            const title = payload.notification?.title || "New Notification";
            const body = payload.notification?.body || "";
            // Show native notification
            if (Notification.permission === 'granted') {
                navigator.serviceWorker.getRegistration().then(function(reg) {
                    if (reg) {
                    reg.showNotification(title, {
                        body: body,
                        icon: 'https://uniformbucketlms.prettifygroup.com/assets/img/favicon.png',
                        data: {
                        click_action: payload.data?.click_action || '/'
                        }
                    });
                    } else {
                    // fallback
                    new Notification(title, {
                        body: body,
                        icon: 'https://uniformbucketlms.prettifygroup.com/assets/img/favicon.png',
                        data: {
                        click_action: payload.data?.click_action || '/'
                        }
                    });
                    }
                });
            }

            // Also show UI message via your custom method (if needed)
            // if (typeof message === 'function' && body) {
            //     message(body, "success");
            // }
        });
    </script>    
    <script type="text/javascript">
        function renderReminderCard(reminder) {
            const dateObj = new Date(reminder.PostedDate);
            const day = String(dateObj.getDate()).padStart(2, '0');
            const monthYear = dateObj.toLocaleString('default', { month: 'long', year: 'numeric' });
            const startTime = new Date(reminder.PostedDate).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            return `
                <div class="meet">
                    <div class="date">
                        <span>${day}</span>
                        <p class="mon">${monthYear}</p>
                    </div>
                    <div class="details">
                        <p class="title">${reminder.ReminderTitle || 'Meeting'}</p>
                        <p>${reminder.ReminderDescription || ''}</p>
                        <p>${startTime}</p>
                         <div class="btn-wrap">
                            <button type="button" class="btn small btn-btn close-dialog stop_here" data-attr="${reminder.ReminderID}">Stop</button>
                            <button type="submit" class="btn small close-dialog snooz_here" data-attr="${reminder.ReminderID}">Snooz</button>
                        </div>
                    </div>
                </div>
            `;
        }

        function AutoSchedulerReminderSnooz() {
            //alert("Hello");
            $.ajax({
                url: `/auto-scheduler-fetch-snooz-reminder`,
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success' && response.count > 0) {
                        const container = document.getElementById('BindMeeting');
                        container.innerHTML = ''; // Clear previous
                        response.data.forEach(reminder => {
                            container.innerHTML += renderReminderCard(reminder);
                        });
                        $('.meetingPop[data-model="meetingPop"]').attr('open', true);
                    }
                },
                error: function (xhr) {
                    console.error("Reminder fetch error:", xhr.responseText);
                },
                complete: function () {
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
                    $(".stop_here").click(function () {
                        var id = $(this).attr("data-attr");
                        $.ajax({
                            url: `/stop-reminder/${id}`,
                            type: 'GET',
                            dataType: 'json',
                            success: function (response) {
                                if (response.status === 'success') {
                                    $('.meetingPop[data-model="meetingPop"]').attr('open', false);
                                }
                            },
                            error: function (xhr) {
                                console.error("Reminder fetch error:", xhr.responseText);
                            }
                        });
                    });
                    $(".snooz_here").click(function () {
                        var id = $(this).attr("data-attr");
                        $.ajax({
                            url: `/snooz-reminder/${id}`,
                            type: 'GET',
                            dataType: 'json',
                            success: function (response) {
                                if (response.status === 'success') {
                                    $('.meetingPop[data-model="meetingPop"]').attr('open', false);
                                }
                            },
                            error: function (xhr) {
                                console.error("Reminder fetch error:", xhr.responseText);
                            }
                        });
                    });
                }
            });
        }

        function getStartTime() {
            let stored = localStorage.getItem("firstLoadTime");
            if (!stored) {
                const now = Date.now();
                localStorage.setItem("firstLoadTime", now);
                return now;
            }
            return parseInt(stored);
        }

        function scheduleFunction() {
            const firstLoadTime = getStartTime();
            const now = Date.now();
            const timeSinceFirstLoad = now - firstLoadTime;

            const firstDelay = Math.max(0, (2 * 60 * 1000) - timeSinceFirstLoad); // Wait until 5 minutes from first load
            console.log("Time since first load:", timeSinceFirstLoad / 1000, "seconds");
            console.log("First delayed call in", firstDelay / 1000, "seconds");

            // Call once on first page load
            AutoSchedulerReminderSnooz();

            // Schedule next call for when 5 minutes have passed since first page load
            setTimeout(() => {
                AutoSchedulerReminderSnooz();
                // Then repeat every 3 minutes
                setInterval(AutoSchedulerReminderSnooz, 2 * 60 * 1000);
            }, firstDelay);
        }

        // Run it
        scheduleFunction();
        
    </script>
    @yield('script')
</body>
</html>