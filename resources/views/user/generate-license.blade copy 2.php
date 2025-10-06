<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Key Generator | {{ env('APP_NAME') }} </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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

        .container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 800px;
            padding: 30px;
            text-align: center;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo i {
            font-size: 42px;
            color: #3498db;
            background: #eaf2f8;
            padding: 20px;
            border-radius: 50%;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .description {
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .subscription-plans {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            overflow-x: auto;
            padding: 10px 5px;
            scrollbar-width: thin;
        }

        .subscription-plan {
            flex: 1;
            min-width: 220px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            text-align: left;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .subscription-plan:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .subscription-plan.selected {
            border-color: #3498db;
            background-color: #eaf2f8;
        }

        .popular-badge {
            position: absolute;
            top: -10px;
            right: 10px;
            background: #ff6b6b;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .plan-name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .plan-price {
            font-size: 24px;
            font-weight: 700;
            color: #3498db;
            margin-bottom: 15px;
        }

        .plan-price span {
            font-size: 14px;
            font-weight: normal;
            color: #7f8c8d;
        }

        .plan-users {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: #7f8c8d;
        }

        .plan-users i {
            margin-right: 8px;
        }

        .plan-features {
            list-style-type: none;
            margin-bottom: 15px;
        }

        .plan-features li {
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
        }

        .plan-features li i {
            color: #2ecc71;
            margin-right: 8px;
            margin-top: 4px;
            flex-shrink: 0;
        }

        .plan-description {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .form-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .section-title {
            font-size: 18px;
            color: #3498db;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .account-details {
            background: #e8f4fc;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            display: none;
        }

        .account-details h3 {
            color: #2980b9;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .account-details h3 i {
            margin-right: 8px;
        }

        .account-info {
            background: white;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-family: 'Courier New', monospace;
        }

        .key-display {
            background-color: #f8f9fa;
            border: 1px dashed #bbb;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            word-break: break-all;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .key-display:hover {
            border-color: #3498db;
            background-color: #eaf2f8;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        button {
            flex: 1;
            padding: 14px 0;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        button i {
            margin-right: 8px;
        }

        .generate-btn {
            background-color: #3498db;
            color: white;
        }

        .generate-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .copy-btn {
            background-color: #2ecc71;
            color: white;
        }

        .copy-btn:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background-color: #2ecc71;
            color: white;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            z-index: 1000;
        }

        .notification i {
            margin-right: 10px;
        }

        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        footer {
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .subscription-plans {
                flex-direction: column;
            }
            
            .container {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-key"></i>
        </div>
        <h1>License Key Generator</h1>
        <p class="description">Generate professional license keys for our products with customizable options.</p>

        <div class="form-section">
            <div class="section-title">
                <i class="fas fa-box-open"></i>
                Select Subscription Plan
            </div>
            
            <div class="subscription-plans" id="subscription-plans">
                @if (!empty($subscription) && $subscription->count())
                    @foreach ($subscription as $singleSubscription)
                    <div class="subscription-plan" data-id="{{ $singleSubscription->id }}">
                        @if(isset($singleSubscription->is_popular) && $singleSubscription->is_popular)
                        <div class="popular-badge">POPULAR</div>
                        @endif
                        <div class="plan-name">{{ $singleSubscription->name }}</div>
                        <div class="plan-price">NGN {{ number_format($singleSubscription->amount) }} </div>
                        <div class="plan-users">
                            <i class="fas fa-users"></i> {{ $singleSubscription->max_user ?? 'Infinite' }} Users
                        </div>
                        <div class="plan-users" style="text-transform: capitalize;">
                            Type: {{ $singleSubscription->duration .' '. $singleSubscription->duration_type }}
                        </div>
                        
                        @if($singleSubscription->features->count() > 0)
                            <ul class="plan-features">
                                @foreach($singleSubscription->features as $feature)
                                    <li><i class="fas fa-check"></i> 
                                        {{ $feature->name }}: {{ $feature->description }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="plan-description">No features available for this plan</p>
                        @endif
                    </div>
                    @endforeach
                @else
                    <p>No subscription plans available</p>
                @endif
            </div>
            
            <input type="hidden" id="selected-plan" name="selected_plan">
            <input type="hidden" id="finger_print" name="finger_print">
        </div>

        <div class="form-section">
            <div class="section-title">
                <i class="fas fa-credit-card"></i>
                Payment Information
            </div>
            <p class="description">Click on the button below to generate account details for the selected plan</p>

            <div class="buttons">
                <button class="generate-btn" id="generate-btn">
                    <i class="fas fa-cog"></i> Generate License Details
                </button>
            </div>
            
            <div class="account-details" id="bank-transfer-details">
                <h3><i class="fas fa-university"></i> Bank Transfer Details</h3>
                <div class="account-info" id="bank-details">
                    <p><strong>Bank Name:</strong> Global Business Bank</p>
                    <p><strong>Account Name:</strong> Software Solutions Inc.</p>
                    <p><strong>Account Number:</strong> 1234 5678 9012 3456</p>
                    <p><strong>Reference:</strong> Your Name - License Purchase</p>
                </div>
            </div>
        </div>

        <div class="key-display" id="key-output">
            Your license key will appear here when payment is successful!
        </div>

        <div class="buttons">
            <button class="copy-btn" id="copy-btn">
                <i class="fas fa-copy"></i> Copy Key
            </button>
        </div>

        <footer>
            <p>Copyright © 2025 <a href="https://www.hiihr.com/" target="_blank">Hii Admin</a>. All rights reserved.</p>
        </footer>
    </div>

    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i> License key copied to clipboard!
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const generateBtn = document.getElementById('generate-btn');
            const copyBtn = document.getElementById('copy-btn');
            const keyOutput = document.getElementById('key-output');
            const notification = document.getElementById('notification');
            const bankDetailsContainer = document.getElementById('bank-transfer-details');
            const subscriptionPlans = document.querySelectorAll('.subscription-plan');
            const selectedPlanInput = document.getElementById('selected-plan');

            // Get the full URL path, e.g., '/license/123'
            const path = window.location.pathname;

            // Split the path into an array of strings
            // For '/license/123', this will result in ['', 'license', '123']
            const pathSegments = path.split('/');

            // The ID is the last element in the array
            const licenseId = pathSegments[pathSegments.length - 1];

            // Check if the ID is a valid number
            if (licenseId) {
                const fingerPrint = document.getElementById('finger_print').value = licenseId;
                // console.log('The license ID is:', licenseId);
            } else {
                // console.error('No valid ID found in the URL.');
            }
            
            // Handle subscription plan selection
            subscriptionPlans.forEach(plan => {
                plan.addEventListener('click', function() {
                    // Remove selected class from all plans
                    subscriptionPlans.forEach(p => p.classList.remove('selected'));
                    
                    // Add selected class to clicked plan
                    this.classList.add('selected');
                    
                    // Set the selected plan value
                    selectedPlanInput.value = this.getAttribute('data-id');
                });
            });
            
            // Auto-select first plan if available
            if (subscriptionPlans.length > 0) {
                subscriptionPlans[0].click();
            }
            
            generateBtn.addEventListener('click', function() {
                const selectedProductId = selectedPlanInput.value;
                
                if (!selectedProductId) {
                    alert('Please select a subscription plan first!');
                    return;
                }

                // check if the finger print is available
                const fingerPrint = document.getElementById('finger_print').value;
                if (!fingerPrint) {
                    alert('Could not authenticate details. Please refresh the page and try again.');
                    return;
                }

                // AJAX call to get bank details for payment of lincese key
                // $.ajax({
                //     url: '/license-bank-details/' + selectedProductId,
                //     type: "GET",
                //     data: {"_token": "{{ csrf_token() }}"},
                //     dataType: "json",
                //     success: function(response) {
                //         // Dynamically populate bank details with data from the server
                //         $('#bank-details').html(
                //             '<p><strong>Bank Name:</strong> ' + response.bank_name + '</p>' +
                //             '<p><strong>Account Name:</strong> ' + response.account_name + '</p>' +
                //             '<p><strong>Account Number:</strong> ' + response.account_number + '</p>'
                //         );
                        
                //         // Show the bank details section
                //         bankDetailsContainer.style.display = 'block';
                //     },
                //     error: function(xhr, status, error) {
                //         console.error('Error fetching bank details:', error);
                //         alert('Could not fetch bank details. Please try again.');
                //     }
                // });

                // generate license key without generating back details
                $.ajax({
                    url: '/generate-license-key' ,
                    type: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "finger_print": fingerPrint,
                        "selected_plan": selectedProductId
                    },
                    dataType: "json",
                    success: function(response) {
                        // Dynamically populate bank details with data from the server
                        $('#key-output').html(
                           response.data
                        );
                        
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching bank details:', error);
                        alert('Could not fetch bank details. Please try again.');
                    }
                });
            });

            copyBtn.addEventListener('click', function() {
                const key = keyOutput.textContent.trim();

                if (key === 'Your license key will appear here when payment is successful!') {
                    return;
                }

                // Use the modern Clipboard API
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(key).then(() => {
                        showNotification();
                    }).catch(err => {
                        console.error('Failed to copy text: ', err);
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
                }, 3000);
            }
        });
    </script>
</body>
</html>