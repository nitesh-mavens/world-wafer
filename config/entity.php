<?php
// for live server

//$permissionArr = [
//    'organization_settings_access' => 'Organization Settings Access',
//    'process_type_manage_access' => 'Process Type Manage Access',
//    'process_type_view_access' => 'Process Type View Access',
//    'process_params_manage_access' => 'Process Params Manage Access',
//    'process_params_view_access' => 'Process Params View Aaccess',
//    'process_values_manage_access' => 'Process Values Manage Access',
//    'process_values_view_access' => 'Process Values View Access',
//    'tools_access' => 'Tools Access',
//    'average_access' => 'Average Access',
//    'recipes_access' => 'Recipes Access',
//    'recipes_group_access' => 'Recipes Group Access',
//    'tool_area_access' => 'Tool Area Access',
//    'wafer_type_access' => 'Wafer Type Access',
//    'settings_access' => 'Settings Access',
//    'docs_category_access' => 'Docs Category Access',
//    'user_manage_access' => 'User Manage Access',
//    'document_access' => 'Document Access',
//    'departments_access' => 'Departments Access',
//    'shipping_charges_access' => 'Shipping Charges Access',
//    'language_access' => 'Language Access',
//    'smtp_access' => 'SMTP Access',
//    'organization_drop_access' => 'Organization Drop Access',
//    'super_admin_access' => 'Super Admin Access',
//    'shipping_menu_access' => 'Shipping Menu Access',
//    'access_lang_helper' => 'Access Lang Helper',
//    'export_menu_access' => 'Export Menu Access',
//    'recipe_name_with_hex_id_access' => 'Recipe Name With Hex-Id Access',
//    'recipe_name_with_site_id_access' => 'Recipe Name With Site-Id Access',
//    'history_version_access' => 'History Version Access',
//    'recipe_site_change_permission' => 'Recipe Site Change Permission',
//    'manage_permission_access' => 'Manage Permission Access',
//    'measurement_type_access' => 'Measurement Type Access',
//    'measurement_type_values_access' => 'Measurement Type Values Access',
//    'bu_access' => 'Business Unit Access',
//    'bu_manage_access' => 'Organization Access',
//    'sites_access' => 'Site Access',
//    'process_flow_access' => 'Process Flow Access',
//];


//for test server

$permissionArr = [
    'bu_access' => 'Business Unit Access',
    'departments_access' => 'Department Access',
    'document_access' => 'Document Access',
    'docs_category_access' => 'Document Category Access',
    'order_documents_access' => 'Document Name In Orders Access',
    'export_menu_access' => 'Export Menu Access',
    'import_menu_access' => 'Import Menu Access',
    'language_access' => 'Language Setting Access',
    'measurement_type_access' => 'Measurement Type Access',
    'measurement_type_values_access' => 'Measurement Type Units Access',
    'manage_permission_access' => 'Manage Permission Access',
    'monthly_report_access' => 'Monthly Report Access',
    'monthly_report_manage_access' => 'Manage Monthly Report Access',
    'add_news_announcement_access' => 'News/Announcment Add Access',
//    'view_news_announcement_access' => 'News/Announcments View Access',
    'bu_manage_access' => 'Organization Access',
    'process_type_manage_access' => 'Process Area Access',
    'process_flow_access' => 'Process Flow Access',
    'process_params_manage_access' => 'Process Parameter Access',
    'process_values_manage_access' => 'Process Parametes Values Access',
    'recipes_access' => 'Recipes Access',
    'shipping_menu_access' => 'Shipping Charges Access',
    'sites_access' => 'Site Access',
    'smtp_access' => 'SMTP Access',
    'synonyms_access' => 'Synonyms Process Parameter Value Access',
    'tools_access' => 'Tool Access',
    'tool_area_access' => 'Tool Area Access',
    'testserver_emails_access' => 'Test Server Email Access',
    'user_manage_access' => 'User Access',
    'wafer_type_access' => 'Wafer Type Access',
    'wafer_type_view_access' => 'Wafer Type View Access',
];

$userpermissionArr = [
    'bu_access' => 'Business Unit Access',
    'departments_access' => 'Department Access',
    'document_access' => 'Document Access',
    'docs_category_access' => 'Document Category Access',
    'order_documents_access' => 'Document Name In Orders Access',
    'export_menu_access' => 'Export Menu Access',
    'import_menu_access' => 'Import Menu Access',
    'language_access' => 'Language Setting Access',
    'measurement_type_access' => 'Measurement Type Access',
    'measurement_type_values_access' => 'Measurement Type Units Access',
    'manage_permission_access' => 'Manage Permission Access',
    //'monthly_report_access' => 'Monthly Report Access',
    //'monthly_report_manage_access' => 'Manage Monthly Report Access',
    'add_news_announcement_access' => 'News/Announcment Access',
//    'view_news_announcement_access' => 'News/Announcments View Access',
    'order_manage_access' => "Orders Access",
    'bu_manage_access' => 'Organization Access',
    //'permission_manage_access' => 'Permission Access',
    'process_type_manage_access' => 'Process Area Access',
    'process_flow_access' => 'Process Flow Access',
    'process_params_manage_access' => 'Process Parameter Access',
    'process_values_manage_access' => 'Process Parametes Values Access',
    'recipes_access' => 'Recipes Access',
    'shipping_menu_access' => 'Shipping Charges Access',
    'sites_access' => 'Site Access',
    'smtp_access' => 'SMTP Access',
    'synonyms_access' => 'Synonyms Process Parameter Value Access',
    'tools_access' => 'Tool Access',
    'tool_area_access' => 'Tool Area Access',
    'testserver_emails_access' => 'Test Server Email Access',
    'user_manage_access' => 'User Access',
    'wafer_type_access' => 'Wafer Type Access',
    //'wafer_type_view_access' => 'Wafer Type View Access',
];

