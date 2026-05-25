<?php
/**
 * English translations
 */
return [

    // ── General ──────────────────────────────────────────────
    'app_name'              => 'Property Valuations',
    'app_tagline'           => 'Real Estate Valuation Management',
    'save'                  => 'Save',
    'cancel'                => 'Cancel',
    'delete'                => 'Delete',
    'edit'                  => 'Edit',
    'add'                   => 'Add',
    'back'                  => 'Back',
    'actions'               => 'Actions',
    'yes_delete'            => 'Yes, delete',
    'confirm_delete'        => 'Confirm Deletion',
    'confirm_delete_msg'    => 'Are you sure you want to delete this valuation? This action cannot be undone.',
    'no_results'            => 'No valuations found.',
    'loading'               => 'Loading…',
    'duplicate'             => 'Duplicate',
    'duplicated'            => 'Valuation duplicated successfully.',

    // ── Navigation ───────────────────────────────────────────
    'nav_dashboard'         => 'Dashboard',
    'nav_add_valuation'     => 'New Valuation',
    'nav_logout'            => 'Log out',
    'nav_profile'           => 'Profile',

    // ── Auth ─────────────────────────────────────────────────
    'login'                 => 'Login',
    'login_title'           => 'Welcome back',
    'login_subtitle'        => 'Sign in to your account',
    'login_btn'             => 'Sign in',
    'login_no_account'      => "Don't have an account?",
    'login_email'           => 'Email address',
    'login_password'        => 'Password',
    'login_invalid'         => 'Invalid email address or password.',
    'login_success'         => 'Login successful. Welcome!',

    'register'              => 'Register',
    'register_title'        => 'Create an account',
    'register_subtitle'     => 'Register to access the system',
    'register_btn'          => 'Create account',
    'register_have_account' => 'Already have an account?',
    'register_success'      => 'Registration successful. Please log in.',
    'register_email_taken'  => 'This email address is already registered.',

    'logout_success'        => 'You have been logged out successfully.',

    // ── Form fields ───────────────────────────────────────────
    'first_name'            => 'First name',
    'last_name'             => 'Last name',
    'email'                 => 'Email address',
    'password'              => 'Password',
    'password_min'          => 'Password must be at least 8 characters.',

    // ── Dashboard ────────────────────────────────────────────
    'dashboard_title'       => 'My Valuations',
    'dashboard_empty'       => 'You have no valuations yet.',
    'dashboard_empty_cta'   => 'Add your first valuation',
    'dashboard_total'       => 'Total valuations',
    'dashboard_upcoming'    => 'Upcoming viewings',
    'dashboard_recent'      => 'Recently added',

    // ── Valuation fields ─────────────────────────────────────
    'valuation'             => 'Valuation',
    'valuations'            => 'Valuations',
    'add_valuation'         => 'Add valuation',
    'edit_valuation'        => 'Edit valuation',
    'client_name'           => 'Client name',
    'client_address'        => 'Client address',
    'purpose'               => 'Purpose of valuation',
    'value_basis'           => 'Basis of value',
    'value_premise'         => 'Premise of value',
    'first_viewing'         => 'First viewing',
    'created_at'            => 'Created',
    'updated_at'            => 'Updated',

    'valuation_added'       => 'Valuation added successfully.',
    'valuation_updated'     => 'Valuation updated successfully.',
    'valuation_deleted'     => 'Valuation deleted successfully.',
    'valuation_not_found'   => 'Valuation not found.',
    'valuation_no_access'   => 'You do not have access to this valuation.',

    // ── ENUM labels ───────────────────────────────────────────
    'purpose_zavarovano_posojanje'   => 'Secured lending',
    'purpose_sodni_postopek'         => 'Court proceedings',
    'purpose_stecajni_postopek'      => 'Insolvency proceedings',
    'purpose_racunovodsko_porocanje' => 'Financial reporting',
    'purpose_davcni_postopek'        => 'Tax proceedings',
    'purpose_poslovna_odlocitev'     => "Client's business decision",

    'basis_trzna_vrednost'           => 'Market value',
    'basis_likvidacijska_vrednost'   => 'Liquidation value',
    'basis_trzna_najemnina'          => 'Market rent',
    'basis_pravicna_vrednost'        => 'Fair value',

    'premise_sedanja_uporaba'          => 'Current or existing use',
    'premise_najgospodarnejsa_uporaba' => 'Highest and best use',
    'premise_redna_likvidacija'        => 'Orderly liquidation',

    // ── Validation ────────────────────────────────────────────
    'field_required'        => 'This field is required.',
    'invalid_email'         => 'Please enter a valid email address.',
    'invalid_datetime'      => 'Please enter a valid date and time.',
    'invalid_option'        => 'Please select a valid option.',

    // ── Search & filter ───────────────────────────────────────
    'search_placeholder'    => 'Search by client…',
    'filter_purpose'        => 'All purposes',
    'filter_basis'          => 'All bases',
    'filter_clear'          => 'Clear filters',
    'search_no_results'     => 'No results match your search.',
    'showing_results'       => 'Showing: %d of %d',
    'sort_by'               => 'Sort',
    'sort_date_desc'        => 'Date ↓',
    'sort_date_asc'         => 'Date ↑',
    'sort_name_asc'         => 'Name A–Z',
    'sort_name_desc'        => 'Name Z–A',

    // ── Print / export ────────────────────────────────────────
    'print_valuation'       => 'Print valuation',
    'print_all'             => 'Print all',
    'export_csv'            => 'Export CSV',
    'print_prepared_by'     => 'Prepared by',
    'print_date'            => 'Print date',
    'print_ref'             => 'Reference',

    // ── Profile ───────────────────────────────────────────────
    'profile_title'         => 'My Profile',
    'profile_info'          => 'Personal information',
    'profile_security'      => 'Security',
    'profile_updated'       => 'Profile updated successfully.',
    'profile_pw_updated'    => 'Password changed successfully.',
    'profile_pw_wrong'      => 'Current password is incorrect.',
    'profile_pw_mismatch'   => 'New passwords do not match.',
    'current_password'      => 'Current password',
    'new_password'          => 'New password',
    'confirm_password'      => 'Confirm new password',
    'member_since'          => 'Member since',
    'total_valuations'      => 'Total valuations',

    // ── Valuation detail ─────────────────────────────────────
    'valuation_detail'      => 'Valuation details',
    'view_detail'           => 'Details',

    // ── Pagination ───────────────────────────────────────────
    'page_prev'             => '← Previous',
    'page_next'             => 'Next →',
    'page_of'               => 'page %d of %d',

    // ── Activity log ─────────────────────────────────────────
    'activity_title'        => 'Activity Log',
    'activity_added'        => 'Added valuation',
    'activity_updated'      => 'Updated valuation',
    'activity_deleted'      => 'Deleted valuation',
    'activity_duplicated'   => 'Duplicated valuation',
    'activity_empty'        => 'No activity recorded yet.',
    'activity_for'          => 'for',

    // ── Upcoming widget ──────────────────────────────────────
    'upcoming_title'        => 'Upcoming Viewings',
    'upcoming_empty'        => 'No upcoming viewings.',
    'upcoming_today'        => 'Today',
    'upcoming_tomorrow'     => 'Tomorrow',
    'upcoming_days'         => 'in %d days',

    // ── Chart ────────────────────────────────────────────────
    'chart_title'           => 'Valuations by Purpose',
    'chart_monthly'         => 'Monthly Overview',

    // ── 404 ──────────────────────────────────────────────────
    '404_title'             => 'Page Not Found',
    '404_heading'           => '404 — Page Not Found',
    '404_text'              => 'The page you are looking for does not exist or has been moved.',
    '404_cta'               => 'Back to dashboard',

    // ── Landing / home page ───────────────────────────────────
    'home_hero_label'       => 'Professional tools for valuers',
    'home_hero_title'       => 'Real Estate Valuation Management',
    'home_hero_subtitle'    => 'Track clients, valuation purposes, bases of value, and viewing appointments — all in one place.',
    'home_cta_join'         => 'Get started for free',
    'home_cta_login'        => 'Log in',
    'home_cta_register'     => 'Register',
    'home_feature1_title'   => 'Full overview',
    'home_feature1_text'    => 'All valuations in one place with search, filters, and sorting.',
    'home_feature2_title'   => 'Viewing tracker',
    'home_feature2_text'    => 'Upcoming appointments always in view — never miss a viewing.',
    'home_feature3_title'   => 'Bilingual',
    'home_feature3_text'    => 'Interface in Slovenian and English with a single click.',
    'home_feature4_title'   => 'Secure data',
    'home_feature4_text'    => 'Your data is protected with bcrypt passwords and PDO queries.',
    'home_stats_users'      => 'active valuers',
    'home_stats_vals'       => 'valuations created',
    'home_stats_uptime'     => 'uptime',
    'home_already'          => 'Already have an account?',

    // ── Profile — extended ────────────────────────────────────
    'profile_photo'         => 'Profile photo',
    'profile_photo_change'  => 'Change photo',
    'profile_photo_remove'  => 'Remove photo',
    'profile_photo_hint'    => 'JPG or PNG, max 2 MB',
    'profile_photo_updated' => 'Profile photo updated.',
    'profile_photo_removed' => 'Profile photo removed.',
    'profile_photo_invalid' => 'Invalid file. Only JPG and PNG under 2 MB are allowed.',
    'profile_stats'         => 'Statistics',
    'stat_total'            => 'Total valuations',
    'stat_upcoming'         => 'Upcoming viewings',
    'stat_this_month'       => 'This month',
    'stat_last_action'      => 'Last activity',

    // ── Login hero (translated) ───────────────────────────────
    'login_hero_title'      => 'Your valuations in one place',
    'login_hero_text'       => 'Manage all real estate valuation processes clearly and efficiently.',

    // ── Search hint ───────────────────────────────────────────
    'search_placeholder'    => 'Search by client or address…',

    // ── Datetime ──────────────────────────────────────────────
    'viewing_date_hint'     => 'Format: DD.MM.YYYY HH:MM (24h) — year cannot be in the future',
];
