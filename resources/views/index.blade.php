<!DOCTYPE html>
<html lang="en">
<head runat="server">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uniform Bucket CRM Web Portal | Login</title>
    <link rel="shortcut icon" href="/assets/img/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="/assets/fonts/font.css" />
    <link rel="stylesheet" href="/assets/sass/style.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="/assets/js/main.js"></script>
    <script type="text/javascript" src="/assets/js/Validation.js"></script>
    <script type="text/javascript" src="assets/js/datatables.min.js"></script>
</head>
<body>
    <div class="login-wrapper">
        <div class="form-wrap">
            <div class="login-form" data-tab="login-form">
                <form class="model-body" action="{{ url('/login-now') }}" method="POST">
                     @csrf
                    <div class="logo"><img src="/assets/img/logo.png" alt="" /></div>
                    <div class="form">
                        <div class="form-group">
                            <label for="txtusername">User Name*</label>
                            <input type="text" class="form-control" id="txtusername" name="username" placeholder="Enter user name" value="{{ old('username') }}" autofocus />
                        </div>
                        <div class="form-group">
                            <label for="txtpassword">Password*</label>
                            <div class="password-wrap">
                                <input type="password" id="txtpassword" name="password" class="form-control" placeholder="Enter Password" />
                                <button class="show-hide-password" type="button">
                                    <img src="assets/icon/eye.svg" alt="" />
                                    <img src="assets/icon/eye-disable.svg" alt="" style="display: none;" />
                                </button>
                            </div>
                        </div>
                        <button id="btnForgotPassword" type="submit" name="submitButton" class="form-group btn w-100">Sign in</button>
                    </div>
                    <div class="register"><button class="reg-btn" type="button" onclick="showtab('tab','password-reset')">Forgot Password?</button></div>
                </form>
            </div>
            <div class="password-reset-form" data-tab="password-reset" style="display: none;">
                <div class="model-body">
                    <div class="title text-center">
                        <h3>Forgot Password</h3>
                        <p>We Will Help You Reset your Password</p>
                    </div>
                    <div class="form">
                        <div class="form-group"><label for="txtEmailID">Email*</label>
                            <input type="password" id="txtEmailID" name="EmailID" class="form-control" placeholder="Enter Email" />
                        </div>
                        <div class="form-group">
                            <button id="btnForgotPassword" type="submit" name="submitButton" class="btn w-100">Send Password</button>
                        </div>
                    </div>
                    <hr />
                    <div class="register gray"><p>Remembered your Password?</p></div>
                    <button type="button" class="back-to-sign btn btn-btn w-100" onclick="showtab('tab','login-form')">Back to Sign In</button>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="hdnErrorType" name="ErrorType" />
    <input type="hidden" id="hdnErrorMsg" name="ErrorMsg" />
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
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function () {
            var Error_Type = document.getElementById('<%= hdnErrorType.ClientID %>').value;
            var Error_Msg = document.getElementById('<%= hdnErrorMsg.ClientID %>').value;

            if (Error_Msg !== "") {

                message(Error_Msg, Error_Type);
            }
        });
        function pagecheckResetPassword() {
            if (!req(document.getElementById("txtEmailID"), "Please enter your email."))
                return false;
            if (!isEmail(document.getElementById("txtEmailID"), "Please enter your correct email id."))
                return false;
        }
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
                $('#txtpassword').toggleType('password', 'text');
            });
        });
    </script>
</body>
</html>