$userpermissionArray = array(
    '<i class="fa fa-home"></i> Home' => array(
        'home_access' => 'Home Access'
    ),
    '<i class="fa fa-files-o"></i> Document Library' => array(
        'document_access' => 'Document Access',
    ),
    '<i class="fa fa-lock"></i> Manage Permission' => array(
        'manage_permission_access' => 'Manage Permission Access',
    ),
    '<i class="fa fa-envelope-o"></i> Messages' => array(
        'messages_access' => 'Messages Access',
    ),
    '<i class="fa fa-newspaper-o"></i> News/Announcements' => array(
        'add_news_announcement_access' => 'News/Announcment Access',
    ),
    '<i class="fa fa-file-text-o"></i> Order' => array(
        'order_manage_access' => "Orders Access",
    ),
    '<i class="fa fa-cogs"></i> Settings' => array(
        'docs_category_access' => 'Document Category Access',
        'order_documents_access' => 'Document Name In Orders Access',
        'language_access' => 'Language Setting Access',
        'smtp_access' => 'SMTP Access',
        'testserver_emails_access' => 'Test Server Email Access',

    ),
    '<i class="fa fa-cog"></i> Site Specific' => array(
        'bu_access' => 'Business Unit Access',
        'departments_access' => 'Department Access',
        'measurement_type_access' => 'Measurement Type Access',
        'measurement_type_values_access' => 'Measurement Type Units Access',
        'bu_manage_access' => 'Organization Access',
        'process_type_manage_access' => 'Process Area Access',
        'process_params_manage_access' => 'Process Parameter Access',
        'process_values_manage_access' => 'Process Parametes Values Access',
        'recipes_access' => 'Recipes Access',
        'shipping_menu_access' => 'Shipping Charges Access',
        'sites_access' => 'Site Access',
        'process_flow_access' => 'Standard Process Flow Access',
        'tools_access' => 'Tool Access',
        'tool_area_access' => 'Tool Area Access',
        'wafer_type_access' => 'Wafer Type Access',
    ),
    '<i class="fa fa-th-large"></i> Stats' => array(
        'stats_access' => 'Stats Access',

    ),
    '<i class="fa fa-user-o"></i> User Management' => array(
        'user_manage_access' => 'User Access',
    )
    
);

$userpermissionArray1 = array(
    '<i class="fa fa-home"></i> Home' =>'home_access' 
    ,
    '<i class="fa fa-files-o"></i> Document Library' => 'document_access'
    ,
    '<i class="fa fa-lock"></i> Manage Permission' => 'manage_permission_access'
    ,
    '<i class="fa fa-envelope-o"></i> Messages' => 'messages_access'
    ,
    '<i class="fa fa-newspaper-o"></i> News/Announcements' =>  'add_news_announcement_access' 
    ,
    '<i class="fa fa-file-text-o"></i> Order' => 'order_manage_access'
    ,
    '<i class="fa fa-cogs"></i> Settings' => array(
        'docs_category_access' => 'Document Category',
        'order_documents_access' => 'Document Name In Orders Access',
        'language_access' => 'Language Settings',
        'smtp_access' => 'SMTP Settings',
        'testserver_emails_access' => 'Test Server Emails',
    ),
    '<i class="fa fa-cog"></i> Site Specific' => array(
        'bu_access' => 'Business Units',
        'departments_access' => 'Departments',
        'measurement_type_access' => 'Measurement Types',
        'measurement_type_values_access' => 'Measurement Type Units',
        'bu_manage_access' => 'Organizations',
        'process_type_manage_access' => 'Process Areas',
        'process_params_manage_access' => 'Process Parameters',
        'process_values_manage_access' => 'Process Parametes Values',
        'recipes_access' => 'Recipes',
        'shipping_menu_access' => 'Shipping Charges',
        'sites_access' => 'Sites',
        'process_flow_access' => 'Standard Process Flows',
        'tool_area_access' => 'Tool Areas',
        'tools_access' => 'Tools',
        'wafer_type_access' => 'Wafer Types',
    ),
    '<i class="fa fa-th-large"></i> Stats' =>'stats_access',
    '<i class="fa fa-user-o"></i> User Management' => 'user_manage_access',
     '<i class="fa fa-arrows"></i> Order Sorting Access' => 'order_drag_access'
    
    
);
 
define('PERMISSION_ARRAY', $permissionArr);
define('USER_PERMISSION_ARRAY', $userpermissionArray1);

$roleArray = [
    '5' => 'Super Admin',
    '1' => 'Admin',
    '2' => 'Wafer Service Engineer',
    '4' => 'Accountant',
];
define('ROLE_ARRAY', $roleArray);
define('STATUS_ACTIVE', 0);
define('STATUS_INACTIVE', 1);
define('STATUS_DELETED', 2);


