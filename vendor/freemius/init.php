<?php
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'dspilot_fs' ) ) {
    // Create a helper function for easy SDK access.
    function dspilot_fs() {
        global $dspilot_fs;

        if ( ! isset( $dspilot_fs ) ) {
            // Include Freemius SDK.
            require_once dirname( __FILE__ ) . '/start.php';

            $dspilot_fs = fs_dynamic_init( array(
                'id'                  => '25801',
                'slug'                => 'discountpilot-dynamic-pricing',
                'premium_slug'        => 'discountpilot-dynamic-pricing-pro',
                'type'                => 'plugin',
                'public_key'          => 'pk_043817771ffeabedf7f9dc8ce2bb0',
                'is_premium'          => false,
                'premium_suffix'      => '(Pro)',
                // If your plugin is a serviceware, set this option to false.
                'has_premium_version' => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                'is_org_compliant'    => true,
                'menu'                => array(
                    'slug'           => 'discountpilot-dynamic-pricing',
                    'support'        => false,
                ),
            ) );
        }

        return $dspilot_fs;
    }

    // Init Freemius.
    dspilot_fs();
    // Signal that SDK was initiated.
    do_action( 'dspilot_fs_loaded' );
}