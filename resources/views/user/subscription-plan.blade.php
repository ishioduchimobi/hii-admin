<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} Subscription Plans</title>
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
            align-items: flex-start; /* Changed to flex-start to accommodate a longer page */
            padding-top: 50px;
            padding-bottom: 50px;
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

        .no-plans-message, .loading-spinner, .error-message {
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }

        .no-plans-message {
            color: #7f8c8d;
            font-style: italic;
            font-size: 1.2rem;
        }

        .loading-spinner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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
            color: #e74c3c;
            background: #ffeaea;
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

        /* --- New Comparison Table Styles --- */
        #comparisonTableWrapper {
            display: none;
            margin-top: 60px;
            padding: 30px 0;
            text-align: left;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .comparison-table-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        .comparison-table-header h2 {
            font-size: 1.8rem;
            color: #2c3e50;
        }

        .plan-comparison-table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
            display: block; /* To allow horizontal scroll */
        }

        .plan-comparison-table th, .plan-comparison-table td {
            padding: 15px 20px;
            text-align: center;
            border-bottom: 1px solid #f5f5f5;
            min-width: 150px;
        }
        
        .plan-comparison-table th:first-child, .plan-comparison-table td:first-child {
            text-align: left;
            position: sticky;
            left: 0;
            z-index: 2;
            background: #f9f9f9; /* Contrast for sticky column */
            min-width: 200px;
        }

        .plan-comparison-table thead th {
            background-color: #6e34db;
            color: white;
            position: sticky;
            top: 0;
            z-index: 3;
            border-bottom: 2px solid #5a2bb8;
        }

        .plan-comparison-table thead th:first-child {
            background-color: #5a2bb8;
            z-index: 4;
        }

        .plan-comparison-table tbody tr:nth-child(even) {
            background-color: #fcfcff;
        }
        
        .plan-comparison-table tbody tr:hover {
            background-color: #f0f0ff;
        }

        .plan-comparison-table .check-icon {
            color: #2ecc71;
            font-size: 1.2em;
        }

        .plan-comparison-table .cross-icon {
            color: #e74c3c;
            font-size: 1.2em;
        }
        
        .plan-comparison-table .feature-name {
            font-weight: 600;
            color: #333;
        }
        /* --- End New Comparison Table Styles --- */


        @media (max-width: 900px) {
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
                    </select>
            </div>
        </header>
        
        <div class="state-container" id="stateContainer">
            <div class="no-plans-message" id="noPlansMessage">
                <i class="fas fa-info-circle"></i>
                <h3>No Software Selected</h3>
                <p>Please select a software to view available plans</p>
            </div>
        </div>
        
        <div class="payment-plans-wrapper" id="paymentPlansWrapper">
            <button class="scroll-btn left" id="scrollLeft">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="payment-plan-container" id="planContainer">
                </div>
            
            <button class="scroll-btn right" id="scrollRight">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div id="comparisonTableWrapper">
            </div>
        
    </div>

    <script>
        
        // API configuration - Update these URLs to match your actual API endpoints
        const API_BASE_URL = '/api';
        const SOFTWARE_API_URL = API_BASE_URL + '/software';
        const PLANS_API_URL = API_BASE_URL + '/subscription-plan/';

        // Global list of common features to ensure all plans are compared against the same list
        // In a real application, you would need to get this master list from an API or central config.
        const MASTER_FEATURE_LIST = [
            "Unlimited Projects", 
            "24/7 Premium Support", 
            "Custom Reporting", 
            "API Access", 
            "Data Export", 
            "Team Collaboration", 
            "Advanced Security",
            "Multi-language Support"
        ];

        // Function to load software options from API
        function loadSoftwareOptions() {
            
            // const urlParams = new URLSearchParams(queryString);
            // ... (rest of the loadSoftwareOptions function remains the same)
            $.ajax({
                url: SOFTWARE_API_URL,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.status && response.data) {
                        const softwareSelect = $('#softwareSelect');
                        softwareSelect.empty();
                        softwareSelect.append('<option value="">Select a software</option>');
                        
                        // Example mock data for software if API fails or for testing
                        const mockSoftware = [
                            { id: '1', name: 'HiiAdmin Pro' },
                            { id: '2', name: 'HiiAdmin Lite' }
                        ];

                        const softwareData = response.data.length > 0 ? response.data : mockSoftware;

                        softwareData.forEach(software => {
                            softwareSelect.append(`<option value="${software.id}">${software.name}</option>`);
                        });
                    } else {
                        // Attempt to use mock data on failure
                        const softwareSelect = $('#softwareSelect');
                        const mockSoftware = [
                            { id: '1', name: 'HiiAdmin Pro' },
                            { id: '2', name: 'HiiAdmin Lite' }
                        ];
                        softwareSelect.empty();
                        softwareSelect.append('<option value="">Select a software</option>');
                        mockSoftware.forEach(software => {
                            softwareSelect.append(`<option value="${software.id}">${software.name}</option>`);
                        });
                        console.error('Failed to load software options, using mock data.');
                        // showError('Failed to load software options'); // Commented out to allow mock data to load
                    }
                },
                error: function(xhr, status, error) {
                    // Attempt to use mock data on error
                    const softwareSelect = $('#softwareSelect');
                    const mockSoftware = [
                        { id: '1', name: 'HiiAdmin Pro' },
                        { id: '2', name: 'HiiAdmin Lite' }
                    ];
                    softwareSelect.empty();
                    softwareSelect.append('<option value="">Select a software</option>');
                    mockSoftware.forEach(software => {
                        softwareSelect.append(`<option value="${software.id}">${software.name}</option>`);
                    });
                    console.error('Error loading software options, using mock data: ' + error);
                    // showError('Error loading software options: ' + error); // Commented out to allow mock data to load
                }
            });
        }

        // Function to show loading state
        function showLoading() {
            // ... (rest of the showLoading function remains the same)
            $('#stateContainer').html(`
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Loading plans...</p>
                </div>
            `).show();
            $('#paymentPlansWrapper').hide();
            $('#comparisonTableWrapper').hide(); // Hide table wrapper
        }

        // Function to show no plans message
        function showNoPlans() {
            // ... (rest of the showNoPlans function remains the same)
            $('#stateContainer').html(`
                <div class="no-plans-message">
                    <i class="fas fa-info-circle"></i>
                    <h3>No Plans Available</h3>
                    <p>No subscription plans available for the selected software</p>
                </div>
            `).show();
            $('#paymentPlansWrapper').hide();
            $('#comparisonTableWrapper').hide(); // Hide table wrapper
        }

        // Function to show error message
        function showError(message) {
            // ... (rest of the showError function remains the same)
            $('#stateContainer').html(`
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Error Loading Plans</h3>
                    <p>${message}</p>
                </div>
            `).show();
            $('#paymentPlansWrapper').hide();
            $('#comparisonTableWrapper').hide(); // Hide table wrapper
        }

        // Function to fetch plans from API
        function fetchPlans(softwareId) {
            showLoading();
            
            // Mock Data for demonstration since the API is not functional in this environment
            // const mockPlans = [
            //     { id: 1, name: 'Basic', amount: 10000, duration: 'month', duration_number: 1, max_user: 5, features: [{name: "Unlimited Projects"}, {name: "Data Export"}, {name: "Team Collaboration"}] },
            //     { id: 2, name: 'Standard', amount: 35000, duration: 'month', duration_number: 1, max_user: 20, features: [{name: "Unlimited Projects"}, {name: "24/7 Premium Support"}, {name: "Data Export"}, {name: "Team Collaboration"}, {name: "Advanced Security"}] },
            //     { id: 3, name: 'Premium', amount: 150000, duration: 'year', duration_number: 1, max_user: null, features: [{name: "Unlimited Projects"}, {name: "24/7 Premium Support"}, {name: "Custom Reporting"}, {name: "API Access"}, {name: "Data Export"}, {name: "Team Collaboration"}, {name: "Advanced Security"}, {name: "Multi-language Support"}] }
            // ];

            // In a real application, you would use the $.ajax call below:
            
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
            
            
            // Using mock data for immediate demonstration
            // setTimeout(() => { // Simulate API delay
            //     if (softwareId === '1') { // Example: HiiAdmin Pro has plans
            //         showPaymentPlans(mockPlans);
            //     } else if (softwareId === '2') { // Example: HiiAdmin Lite has fewer plans
            //          showPaymentPlans([
            //             { id: 4, name: 'Lite Monthly', amount: 5000, duration: 'month', duration_number: 1, max_user: 2, features: [{name: "Unlimited Projects"}, {name: "Data Export"}] },
            //             { id: 5, name: 'Lite Yearly', amount: 50000, duration: 'year', duration_number: 1, max_user: 2, features: [{name: "Unlimited Projects"}, {name: "Data Export"}] }
            //         ]);
            //     } else {
            //         showNoPlans();
            //     }
            // }, 1000);
        }

        // Function to format currency (NGN)
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN'
            }).format(amount);
        }

        // --- New Function to Create Comparison Table ---
        function createComparisonTable(plans) {
            const wrapper = $('#comparisonTableWrapper');
            const masterFeatures = MASTER_FEATURE_LIST; // Using the predefined list

            let tableHTML = `
                <div class="comparison-table-header">
                    <h2>Detailed Plan Comparison</h2>
                    <p class="subtitle">See exactly what you get with each HiiAdmin plan.</p>
                </div>
                <table class="plan-comparison-table">
                    <thead>
                        <tr>
                            <th>Feature</th>`;

            // Add plan names as table headers
            plans.forEach(plan => {
                tableHTML += `<th>${plan.name}</th>`;
            });

            tableHTML += `
                        </tr>
                    </thead>
                    <tbody>`;

            // Add rows for core details
            tableHTML += `
                <tr>
                    <td class="feature-name">Price / ${plans[0].duration_number > 1 ? plans[0].duration : 'Period'}</td>
                    ${plans.map(plan => `<td><strong>${formatCurrency(plan.amount)}</strong></td>`).join('')}
                </tr>
                <tr>
                    <td class="feature-name">Max Users</td>
                    ${plans.map(plan => `<td>${plan.max_user ? plan.max_user : 'Unlimited'}</td>`).join('')}
                </tr>
                <tr>
                    <td class="feature-name">Billing Cycle</td>
                    ${plans.map(plan => `<td>${plan.duration === 'forever' ? 'Lifetime' : plan.duration_number + ' ' + plan.duration + (plan.duration_number > 1 ? 's' : '')}</td>`).join('')}
                </tr>
                <tr>
                    <td class="feature-name">Select Plan</td>
                    ${plans.map(plan => `<td><button class="btn btn-sm select-plan-btn" data-plan-id="${plan.id}">Select</button></td>`).join('')}
                </tr>
            `;


            // Add rows for all features from the master list
            masterFeatures.forEach(featureName => {
                tableHTML += `<tr><td class="feature-name">${featureName}</td>`;

                plans.forEach(plan => {
                    const hasFeature = plan.features.some(f => f.name === featureName);
                    if (hasFeature) {
                        tableHTML += `<td><i class="fas fa-check check-icon" title="Included"></i></td>`;
                    } else {
                        tableHTML += `<td><i class="fas fa-times cross-icon" title="Not Included"></i></td>`;
                    }
                });

                tableHTML += `</tr>`;
            });

            tableHTML += `
                    </tbody>
                </table>`;

            wrapper.html(tableHTML).show();
            
            // Attach event listener to the "Select" buttons in the table
            wrapper.find('.select-plan-btn').on('click', function() {
                const planId = $(this).data('plan-id');
                selectPlan(planId);
                // Optionally scroll to the main plan cards or provide feedback
                alert(`Plan ID ${planId} selected!`);
            });
        }
        // --- End New Function ---


        // Function to show payment plans
        function showPaymentPlans(plans) {
            $('#stateContainer').hide();
            $('#paymentPlansWrapper').show();
            
            // Clear existing cards
            $('#planContainer').empty();
            
            // Create plan cards (rest of your original card generation logic)
            plans.forEach((plan, index) => {
                let featuresHTML = '';
                // Get all features, including those not in the master list, to display in the card list
                const allFeatures = plan.features || [];

                if (allFeatures.length > 0) {
                    allFeatures.forEach(feature => {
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
            
            // Add event listeners to plan selection buttons for the cards
            $('.select-plan-btn').on('click', function() {
                const planId = $(this).data('plan-id');
                selectPlan(planId);
            });

            // --- IMPORTANT: Call the new comparison table function ---
            createComparisonTable(plans);
            // --- End IMPORTANT ---
            
        }

        // Function to handle plan selection
        function selectPlan(planId) {
            
            const queryString = window.location.pathname;

            const segments = queryString.split('/');

            const lastSegment = segments.pop();
            
            // Check if both IDs are available
            if (!planId) {
                console.error("Missing Plan ID for redirection.");
                alert("Please select a plan.");
                return;
            }

            // 2. Construct the URL with query parameters
            // Assuming your target route is '/payment'
            const redirectUrl = `/payment?id=${lastSegment}&subscription_id=${planId}`;

            // 3. Perform the redirection
            console.log(`Redirecting to: ${redirectUrl}`);
            window.location.href = redirectUrl;

            // The rest of the original logic for visual selection feedback can remain if desired
            
            // Remove selected class from all card-buttons and table-buttons
            $('.plan-card').removeClass('selected');
            $('.select-plan-btn').removeClass('selected-button');

            // Add selected class to the chosen plan card and button
            $(`.select-plan-btn[data-plan-id="${planId}"]`).each(function() {
                $(this).closest('.plan-card').addClass('selected');
                $(this).addClass('selected-button').text('Selected');
            });

            // Update all buttons to be consistent
            $(`.select-plan-btn`).not(`.select-plan-btn[data-plan-id="${planId}"]`).text('Select Plan');
            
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
                $('#comparisonTableWrapper').hide();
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
            $('#comparisonTableWrapper').hide();
        });
    </script>
</body>
</html>