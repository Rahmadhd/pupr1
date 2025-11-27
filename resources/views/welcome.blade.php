<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trans('panel.site_title') }} - Login</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        
        .login-header h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .login-header .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .login-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            padding: 10px 15px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 5px;
            width: 100%;
            margin-top: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .form-check {
            margin-bottom: 20px;
        }
        
        .form-check-input {
            margin-top: 3px;
        }
        
        .form-check-label {
            font-weight: 500;
            color: #666;
            margin-left: 8px;
        }
        
        .forgot-password-link {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .forgot-password-link a {
            color: #667eea;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .forgot-password-link a:hover {
            color: #764ba2;
        }
        
        .alert {
            border-radius: 5px;
            border: none;
        }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e0e0e0;
            color: #667eea;
            border-left: none;
        }
        
        .input-group .form-control {
            border-right: none;
        }
        
        .input-group .form-control:focus ~ .input-group-text,
        .input-group:has(.form-control:focus) .input-group-text {
            border-color: #667eea;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="icon">
                <i class="fas fa-road"></i>
            </div>
            <h1>{{ trans('panel.site_title') }}</h1>
            <p>{{ trans('global.login') }}</p>
        </div>
        
        <div class="login-body">
            @if(session('message'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle"></i> {{ session('message') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">{{ trans('global.login_email') }}</label>
                    <div class="input-group">
                        <input id="email" name="email" type="email" 
                               class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" 
                               required autocomplete="email" autofocus 
                               placeholder="{{ trans('global.login_email') }}" 
                               value="{{ old('email', null) }}">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>
                        @if($errors->has('email'))
                            <div class="invalid-feedback" style="display: block;">
                                {{ $errors->first('email') }}
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">{{ trans('global.login_password') }}</label>
                    <div class="input-group">
                        <input id="password" name="password" type="password" 
                               class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" 
                               required placeholder="{{ trans('global.login_password') }}">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        @if($errors->has('password'))
                            <div class="invalid-feedback" style="display: block;">
                                {{ $errors->first('password') }}
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="form-check">
                    <input class="form-check-input" name="remember" type="checkbox" id="remember">
                    <label class="form-check-label" for="remember">
                        {{ trans('global.remember_me') }}
                    </label>
                </div>
                
                @if(Route::has('password.request'))
                    <div class="forgot-password-link">
                        <a href="{{ route('password.request') }}">
                            {{ trans('global.forgot_password') }}
                        </a>
                    </div>
                @endif
                
                <button type="submit" class="btn btn-login">
                    {{ trans('global.login') }} <i class="fas fa-sign-in-alt ml-2"></i>
                </button>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
