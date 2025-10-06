<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success! | Action Completed</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="public/assets/images/favicon.png" />

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Add jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .success-container {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 50px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background-color: #4CAF50;
            border-radius: 50%;
            margin: 0 auto 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            animation: pulse 2s infinite;
        }
        
        .success-icon::before {
            content: "";
            position: absolute;
            width: 30px;
            height: 60px;
            border: solid white;
            border-width: 0 5px 5px 0;
            transform: rotate(45deg);
            margin-top: -5px;
        }
        
        h1 {
            color: #2E7D32;
            margin-bottom: 15px;
            font-size: 2.2rem;
        }
        
        p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .btn:hover {
            background-color: #3d8b40;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f44336;
            top: 0;
            opacity: 0;
        }
        
        /* New CSS for added elements */
        .key-display {
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            word-break: break-all;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
        
        .buttons {
            margin-top: 20px;
        }
        
        .copy-btn {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .copy-btn:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        .copy-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(150%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .hidden-inputs {
            display: none;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 15px rgba(76, 175, 80, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(76, 175, 80, 0);
            }
        }
        
        @keyframes fall {
            0% {
                transform: translateY(-100px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(500px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon"></div>
        <h1>Success!</h1>
        <p>Your payment has been processed successfully. Click "Get License Key" to generate your license.</p>
        
        <a href="#" class="btn" id="continue-btn">Get License Key</a>

        <!-- For static HTML demo, using data attributes instead of PHP -->
        <div class="hidden-inputs">
            <input type="hidden" id="my-ref" value="{{ $myRef }}">
            <input type="hidden" id="paystack-ref" value="{{ $paystackRef }}">
        </div>

        <div class="key-display" id="key-output">
            Your license key will appear here when payment is successful!
        </div>

        <div class="buttons">
            <button class="copy-btn" id="copy-btn" disabled>
                <i class="fas fa-copy"></i> Copy Key
            </button>
        </div>
        
        <!-- Confetti elements will be added by JavaScript -->
    </div>

    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i> License key copied to clipboard!
    </div>

    <script>
        // Create confetti effect
        function createConfetti() {
            const container = document.querySelector('.success-container');
            const colors = ['#f44336', '#e91e63', '#9c27b0', '#673ab7', '#3f51b5', '#2196f3', '#03a9f4', '#00bcd4', '#009688', '#4CAF50'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animation = `fall ${Math.random() * 3 + 2}s linear forwards`;
                confetti.style.animationDelay = Math.random() * 2 + 's';
                container.appendChild(confetti);
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            createConfetti();
            
            const continueBtn = document.getElementById('continue-btn');
            const myRef = document.getElementById('my-ref');
            const paystackRef = document.getElementById('paystack-ref');
            const copyBtn = document.getElementById('copy-btn');
            const keyOutput = document.getElementById('key-output');
            const notification = document.getElementById('notification');

            continueBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const selectedPaystackRef = paystackRef.value;
                const selectedMyRef = myRef.value;
                
                if (!selectedPaystackRef) {
                    alert('Paystack reference not found!');
                    return;
                }

                if (!selectedMyRef) {
                    alert('Reference not found!');
                    return;
                }

                console.log('My Ref:', selectedMyRef);
                console.log('Paystack Ref:', selectedPaystackRef);

                // Show loading state
                continueBtn.textContent = 'Generating...';
                continueBtn.disabled = true;

                // Get CSRF token from meta tag (make sure you have this in your HTML head)
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // AJAX call to verify the license and generate it if successful
                $.ajax({
                    url: '/verify-license-payment',
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: {
                        "my_ref": selectedMyRef,
                        "paystack_ref": selectedPaystackRef
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log('Full response:', response);
                        
                        if (response.status === true) {
                            keyOutput.textContent = response.data;
                            keyOutput.style.color = '#212529';
                            keyOutput.style.fontWeight = 'bold';
                            copyBtn.disabled = false;
                            
                            // ✅ SUCCESS: Hide the generate license button
                            continueBtn.style.display = 'none';
                            
                        } else {
                            // ❌ FAILED: Reset button but keep it visible
                            continueBtn.textContent = 'Get License Key';
                            continueBtn.disabled = false;
                            
                            keyOutput.textContent = 'Error: ' + (response.message || 'Failed to generate license key');
                            keyOutput.style.color = '#dc3545';
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', xhr.responseJSON);
                        
                        // ❌ ERROR: Reset button but keep it visible
                        continueBtn.textContent = 'Get License Key';
                        continueBtn.disabled = false;
                        
                        let errorMessage = 'Error: Failed to generate license key';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = 'Error: ' + xhr.responseJSON.message;
                        } else if (xhr.status === 401) {
                            errorMessage = 'Error: Unauthorized - Please check your session';
                        } else if (xhr.status === 422) {
                            errorMessage = 'Error: Validation failed - ' + JSON.stringify(xhr.responseJSON.errors);
                        }
                        
                        keyOutput.textContent = errorMessage;
                        keyOutput.style.color = '#dc3545';
                        alert(errorMessage);
                    }
                });
            });

            copyBtn.addEventListener('click', function() {
                const key = keyOutput.textContent.trim();

                if (key === 'Your license key will appear here when payment is successful!' || 
                    key.includes('Error:')) {
                    return;
                }

                // Use the modern Clipboard API
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(key).then(() => {
                        showNotification();
                    }).catch(err => {
                        console.error('Failed to copy text: ', err);
                        alert('Failed to copy to clipboard');
                    });
                } else {
                    // Fallback for older browsers
                    const textarea = document.createElement('textarea');
                    textarea.value = key;
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                    showNotification();
                }
            });

            function showNotification() {
                notification.classList.add('show');
                setTimeout(() => {
                    notification.classList.remove('show');
                    
                    // Auto-close window after copy (optional)
                    const delayInMilliseconds = 5000;
                    setTimeout(() => {
                        if (confirm('This window will now close. Make sure you have saved your license key!')) {
                            window.close();
                        }
                    }, delayInMilliseconds);
                    
                }, 3000);
            }
        });
    </script>
</body>
</html>