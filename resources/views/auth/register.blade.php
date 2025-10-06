<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Registration | {{ env('APP_NAME') }} </title> 

    <link rel="stylesheet" href="public/assets/auth/style.css">
    <link rel="shortcut icon" href="public/assets/images/favicon.png" />

</head>
<body>
  <div class="container">
    <div class="cover">
      <div class="front">
        <img src="public/assets/images/auth/register-bg.jpg" alt="">
        <div class="text">
          <span class="text-1">Every new friend is a <br> new adventure</span>
          <span class="text-2">Let's get connected</span>
        </div>
      </div>
      
    </div>
    <div class="forms">
        <div class="form-content">
            <div class="login-form">
                <div class="title">Register</div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="input-boxes">

                            @if ($errors->any())
                                <div>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li style="color: red; font-size: 0.8rem;">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <div class="input-box">
                                <i class="fas fa-user"></i>
                                <input type="text" name="first_name"placeholder="Enter your first name" required>
                            </div>
                            <div class="input-box">
                                <i class="fas fa-user"></i>
                                <input type="text" name="last_name"placeholder="Enter your last name" required>
                            </div>
                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="text" name='email' placeholder="Enter your email" required>
                            </div>
                            <div class="input-box">
                                <i class="fas fa-tel"></i>
                                <input type="text" name="phone_number"placeholder="Phone Number" required>
                            </div>

                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Enter your password" required>
                            </div>

                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="confirm_password"placeholder="Confirm password" required>
                            </div>

                            {{-- <div class="text"><a href="#">Forgot password?</a></div> --}}
                            <div class="button input-box">
                                <input type="submit" value="Sumbit">
                            </div>
                            <div class="text sign-up-text">
                                Don't have an account? <a href="{{ route('login') }}">Login now</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
