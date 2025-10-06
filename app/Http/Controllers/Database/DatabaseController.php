<?php

namespace App\Http\Controllers\Database;

use App\Http\Controllers\Controller;
use App\Models\Settings\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class DatabaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create( $newDbName)
    // {
    //     // Temporarily set the script's execution time limit to unlimited (0)
    //     // This is necessary for importing very large SQL files to avoid timeouts.
    //     set_time_limit(0);

    //     // Define the path to your SQL dump file.
    //     // You'll need to change this to the actual path of your file.
    //     $sqlFilePath = storage_path('app/database/paykvbcw_hiihr.sql');

    //     // Check if the SQL file exists
    //     if (!file_exists($sqlFilePath)) {
    //         return redirect()->back()->with('error', 'SQL file not found.');
    //     }

    //     try {
    //         DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");
    //     } catch (\Exception $e) {
    //         // This is a safety net. The code should continue even if the drop fails.
    //         // A common reason for failure is the user not having DROP privileges.
    //     }

    //     // 1. Create the database
    //     // We use the 'mysql' connection to run a raw CREATE DATABASE query.
    //     // This requires the connected user to have the CREATE privilege.
    //     try {
    //         DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS $newDbName");
    //     } catch (\Exception $e) {
    //         // Handle error, e.g., the user doesn't have privileges
    //         return redirect()->back()->with('error', 'Could not create database: ' . $e->getMessage());

    //     }

    //     // 2. Define a temporary connection configuration for the new database
    //     Config::set('database.connections.dynamic', [
    //         'driver' => env('DB_CONNECTION'),
    //         'host' => env('DB_HOST'),
    //         'port' => env('DB_PORT'),
    //         'database' => $newDbName,
    //         'username' => env('DB_USERNAME'),
    //         'password' => env('DB_PASSWORD'),
    //         'charset' => 'utf8mb4',
    //         'collation' => 'utf8mb4_unicode_ci',
    //         'prefix' => '',
    //         'strict' => true,
    //         'engine' => null,
    //     ]);

    //     // 3. Import the SQL file into the new database using a memory-safe method
    //     $query = '';
    //     try {
    //         // Open the file for reading
    //         $handle = fopen($sqlFilePath, "r");
    //         if (!$handle) {
    //             throw new \Exception("Could not open the SQL file.");
    //         }

    //         // Loop through each line of the file
    //         while (($line = fgets($handle)) !== false) {
    //             // Ignore comments and empty lines
    //             if (str_starts_with(trim($line), '--') || trim($line) == '') {
    //                 continue;
    //             }

    //             $query .= $line;
    //             // Check if the line ends with a semicolon (end of a statement)
    //             if (str_ends_with(trim($line), ';')) {
    //                 // Execute the full statement
    //                 DB::connection('dynamic')->unprepared($query);
    //                 // Reset the query for the next statement
    //                 $query = '';
    //             }
    //         }
    //         fclose($handle);
    //     } catch (\Exception $e) {
    //         // Rollback by dropping the database if the import fails
    //         DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");

    //         return redirect()->back()->with('error', 'SQL file import failed: ' . $e->getMessage());

    //     }

    //     // 3. Import the SQL file into the new database
    //     // try {
    //     //     $sqlContent = file_get_contents($sqlFilePath);
    //     //     // We use DB::connection('dynamic') to get a fresh connection
    //     //     // using the config we just set.
    //     //     DB::connection('dynamic')->unprepared($sqlContent);
    //     // } catch (\Exception $e) {
    //     //     // Rollback by dropping the database if the import fails
    //     //     DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");

    //     //     return redirect()->back()->with('error', 'SQL file import failed: ' . $e->getMessage());

    //     // }

    //     return redirect()->back()->with('success', "Database '$newDbName' created and populated from SQL file successfully.");

    // }

    public function create($newDbName, $user, $business, $password, $businessDetail)
    {
        // Temporarily set the script's execution time limit to unlimited (0)
        set_time_limit(0);

        // Define the paths to your two SQL dump files.
        $sqlFilePath1 = storage_path('app/database/hii_admin_1.sql');
        $sqlFilePath2 = storage_path('app/database/hii_admin_2.sql'); // <-- Path to your second SQL file

        // Check if both SQL files exist
        if (!file_exists($sqlFilePath1) || !file_exists($sqlFilePath2)) {
            return [
                'status' => false,
                'message' => 'One or both SQL files not found.',
            ];
            // return redirect()->back()->with('error', 'One or both SQL files not found.');
        }

        try {
            DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");
        } catch (\Exception $e) {
            // Error handled, continue to create the database.
        }

        // 1. Create the database
        try {
            DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS $newDbName");
        } catch (\Exception $e) {

            return [
                'status' => false,
                'message' => 'Could not create database: ' . $e->getMessage(),
            ];

            // return redirect()->back()->with('error', 'Could not create database: ' . $e->getMessage());
        }

        // 2. Define a temporary connection configuration for the new database
        Config::set('database.connections.dynamic', [
            'driver' => env('DB_CONNECTION'),
            'host' => env('DB_HOST'),
            'port' => env('DB_PORT'),
            'database' => $newDbName,
            'username' => env('DB_USERNAME'),
            'password' => env('DB_PASSWORD'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        // 3. Import the first SQL file into the new database
        try {
            $this->importSqlFile(DB::connection('dynamic'), $sqlFilePath1);
        } catch (\Exception $e) {
            DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");

            return [
                'status' => false,
                'message' => 'First SQL file import failed: ' . $e->getMessage(),
            ];
            // return redirect()->back()->with('error', 'First SQL file import failed: ' . $e->getMessage());
        }

        // 4. Import the second SQL file into the new database
        try {
            $this->importSqlFile(DB::connection('dynamic'), $sqlFilePath2);
        } catch (\Exception $e) {
            // Drop the database if the second import fails as well.
            DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");

            return [
                'status' => false,
                'message' => 'Second SQL file import failed: ' . $e->getMessage(),
            ];
            // return redirect()->back()->with('error', 'Second SQL file import failed: ' . $e->getMessage());
        }

        // insert data into table
        $installTable = $this->installTable($newDbName, $user, $business, $password, $businessDetail);

        if($installTable['status'] == false){
            DB::connection('mysql')->statement("DROP DATABASE IF EXISTS $newDbName");

            return [
                'status' => false,
                'message' => $installTable['message'],
            ];
            // return redirect()->back()->with('error', $installTable['message']);
        }

        return [
            'status' => true,
            'message' => "Database '$newDbName' created and populated from both SQL files successfully.",
        ];

        // return redirect()->back()->with('success', "Database '$newDbName' created and populated from both SQL files successfully.");
    }

    public function installTable($database, $user, $business, $business_password, $businessDetail){
        
        // create user
        $jiffyeUser = [
            // 'jiffy_id'       => 1,
            'jf_name'        => $user->first_name,
            'jl_name'        => $user->last_name,
            'gender'         => 1, // 1 = Male, 2 = Female (example)
            'email'          => $user->email,
            'phone_number'   => $user->phone_number,
            'password'       => $user->password,
            'profile_photo'  => '',
            'banna_photo'    => '',
            'wall_photo'     => '',
            'date_join'      => date('Y-m-d'),
            'time_join'      => time(),
            'ty_ju'          => 2,
            'comp_industry'  => null,
            'c_by_u'         => null,
            'c_desc'         => null,
            'c_ty'           => null,
            'user_name'      => str_replace(' ', '.', $user->first_name.$user->last_name),
            'juser_verified' => 1, // 1 = verified, 0 = not verified
            'emial_confirm'  => 1,
            'rigional_add'   => null,
            'u_latitude'     => 'Undefined',
            'u_longitude'    => 'Undefined',
            'user_status'    => time(),
            'login_stat'     => 1,
            'deleted_at'     => 0, // Assuming 0 means not deleted
        ];

        // Insert the data into the 'jiffy_users' table for user
        $insertUser = $this->insertDataIntoTable($database, 'jiffy_users', $jiffyeUser);

        if($insertUser['status'] == false){
            return [
                'status' => false,
                'message' => $insertUser['message']
            ];
        }

        $fullUserRecord = DB::connection('dynamic')
        ->table('jiffy_users')
        ->where('email', $jiffyeUser['email'])
        ->first();

        // create business
        $jiffyeBusiness = [
            // 'jiffy_id'       => 1,
            'jf_name'        => $business->name,
            'jl_name'        => null,
            'gender'         => 0, 
            'email'          => $business->email,
            'phone_number'   => $business->phone_number,
            'password'       => $business_password,
            'profile_photo'  => '',
            'banna_photo'    => '',
            'wall_photo'     => '',
            'date_join'      => date('Y-m-d'),
            'time_join'      => time(),
            'ty_ju'          => 3,
            'comp_industry'  => 1,
            'c_by_u'         => $fullUserRecord->jiffy_id,
            'c_desc'         => null,
            'c_ty'           => null,
            'user_name'      => str_replace(' ', '.', $business->name),
            'juser_verified' => 0, // 1 = verified, 0 = not verified
            'emial_confirm'  => 0,
            'rigional_add'   => null,
            'u_latitude'     => null,
            'u_longitude'    => null,
            'user_status'    => 1,
            'login_stat'     => null,
            'deleted_at'     => 0, // Assuming 0 means not deleted
        ];

        // Insert the data into the 'jiffy_users' table for user
        $insertBusiness = $this->insertDataIntoTable($database, 'jiffy_users', $jiffyeBusiness);

        if($insertBusiness['status'] == false){
            return [
                'status' => false,
                'message' => $insertBusiness['message']
            ];
        }

        $fullBusinessRecord = DB::connection('dynamic')
        ->table('jiffy_users')
        ->where('jf_name', $jiffyeBusiness['jf_name'])
        ->first();

        // update the jiffye user c_by_u to the business id

        // create menu
        $appMenus = [
            [
                'app_menu_id' => 25,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'ft-bar-chart',
                'app_menu_name' => 'Organization',
                'app_menu_unique' => 'organization-management',
                'app_menu_url' => 'organization-management/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Organization Chart',
                'app_menu_seo_author' => 'Organization Chart',
                'app_menu_seo_desc' => 'Organization Chart',
                'app_menu_crumbs_title' => 'Organization Chart',
                'app_menu_crumbs_desc' => 'Organization Chart',
                'app_menu_order' => 1,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-04-04',
                'app_menu_time' => 1680604364,
            ],
            [
                'app_menu_id' => 27,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-user',
                'app_menu_name' => 'Manage Appointments',
                'app_menu_unique' => '#',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => NULL,
                'app_menu_seo_author' => NULL,
                'app_menu_seo_desc' => NULL,
                'app_menu_crumbs_title' => NULL,
                'app_menu_crumbs_desc' => NULL,
                'app_menu_order' => 3,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-04-04',
                'app_menu_time' => 1680608923,
            ],
            [
                'app_menu_id' => 28,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-file-o',
                'app_menu_name' => 'HR Management',
                'app_menu_unique' => '#',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => NULL,
                'app_menu_seo_author' => NULL,
                'app_menu_seo_desc' => NULL,
                'app_menu_crumbs_title' => NULL,
                'app_menu_crumbs_desc' => NULL,
                'app_menu_order' => 2,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-04-04',
                'app_menu_time' => 1680609272,
            ],
            [
                'app_menu_id' => 30,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-gear',
                'app_menu_name' => 'Admin Settings',
                'app_menu_unique' => 'system-settings',
                'app_menu_url' => 'settings/manage-apps/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'System Settings | Jiffye.com ',
                'app_menu_seo_author' => 'System Settings | Jiffye.com ',
                'app_menu_seo_desc' => 'System Settings | Jiffye.com ',
                'app_menu_crumbs_title' => 'System Settings',
                'app_menu_crumbs_desc' => 'System Settings',
                'app_menu_order' => 9,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-04-05',
                'app_menu_time' => 1680681686,
            ],
            [
                'app_menu_id' => 37,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'ft-grid',
                'app_menu_name' => 'Dashboard',
                'app_menu_unique' => 'dashboard',
                'app_menu_url' => 'dashboard/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'My Dashboard',
                'app_menu_seo_author' => 'Dashboard',
                'app_menu_seo_desc' => 'Dashboard',
                'app_menu_crumbs_title' => 'My Dashboard',
                'app_menu_crumbs_desc' => 'Dashboard',
                'app_menu_order' => 1,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-05-21',
                'app_menu_time' => 1684647291,
            ],
            [
                'app_menu_id' => 38,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-file',
                'app_menu_name' => 'View Request',
                'app_menu_unique' => 'view-request',
                'app_menu_url' => 'view-request/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'View Request',
                'app_menu_seo_author' => 'View Request',
                'app_menu_seo_desc' => 'View Request',
                'app_menu_crumbs_title' => 'View Request',
                'app_menu_crumbs_desc' => 'View Request',
                'app_menu_order' => 3,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-05-21',
                'app_menu_time' => 1684647502,
            ],
            [
                'app_menu_id' => 41,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'icon-wallet',
                'app_menu_name' => 'Salary Advance',
                'app_menu_unique' => 'loan',
                'app_menu_url' => 'loan/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Salary Advance',
                'app_menu_seo_author' => 'Salary Advance',
                'app_menu_seo_desc' => 'Salary Advance',
                'app_menu_crumbs_title' => 'Salary Advance',
                'app_menu_crumbs_desc' => 'Salary Advance',
                'app_menu_order' => 6,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-05-21',
                'app_menu_time' => 1684647836,
            ],
            [
                'app_menu_id' => 43,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-cutlery',
                'app_menu_name' => 'Consumable Request',
                'app_menu_unique' => 'request-consumer',
                'app_menu_url' => 'request-consumer/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Consumable Request',
                'app_menu_seo_author' => 'Consumable Request',
                'app_menu_seo_desc' => 'Consumable Request',
                'app_menu_crumbs_title' => 'Consumable Request',
                'app_menu_crumbs_desc' => 'Consumable Request',
                'app_menu_order' => 8,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-05-21',
                'app_menu_time' => 1684648113,
            ],
            [
                'app_menu_id' => 51,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-file',
                'app_menu_name' => 'General',
                'app_menu_unique' => 'general',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => NULL,
                'app_menu_seo_author' => NULL,
                'app_menu_seo_desc' => NULL,
                'app_menu_crumbs_title' => NULL,
                'app_menu_crumbs_desc' => NULL,
                'app_menu_order' => 6,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-05-23',
                'app_menu_time' => 1684825333,
            ],
            [
                'app_menu_id' => 52,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-shopping-cart',
                'app_menu_name' => 'Purchase Order',
                'app_menu_unique' => 'purchase-order',
                'app_menu_url' => 'purchase-order/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Purchase Order',
                'app_menu_seo_author' => 'Purchase Order',
                'app_menu_seo_desc' => 'Purchase Order',
                'app_menu_crumbs_title' => 'Purchase Order',
                'app_menu_crumbs_desc' => 'Purchase Order',
                'app_menu_order' => 9,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686906771,
            ],
            [
                'app_menu_id' => 53,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'icon-docs',
                'app_menu_name' => 'Managerial Approval',
                'app_menu_unique' => 'custom-request',
                'app_menu_url' => 'custom-request/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Managerial Approval',
                'app_menu_seo_author' => 'Managerial Approval',
                'app_menu_seo_desc' => 'Managerial Approval',
                'app_menu_crumbs_title' => 'Managerial Approval',
                'app_menu_crumbs_desc' => 'Managerial Approval',
                'app_menu_order' => 11,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686906900,
            ],
            [
                'app_menu_id' => 55,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-check',
                'app_menu_name' => 'Approval Request',
                'app_menu_unique' => 'approve-all-request',
                'app_menu_url' => 'approve-all-request/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'My Approval',
                'app_menu_seo_author' => 'My Approval',
                'app_menu_seo_desc' => 'My Approval',
                'app_menu_crumbs_title' => 'My Approval',
                'app_menu_crumbs_desc' => 'My Approval',
                'app_menu_order' => 2,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686907860,
            ],
            [
                'app_menu_id' => 56,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-plus',
                'app_menu_name' => 'Manage Payroll',
                'app_menu_unique' => '#',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => NULL,
                'app_menu_seo_author' => NULL,
                'app_menu_seo_desc' => NULL,
                'app_menu_crumbs_title' => NULL,
                'app_menu_crumbs_desc' => NULL,
                'app_menu_order' => 4,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686910792,
            ],
            [
                'app_menu_id' => 57,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-plus',
                'app_menu_name' => 'Inventory',
                'app_menu_unique' => 'store',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Store',
                'app_menu_seo_author' => 'Store',
                'app_menu_seo_desc' => 'Store',
                'app_menu_crumbs_title' => 'Store',
                'app_menu_crumbs_desc' => 'Store',
                'app_menu_order' => 7,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686912669,
            ],
            [
                'app_menu_id' => 58,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-truck',
                'app_menu_name' => 'Logistics',
                'app_menu_unique' => 'logistic',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Vehicle Logistics',
                'app_menu_seo_author' => 'Vehicle Logistics',
                'app_menu_seo_desc' => 'Vehicle Logistics',
                'app_menu_crumbs_title' => 'Vehicle Logistics',
                'app_menu_crumbs_desc' => 'Vehicle Logistics',
                'app_menu_order' => 8,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-06-16',
                'app_menu_time' => 1686912958,
            ],
            [
                'app_menu_id' => 60,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 396,
                'app_menu_icon' => 'ft-file-plus',
                'app_menu_name' => 'Material Requisition',
                'app_menu_unique' => 'material-requisition',
                'app_menu_url' => 'material-requisition/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Material Requisition',
                'app_menu_seo_author' => 'Material Requisition',
                'app_menu_seo_desc' => 'Material Requisition',
                'app_menu_crumbs_title' => 'Material Requisition',
                'app_menu_crumbs_desc' => 'Material Requisition',
                'app_menu_order' => 10,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-07-12',
                'app_menu_time' => 1689155331,
            ],
            [
                'app_menu_id' => 61,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 1,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-upload',
                'app_menu_name' => 'Employee Upload CSV',
                'app_menu_unique' => 'c-employees',
                'app_menu_url' => 'c-employees/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Employee Upload CSV',
                'app_menu_seo_author' => 'Employee Upload CSV',
                'app_menu_seo_desc' => 'Employee Upload CSV',
                'app_menu_crumbs_title' => 'Employee Upload CSV',
                'app_menu_crumbs_desc' => 'Employee Upload CSV',
                'app_menu_order' => 10,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-08-01',
                'app_menu_time' => 1690902738,
            ],
            [
                'app_menu_id' => 62,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 6,
                'app_menu_by' => 396,
                'app_menu_icon' => 'la la-list',
                'app_menu_name' => 'My Files',
                'app_menu_unique' => 'my-files',
                'app_menu_url' => 'my-files/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'My Files',
                'app_menu_seo_author' => 'My Files',
                'app_menu_seo_desc' => 'My Files',
                'app_menu_crumbs_title' => 'My Files',
                'app_menu_crumbs_desc' => 'My Files',
                'app_menu_order' => 2,
                'app_menu_status' => 1,
                'app_menu_date' => '2023-08-23',
                'app_menu_time' => 1692798012,
            ],
            [
                'app_menu_id' => 65,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'ft-file-plus',
                'app_menu_name' => 'My Payslip',
                'app_menu_unique' => 'payroll-slip',
                'app_menu_url' => 'payroll-slip/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'My Payslip',
                'app_menu_seo_author' => 'My Payslip',
                'app_menu_seo_desc' => 'My Payslip',
                'app_menu_crumbs_title' => 'My Payslip',
                'app_menu_crumbs_desc' => 'My Payslip',
                'app_menu_order' => 12,
                'app_menu_status' => 1,
                'app_menu_date' => '2024-08-07',
                'app_menu_time' => 1723018176,
            ],
            [
                'app_menu_id' => 66,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 6,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-file',
                'app_menu_name' => 'Create File',
                'app_menu_unique' => 'create-file',
                'app_menu_url' => 'create-file/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Create File',
                'app_menu_seo_author' => 'Create File',
                'app_menu_seo_desc' => 'Create File',
                'app_menu_crumbs_title' => 'Create File',
                'app_menu_crumbs_desc' => 'Create File',
                'app_menu_order' => 1,
                'app_menu_status' => 1,
                'app_menu_date' => '2024-08-20',
                'app_menu_time' => 1724188827,
            ],
            [
                'app_menu_id' => 67,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 6,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'icon-folder',
                'app_menu_name' => 'General Files',
                'app_menu_unique' => 'general-files',
                'app_menu_url' => 'general-files/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'General Files',
                'app_menu_seo_author' => 'General Files',
                'app_menu_seo_desc' => 'General Files',
                'app_menu_crumbs_title' => 'General Files',
                'app_menu_crumbs_desc' => 'General Files',
                'app_menu_order' => 3,
                'app_menu_status' => 1,
                'app_menu_date' => '2024-09-02',
                'app_menu_time' => 1725273823,
            ],
            [
                'app_menu_id' => 68,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-file',
                'app_menu_name' => 'Budgeting',
                'app_menu_unique' => 'budget',
                'app_menu_url' => 'budget/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Budget & Planning',
                'app_menu_seo_author' => 'Budget & Planning',
                'app_menu_seo_desc' => 'Budget & Planning',
                'app_menu_crumbs_title' => 'Budget & Planning',
                'app_menu_crumbs_desc' => 'Budget & Planning',
                'app_menu_order' => 5,
                'app_menu_status' => 1,
                'app_menu_date' => '2024-11-24',
                'app_menu_time' => 1732456495,
            ],
            [
                'app_menu_id' => 70,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-plus',
                'app_menu_name' => 'Sales Invoice',
                'app_menu_unique' => 'sales-order',
                'app_menu_url' => 'sales-order/',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Sales Invoice',
                'app_menu_seo_author' => 'Sales Invoice',
                'app_menu_seo_desc' => 'Sales Invoice',
                'app_menu_crumbs_title' => 'Sales Invoice',
                'app_menu_crumbs_desc' => 'Sales Invoice',
                'app_menu_order' => 5,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-06-16',
                'app_menu_time' => 1750059302,
            ],
            [
                'app_menu_id' => 72,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-plus',
                'app_menu_name' => 'Manage Products',
                'app_menu_unique' => 'manage-products',
                'app_menu_url' => 'manage-products/',
                'app_menu_url_type' => 'app_link',
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Manage Products',
                'app_menu_seo_author' => 'Manage Products',
                'app_menu_seo_desc' => 'Manage Products',
                'app_menu_crumbs_title' => 'Manage Products',
                'app_menu_crumbs_desc' => 'Manage Products',
                'app_menu_order' => 5,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-11',
                'app_menu_time' => 1754924011,
            ],
            [
                'app_menu_id' => 73,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-list',
                'app_menu_name' => 'Manage Item Category',
                'app_menu_unique' => 'manage-product-categorization',
                'app_menu_url' => 'manage-product-categorization/',
                'app_menu_url_type' => 'app_link',
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Manage Item Category',
                'app_menu_seo_author' => 'Manage Item Category',
                'app_menu_seo_desc' => 'Manage Item Category',
                'app_menu_crumbs_title' => 'Manage Item Category',
                'app_menu_crumbs_desc' => 'Manage Item Category',
                'app_menu_order' => 6,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-11',
                'app_menu_time' => 1754924201,
            ],
            [
                'app_menu_id' => 74,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-cart',
                'app_menu_name' => 'Sales Desk',
                'app_menu_unique' => 'sales-front',
                'app_menu_url' => 'sales-front/',
                'app_menu_url_type' => 'app_link',
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Sales Desk',
                'app_menu_seo_author' => 'Sales Desk',
                'app_menu_seo_desc' => 'Sales Desk',
                'app_menu_crumbs_title' => 'Sales Desk',
                'app_menu_crumbs_desc' => 'Sales Desk',
                'app_menu_order' => 7,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-11',
                'app_menu_time' => 1754924813,
            ],
            [
                'app_menu_id' => 75,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'la la-dollar',
                'app_menu_name' => 'Manage Product Price',
                'app_menu_unique' => 'manage-products-pricing',
                'app_menu_url' => 'manage-products-pricing/',
                'app_menu_url_type' => 'app_link',
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Manage Product Price',
                'app_menu_seo_author' => 'Manage Product Price',
                'app_menu_seo_desc' => 'Manage Product Price',
                'app_menu_crumbs_title' => 'Manage Product Price',
                'app_menu_crumbs_desc' => 'Manage Product Price',
                'app_menu_order' => 5,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-12',
                'app_menu_time' => 1755011030,
            ],
            [
                'app_menu_id' => 76,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'Inventory ',
                'app_menu_name' => NULL,
                'app_menu_unique' => '#',
                'app_menu_url' => '#',
                'app_menu_url_type' => NULL,
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => NULL,
                'app_menu_seo_author' => NULL,
                'app_menu_seo_desc' => NULL,
                'app_menu_crumbs_title' => NULL,
                'app_menu_crumbs_desc' => NULL,
                'app_menu_order' => 3,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-15',
                'app_menu_time' => 1755266031,
            ],
            [
                'app_menu_id' => 77,
                'channel_id' => 397,
                'system_id' => NULL,
                'app_id' => 3,
                'app_menu_by' => 1199,
                'app_menu_icon' => 'ft-folder',
                'app_menu_name' => 'Sales Report',
                'app_menu_unique' => 'sales-app',
                'app_menu_url' => 'sales-app/',
                'app_menu_url_type' => 'app_link',
                'app_menu_desc' => NULL,
                'app_menu_of' => 'app_menu',
                'app_menu_option' => 'list',
                'app_menu_page_title' => 'Sales Report',
                'app_menu_seo_author' => 'Sales Report',
                'app_menu_seo_desc' => 'Sales Report',
                'app_menu_crumbs_title' => 'Sales Report',
                'app_menu_crumbs_desc' => 'Sales Report',
                'app_menu_order' => 10,
                'app_menu_status' => 1,
                'app_menu_date' => '2025-08-20',
                'app_menu_time' => 1755694914,
            ],
        ];
        
        // Insert the data into the 'jiffy_users' table for user
        $jiffyeAppMenu = $this->insertDataIntoTable($database, 'app_menu', $appMenus);
        
        if($jiffyeAppMenu['status'] == false){
            return [
                'status' => false,
                'message' => $jiffyeAppMenu['message']
            ];
        }

        // get the country timezone
        $country = Country::find($businessDetail->country_id);

        // Decode the JSON string in the 'timezones' column
        $timezonesData = json_decode($country->timezones, true);

        // Access the 'zoneName' from the first element of the decoded array
        $zoneName = $timezonesData[0]['zoneName'];

        // create business branch
        $businessBranch = [
            // 'branch_id' => 1,
            'branch_comp_id' => $fullBusinessRecord->jiffy_id,
            'branch_chan_id' => $fullBusinessRecord->jiffy_id,
            'branch_by_comp_id' => null,
            'branch_by' => $fullUserRecord->jiffy_id,
            'branch_name' => 'Head Office',
            'branch_code' => 'HQ',
            'branch_country' => $businessDetail->country_id,
            'branch_state' => $businessDetail->state_id,
            'branch_town' => $businessDetail->city_id,
            'branch_time_zone' => $zoneName,
            'branch_currency' => null,
            'branch_phone_num' => $business->phone_number,
            'branch_type' => null,
            'branch_address' =>  $business->address,
            'branch_sort' => null,
            'branch_date_crted' => date('Y-m-d'),
            'branch_time_crted' => time(),
            'branch_approve' => 1,
            'branch_en_dis' => 1,
        ];

        // Insert the data into the 'jiffy_users' table for user
        $insertBusinessBranch = $this->insertDataIntoTable($database, 'wd_com_branches', $businessBranch);

        if($insertBusinessBranch['status'] == false){
            return [
                'status' => false,
                'message' => $insertBusinessBranch['message']
            ];
        }


        // create business contact
        $businessContact = [
            // 'comp_con_id' => 1,
            'comp_con_frm_id' => $business->phone_number,
            'comp_con_to_id' => $fullBusinessRecord->jiffy_id,
            'comp_con_branch_id' =>  $business->address,
            'comp_con_type' => 7,
            'comp_con_state' => 1,
            'comp_con_date' => date('Y-m-d'),
            'comp_con_action_date' => date('Y-m-d'),
            'comp_con_time' => time(),
        ];

        // Insert the data into the 'jiffy_users' table for user
        $insertBusinessContact = $this->insertDataIntoTable($database, 'wkd_company_con', $businessContact);

        if($insertBusinessContact['status'] == false){
            return [
                'status' => false,
                'message' => $insertBusinessContact['message']
            ];
        }

        return [
            'status' => true,
            'message' => 'Table installed successfully'
        ];

    }

    /**
     * A helper function to read and execute an SQL file in a memory-safe manner.
     *
     * @param \Illuminate\Database\Connection $connection
     * @param string $filePath
     * @throws \Exception
     */
    protected function importSqlFile($connection, $filePath)
    {
        $query = '';
        $handle = fopen($filePath, "r");
        if (!$handle) {
            throw new \Exception("Could not open the SQL file at $filePath.");
        }

        while (($line = fgets($handle)) !== false) {
            if (str_starts_with(trim($line), '--') || trim($line) == '') {
                continue;
            }

            $query .= $line;
            if (str_ends_with(trim($line), ';')) {
                $connection->unprepared($query);
                $query = '';
            }
        }
        fclose($handle);
    }

    public function insertDataIntoTable($dbName, $tableName, $data)
    {
        // 1. Define a temporary connection to the new database.
        // This is necessary to interact with the database created by the previous function.
        Config::set('database.connections.dynamic', [
            'driver' => env('DB_CONNECTION'),
            'host' => env('DB_HOST'),
            'port' => env('DB_PORT'),
            'database' => $dbName,
            'username' => env('DB_USERNAME'),
            'password' => env('DB_PASSWORD'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        // 2. Prepare the data to be inserted.
        // This example assumes you want to insert a new row into the 'app_installed' table.
        // Adjust this array to match the columns and data types of your specific table.

        // $dataToInsert = [
        //     'app_install_id' => 10, // Make sure this is a unique ID if it's a primary key
        //     'app_install_name' => 'New App',
        //     'app_install_desc' => 'A new app entry added via API.',
        //     'app_install_url' => 'https://newapp.example.com',
        //     'app_install_status' => 1,
        //     'app_install_date' => now()->toDateString(),
        //     'app_install_time' => now()->timestamp,
        // ];

        try {


            DB::connection('dynamic')->table($tableName)->insert($data);
            $results = DB::connection('dynamic')->table($tableName)->get();

            

        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Data insertion failed: ' . $e->getMessage()
            ];
        }

        return [
            'status' => true,
            'data' => $results,
            'message' => "Data successfully inserted into '$tableName' table in '$dbName'."
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
