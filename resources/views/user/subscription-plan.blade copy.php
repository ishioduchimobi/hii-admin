<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ env('APP_NAME') }} Subscription Plans</title>
    <link rel="shortcut icon" href="public/assets/images/favicon.png" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            max-width: 1200px;
            width: 100%;
            text-align: center;
        }
        
        header {
            margin-bottom: 40px;
            padding: 20px;
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }
        
        .subtitle {
            color: #7f8c8d;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        
        .software-selector {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .software-selector label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .software-selector select {
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 1rem;
            background: white;
            cursor: pointer;
            min-width: 200px;
            transition: border-color 0.3s ease;
        }
        
        .software-selector select:focus {
            outline: none;
            border-color: #6e34db;
            box-shadow: 0 0 0 2px rgba(110, 52, 219, 0.2);
        }
        
        .state-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 300px;
            width: 100%;
        }
        
        .no-plans-message {
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
            font-size: 1.2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 500px;
            width: 100%;
        }
        
        .loading-spinner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 500px;
            width: 100%;
        }
        
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-left-color: #6e34db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-spinner p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin: 0;
        }
        
        .error-message {
            padding: 40px;
            color: #e74c3c;
            background: #ffeaea;
            border-radius: 10px;
            max-width: 500px;
            width: 100%;
        }
        
        .error-message i {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .error-message h3 {
            margin-bottom: 10px;
        }
        
        .payment-plans-wrapper {
            display: none;
            position: relative;
            margin-bottom: 40px;
        }
        
        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(103, 41, 185, 0.9);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .scroll-btn:hover {
            background: rgba(103, 41, 185, 1);
            transform: translateY(-50%) scale(1.1);
        }
        
        .scroll-btn.left {
            left: 10px;
        }
        
        .scroll-btn.right {
            right: 10px;
        }
        
        .payment-plan-container {
            display: flex;
            gap: 30px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 10px 5px 20px;
            scrollbar-width: thin;
            scrollbar-color: #6e34db #f1f1f1;
        }
        
        .payment-plan-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .payment-plan-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .payment-plan-container::-webkit-scrollbar-thumb {
            background: #6e34db;
            border-radius: 10px;
        }
        
        .payment-plan-container::-webkit-scrollbar-thumb:hover {
            background: #2980b9;
        }
        
        .plan-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            min-width: 300px;
            max-width: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }
        
        .plan-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #6e34db;
        }
        
        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .plan-card.popular {
            border: 2px solid #6e34db;
            transform: scale(1.05);
        }
        
        .plan-card.popular::after {
            content: ' Most Popular';
            position: absolute;
            top: 15px;
            right: -30px;
            background: #6e34db;
            color: white;
            padding: 5px 30px;
            font-size: 0.6rem;
            font-weight: 600;
            transform: rotate(45deg);
        }
        
        .plan-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }
        
        .plan-name {
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .plan-price {
            font-size: 2rem;
            font-weight: 700;
            color: #6e34db;
        }
        
        .price-period {
            font-size: 1rem;
            color: #7f8c8d;
        }
        
        .plan-details {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .plan-detail {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .plan-detail-label {
            font-weight: 600;
            color: #555;
        }
        
        .plan-detail-value {
            color: #6e34db;
            font-weight: 500;
        }
        
        .plan-features {
            list-style-type: none;
            margin-bottom: 30px;
            max-height: 250px;
            overflow-y: auto;
            padding-right: 5px;
            text-align: left;
        }
        
        .plan-features::-webkit-scrollbar {
            width: 5px;
        }
        
        .plan-features::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .plan-features::-webkit-scrollbar-thumb {
            background: #c3cfe2;
            border-radius: 10px;
        }
        
        .plan-features li {
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
            display: flex;
            align-items: center;
        }
        
        .plan-features li i {
            margin-right: 10px;
            width: 20px;
            color: #2ecc71;
        }
                
        .btn {
            display: inline-block;
            padding: 15px 30px;
            text-align: center;
            background: #6e34db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            min-width: 200px;
        }
        
        .btn:hover {
            background: #5a2bb8;
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .plan-card .btn {
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .scroll-btn {
                display: none;
            }
            
            .payment-plan-container {
                padding: 10px 0 20px;
            }
            
            .plan-card {
                min-width: 280px;
            }
            
            .plan-card.popular {
                transform: none;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .state-container {
                min-height: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>HiiAdmin Subscription Plans</h1>
            <p class="subtitle">Select the option that works best for your budget and needs</p>
            
            <div class="software-selector">
                <label for="softwareSelect">Software:</label>
                <select id="softwareSelect">
                    <option value="">Select a software</option>
                    <!-- Options will be populated from API -->
                </select>
            </div>
        </header>
        
        <!-- Centralized state container -->
        <div class="state-container" id="stateContainer">
            <div class="no-plans-message" id="noPlansMessage">
                <i class="fas fa-info-circle"></i>
                <h3>No Software Selected</h3>
                <p>Please select a software to view available plans</p>
            </div>
        </div>
        
        <!-- Payment plans section (hidden initially) -->
        <div class="payment-plans-wrapper" id="paymentPlansWrapper">
            <button class="scroll-btn left" id="scrollLeft">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="payment-plan-container" id="planContainer">
                <!-- Plan cards will be dynamically inserted here -->
            </div>
            
            <button class="scroll-btn right" id="scrollRight">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
    </div>

    <script>
        // API configuration - Update these URLs to match your actual API endpoints
        const API_BASE_URL = '/api';
        const SOFTWARE_API_URL = API_BASE_URL + '/software';
        const PLANS_API_URL = API_BASE_URL + '/subscription-plan/';

        // Function to load software options from API
        function loadSoftwareOptions() {
            $.ajax({
                url: SOFTWARE_API_URL,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.status && response.data) {
                        const softwareSelect = $('#softwareSelect');
                        softwareSelect.empty();
                        softwareSelect.append('<option value="">Select a software</option>');
                        
                        response.data.forEach(software => {
                            softwareSelect.append(`<option value="${software.id}">${software.name}</option>`);
                        });
                    } else {
                        showError('Failed to load software options');
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error loading software options: ' + error);
                }
            });
        }

        // Function to show loading state
        function showLoading() {
            $('#stateContainer').html(`
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Loading plans...</p>
                </div>
            `);
            $('#paymentPlansWrapper').hide();
        }

        // Function to show no plans message
        function showNoPlans() {
            $('#stateContainer').html(`
                <div class="no-plans-message">
                    <i class="fas fa-info-circle"></i>
                    <h3>No Plans Available</h3>
                    <p>No subscription plans available for the selected software</p>
                </div>
            `);
            $('#paymentPlansWrapper').hide();
        }

        // Function to show error message
        function showError(message) {
            $('#stateContainer').html(`
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Error Loading Plans</h3>
                    <p>${message}</p>
                </div>
            `);
            $('#paymentPlansWrapper').hide();
        }

        // Function to fetch plans from API
        function fetchPlans(softwareId) {
            showLoading();
            
            $.ajax({
                url: PLANS_API_URL + softwareId,
                type: "GET",
                dataType: "json",
                timeout: 10000,
                success: function(response) {
                    if (response.status && response.data && response.data.length > 0) {
                        showPaymentPlans(response.data);
                    } else {
                        showNoPlans();
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 404) {
                        showNoPlans();
                    } else {
                        showError('Failed to load plans: ' + error);
                    }
                }
            });
        }

        // Function to format currency (NGN)
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN'
            }).format(amount);
        }

        // Function to show payment plans
        function showPaymentPlans(plans) {
            $('#stateContainer').hide();
            $('#paymentPlansWrapper').show();
            
            // Clear existing cards
            $('#planContainer').empty();
            
            // Create plan cards
            plans.forEach((plan, index) => {
                let featuresHTML = '';
                if (plan.features && plan.features.length > 0) {
                    plan.features.forEach(feature => {
                        featuresHTML += `
                            <li>
                                <i class="fas fa-check"></i>
                                ${feature.name}
                            </li>
                        `;
                    });
                } else {
                    featuresHTML = '<li>No specific features listed</li>';
                }
                
                // Determine if this is the popular plan (middle one)
                const isPopular = index === Math.floor(plans.length / 2);
                
                const planCard = $(`
                    <div class="plan-card ${isPopular ? 'popular' : ''}">
                        <div class="plan-header">
                            <div class="plan-name">${plan.name}</div>
                            <div class="plan-price">${formatCurrency(plan.amount)}</div>
                            <div class="price-period">${plan.duration === 'forever' ? 'One-time payment' : 'Per ' + plan.duration}</div>
                        </div>
                        <div class="plan-details">
                            <div class="plan-detail">
                                <span class="plan-detail-label">Max Users:</span>
                                <span class="plan-detail-value">${plan.max_user ? plan.max_user : 'Unlimited'}</span>
                            </div>
                            <div class="plan-detail">
                                <span class="plan-detail-label">Duration:</span>
                                <span class="plan-detail-value">${plan.duration === 'forever' ? 'Lifetime' : plan.duration_number + ' ' + plan.duration}</span>
                            </div>
                        </div>
                        <ul class="plan-features">
                            ${featuresHTML}
                        </ul>
                        <button class="btn select-plan-btn" data-plan-id="${plan.id}">Select Plan</button>
                    </div>
                `);
                
                $('#planContainer').append(planCard);
            });
            
            // Add event listeners to plan selection buttons
            $('.select-plan-btn').on('click', function() {
                const planId = $(this).data('plan-id');
                selectPlan(planId);
            });
            
        }

        // Function to handle plan selection
        function selectPlan(planId) {
            // Remove selected class from all cards
            $('.plan-card').removeClass('selected');
            
            // Add selected class to the chosen plan
            $(`.select-plan-btn[data-plan-id="${planId}"]`).closest('.plan-card').addClass('selected');
            
            // Update continue button
            
            // Store selected plan for later use
            sessionStorage.setItem('selectedPlanId', planId);
            sessionStorage.setItem('selectedSoftwareId', $('#softwareSelect').val());
        }

        // Event listener for software selection
        $('#softwareSelect').on('change', function() {
            const selectedSoftwareId = $(this).val();
            
            if (!selectedSoftwareId) {
                $('#stateContainer').html(`
                    <div class="no-plans-message">
                        <i class="fas fa-info-circle"></i>
                        <h3>No Software Selected</h3>
                        <p>Please select a software to view available plans</p>
                    </div>
                `).show();
                $('#paymentPlansWrapper').hide();
                return;
            }
            
            fetchPlans(selectedSoftwareId);
        });

        // Scroll functionality
        $('#scrollLeft').on('click', function() {
            $('#planContainer').animate({
                scrollLeft: '-=400'
            }, 300);
        });

        $('#scrollRight').on('click', function() {
            $('#planContainer').animate({
                scrollLeft: '+=400'
            }, 300);
        });

        // Initialize the application
        $(document).ready(function() {
            // Load software options from API
            loadSoftwareOptions();
            
            // Set up initial state
            $('#stateContainer').show();
            $('#paymentPlansWrapper').hide();
        });
    </script>
</body>
</html>