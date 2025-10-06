<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> License Generator | {{ env('APP_NAME') }} </title>
    <link rel="shortcut icon" href="public/assets/images/favicon.png" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://js.paystack.co/v2/inline.js"></script>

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

        .woeira {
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

        .woeira i {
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

        /* Add this to your existing CSS */
        #bank-transfer-details {
            /* Initially hide the container for generated details */
            display: none; 
            margin-top: 15px; /* Add some space above the dynamically added link/button */
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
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

        <input type="hidden" id="selected-plan" name="selected_plan" value="{{ $planId ?? '' }}">
        <input type="hidden" id="finger_print" name="finger_print" value="{{ $fingerprint ?? '' }}">
        
        <div class="form-section">
            <div class="section-title">
                <i class="fas fa-credit-card"></i>
                Payment Information
            </div>
            <p class="description">Click on the button below to generate account details for the selected plan</p>

            <div class="buttons">
                <button class="generate-btn" id="generate-btn">
                    <i class="fas fa-cog"></i> Generate License Payment's
                </button>
            </div>
            
            <div class="buttons" id="bank-transfer-details">
                
            </div>
        </div>
        
        <footer>
            <p>Copyright © 2025 <a href="https://www.hiihr.com/" target="_blank">Hii Admin</a>. All rights reserved.</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const generateBtn = document.getElementById('generate-btn'); // Correctly defined
            const bankDetailsContainer = document.getElementById('bank-transfer-details');
            const subscriptionPlans = document.querySelectorAll('.subscription-plan');
            const selectedPlanInput = document.getElementById('selected-plan');
            const fingerPrint = document.getElementById('finger_print').value;

            console.log('Fingerprint:', fingerPrint);
            console.log('Pre-selected Plan ID:', selectedPlanInput.value);
                                    
            generateBtn.addEventListener('click', function() {
                const selectedProductId = selectedPlanInput.value;
                
                if (!selectedProductId) {
                    alert('Please select a subscription plan first!');
                    return;
                }

                // check if the finger print is available
                if (!fingerPrint) {
                    alert('Could not authenticate details. Please refresh the page and try again.');
                    return;
                }

                console.log(selectedProductId);

                // Temporarily disable the button to prevent multiple clicks
                generateBtn.disabled = true;
                generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

                // AJAX call to get bank details for payment of lincese key
                $.ajax({
                    url: '/license-payment',
                    type: "POST",
                    data: {
                        "finger_print": fingerPrint,
                        "selected_plan": selectedProductId
                    },
                    dataType: "json",
                    success: function(response) {
                        // Re-enable button in case it was a mistake to hide it, or if it's needed again
                        generateBtn.disabled = false;
                        
                        if (response.data && response.data.authorization_url) {
                            // Dynamically populate bank details with data from the server
                            const paymentLink = `
                                <a href="${response.data.authorization_url}" class="generate-btn woeira">
                                    <i class="fas fa-check-circle"></i> Click Continue Payment
                                </a>
                            `;

                            $('#bank-transfer-details').html(paymentLink);
                            
                            bankDetailsContainer.style.display = 'flex'; // Use 'flex' to maintain button styling

                            // HIDE the original 'Generate License Payment's' button's parent (the div with class 'buttons')
                            $(generateBtn).parent().hide(); 

                        } else {
                            // Handle case where AJAX succeeds but data is missing
                            alert('Payment link generation failed on the server. Please try again.');
                            generateBtn.innerHTML = '<i class="fas fa-cog"></i> Generate License Payment\'s';
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching payment details:', error);
                        alert('Could not generate payment details. Please try again.');
                        
                        // Re-enable and reset the button on error
                        generateBtn.disabled = false;
                        generateBtn.innerHTML = '<i class="fas fa-cog"></i> Generate License Payment\'s';
                    }
                });
            });
        });
    </script>
</body>
</html>