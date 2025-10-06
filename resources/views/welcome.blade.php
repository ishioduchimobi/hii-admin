<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | {{ env('APP_NAME') }}</title>
    <link rel="shortcut icon" href="public/assets/images/favicon.png" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #ffffff 0%, #dbe8ff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-x: hidden;
        }
        
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 1100px;
            overflow: hidden;
            display: flex;
            min-height: 600px;
        }
        
        .content {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .visual {
            flex: 1;
            background: linear-gradient(135deg, #2E2D7B 0%, #6766CC 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: #6766CC;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            font-size: 2.8rem;
        }
        
        .tagline {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .welcome-text {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .highlight {
            color: #6766CC;
        }
        
        .description {
            color: #666;
            margin-bottom: 40px;
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-login {
            background-color: #6766CC;
            color: white;
            box-shadow: 0 5px 15px rgba(37, 117, 252, 0.4);
        }
        
        .btn-login:hover {
            background-color: #1a68e8;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 117, 252, 0.5);
        }
        
        .btn-register {
            background-color: transparent;
            color: #6766CC;
            border: 2px solid #6766CC;
        }
        
        .btn-register:hover {
            background-color: rgba(37, 117, 252, 0.1);
            transform: translateY(-3px);
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .features {
            display: flex;
            margin-top: 50px;
            gap: 20px;
        }
        
        .feature {
            flex: 1;
            padding: 20px;
            background: rgba(37, 117, 252, 0.08);
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .feature:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #6766CC;
        }
        
        .feature-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .feature-desc {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
        }
        
        /* 3D Elements */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            animation: float 6s ease-in-out infinite;
        }
        
        .element-1 {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .element-2 {
            width: 80px;
            height: 80px;
            bottom: 20%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .element-3 {
            width: 60px;
            height: 60px;
            top: 50%;
            left: 20%;
            animation-delay: 4s;
        }
        
        .element-4 {
            width: 100px;
            height: 100px;
            bottom: 10%;
            left: 10%;
            animation-delay: 1s;
        }
        
        .element-5 {
            width: 70px;
            height: 70px;
            top: 20%;
            right: 20%;
            animation-delay: 3s;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(10deg);
            }
            100% {
                transform: translateY(0) rotate(0deg);
            }
        }
        
        .main-3d-element {
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 2;
            box-shadow: 
                inset 0 0 50px rgba(255, 255, 255, 0.3),
                0 0 60px rgba(255, 255, 255, 0.2);
            animation: pulse 4s ease-in-out infinite;
        }
        
        .inner-circle {
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 
                inset 0 0 30px rgba(255, 255, 255, 0.4),
                0 0 40px rgba(255, 255, 255, 0.3);
        }
        
        .core-circle {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            box-shadow: 
                inset 0 0 20px rgba(255, 255, 255, 0.5),
                0 0 30px rgba(255, 255, 255, 0.4);
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .visual-text {
            position: absolute;
            bottom: 40px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            z-index: 3;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                max-width: 500px;
            }
            
            .visual {
                min-height: 300px;
            }
            
            .content {
                padding: 30px;
            }
            
            .features {
                flex-direction: column;
            }
        }
        
        @media (max-width: 500px) {
            .button-group {
                flex-direction: column;
            }
            
            .welcome-text {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            <div class="logo">
                {{ env('APP_NAME') }}
            </div>
            <p class="tagline">Join our growing community today</p>
            
            <h1 class="welcome-text">Welcome to <span class="highlight">{{ env('APP_NAME') }}</span></h1>
            <p class="description">Join thousands of users who are already connecting, sharing, and collaborating in our vibrant community. Experience seamless communication with our modern platform.</p>
            
            <div class="button-group">
                {{-- @if (Route::has('login'))
                    @auth
                        <a class="btn btn-login" href="{{ url('/dashboard') }}">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                    @else

                        <a class="btn btn-login" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>

                        @if (Route::has('register'))

                        <a class="btn btn-register" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Create Account
                        </a>
                        @endif
                    @endauth
                @endif --}}

            </div>
            
        </div>
        
        <div class="visual">
            <div class="floating-element element-1"></div>
            <div class="floating-element element-2"></div>
            <div class="floating-element element-3"></div>
            <div class="floating-element element-4"></div>
            <div class="floating-element element-5"></div>
            
            <div class="main-3d-element">
                <div class="inner-circle">
                    <div class="core-circle"></div>
                </div>
            </div>
            
            <div class="visual-text">Get Started Today</div>
        </div>
    </div>

    <script>
        function login() {
            alert('Redirecting to login page...');
            // In a real application: window.location.href = '/login';
        }
        
        function register() {
            alert('Redirecting to registration page...');
            // In a real application: window.location.href = '/register';
        }
        
        // Add some interactive effects to the 3D elements
        document.addEventListener('mousemove', (e) => {
            const visualSection = document.querySelector('.visual');
            const mainElement = document.querySelector('.main-3d-element');
            const floatingElements = document.querySelectorAll('.floating-element');
            
            const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
            
            mainElement.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
            
            floatingElements.forEach((element, index) => {
                const speed = (index + 1) * 0.5;
                const x = (window.innerWidth / 2 - e.pageX) / (50 / speed);
                const y = (window.innerHeight / 2 - e.pageY) / (50 / speed);
                element.style.transform = `translateX(${x}px) translateY(${y}px)`;
            });
        });
    </script>
</body>
</html>