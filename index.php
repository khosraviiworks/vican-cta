<?php
/*
Plugin Name: Vican CTA
Description: دکمه تماس شناور با منوی مشاوره، واتساپ، تلگرام و ...
Version: 1.2
Author: vican
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'VICAN_CTA_VERSION', '1.2' );

// ------------------------------------------------------------------
// 1. Enqueue Frontend Scripts & Styles
// ------------------------------------------------------------------
function vican_floating_cta_enqueue() {
    wp_enqueue_style( 'vican-floating-cta-style', plugin_dir_url( __FILE__ ) . 'style.css', [], VICAN_CTA_VERSION );
    wp_enqueue_script( 'vican-floating-cta-script', plugin_dir_url( __FILE__ ) . 'js/script.js', [], VICAN_CTA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'vican_floating_cta_enqueue' );

// ------------------------------------------------------------------
// 2. Admin Menu & Settings Registration
// ------------------------------------------------------------------
function vican_cta_admin_menu() {
    add_menu_page(
        'Vican CTA Settings',
        'Vican CTA',
        'manage_options',
        'vican-cta',
        'vican_cta_settings_page',
        'dashicons-megaphone',
        100
    );
}
add_action( 'admin_menu', 'vican_cta_admin_menu' );

function vican_cta_register_settings() {
    register_setting( 'vican_cta_options_group', 'vican_cta_enabled', [
        'sanitize_callback' => 'vican_cta_sanitize_enabled',
    ] );
    register_setting( 'vican_cta_options_group', 'vican_cta_colors', [
        'sanitize_callback' => 'vican_cta_sanitize_colors',
    ] );
    register_setting( 'vican_cta_options_group', 'vican_cta_items', [
        'sanitize_callback' => 'vican_cta_sanitize_items',
    ] );
    register_setting( 'vican_cta_options_group', 'vican_cta_predefined', [
        'sanitize_callback' => 'vican_cta_sanitize_predefined',
    ] );
}
add_action( 'admin_init', 'vican_cta_register_settings' );

function vican_cta_admin_scripts( $hook ) {
    if ( $hook !== 'toplevel_page_vican-cta' ) {
        return;
    }
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'vican-cta-admin', plugin_dir_url( __FILE__ ) . 'js/admin-script.js', [ 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ], VICAN_CTA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'vican_cta_admin_scripts' );

// ------------------------------------------------------------------
// 3. Shared defaults / config helpers (kept in one place — DRY)
// ------------------------------------------------------------------
function vican_cta_default_colors() {
    return [
        'btn_bg'          => '#F3EDE5',
        'btn_hover'       => '#ead9c3',
        'menu_bg'         => '#ffffff',
        'menu_text'       => '#333333',
        'menu_hover'      => '#f8f8f8',
        'menu_hover_text' => '#e67700',
    ];
}

function vican_cta_default_items() {
    return [
        [
            'title'  => 'ارتباط از طریق تلگرام',
            'url'    => 'https://t.me/Hurixa_admin',
            'target' => '_blank',
            'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 32 32"><circle cx="16" cy="16" r="14.5" fill="#ffffff"></circle><path fill="#80d8ff" d="M30.5 16c0-1.339-.196-2.631-.536-3.862C27.83 6.787 22.612 3 16.5 3 8.492 3 2 9.492 2 17.5c0 1.339.196 2.631.536 3.862C4.67 26.713 9.888 30.5 16 30.5c8.008 0 14.5-6.492 14.5-14.5z"></path><path fill="#455a64" d="M15.737 31C7.474 31 1 24.411 1 16c0-3.629 1.237-7.111 3.485-9.804a.5.5 0 0 1 .768.641C3.155 9.35 2 12.604 2 16c0 7.851 6.034 14 13.737 14C23.602 30 30 23.72 30 16S23.602 2 15.737 2c-2.44 0-4.813.62-6.858 1.792a.5.5 0 0 1-.496-.869C10.579 1.665 13.122 1 15.737 1 24.153 1 31 7.729 31 16s-6.847 15-15.263 15z"></path><path fill="#455a64" d="M7.543 4.552c0 .275-.225.5-.5.5a.501.501 0 0 1-.5-.5.5.5 0 0 1 1 0z"></path><path fill="#eceff1" d="M13.25 22.875c-.486 0-.403-.184-.571-.646l-1.429-4.703 11-6.526z"></path><path fill="#cfd8dc" d="M13.25 22.875c.375 0 .541-.171.75-.375l2-1.945-2.495-1.504z"></path><path fill="#ffffff" d="m13.505 19.051 6.045 4.466c.69.38 1.188.183 1.359-.641l2.461-11.595c.252-1.01-.385-1.468-1.045-1.169L7.876 15.685c-.986.396-.979.946-.18 1.191l3.708 1.157 8.584-5.416c.405-.246.777-.114.473.157z"></path></svg>',
        ],
        [
            'title'  => 'ارتباط از طریق تماس تلفنی',
            'url'    => 'tel:09125287261',
            'target' => '_self',
            'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 32 32"><g><linearGradient id="a" x1="2.794" x2="25.809" y1="29.867" y2="5.701" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#00a1e2"></stop><stop offset="1" stop-color="#00e0a5"></stop></linearGradient><path fill="url(#a)" d="M16 1a15 15 0 1 0 15 15A15 15 0 0 0 16 1zm.643 9.214a5.149 5.149 0 0 1 5.143 5.143H20.5a3.861 3.861 0 0 0-3.857-3.857zM20.808 25c-.039 0-3.9-.066-8.865-4.943C7.066 15.094 7 11.231 7 11.192 7 10.711 10 7 10.663 7c.23 0 .409.156.605.39.472.562 2.559 3.856 2.463 4.405-.046.258-.265.454-.893.981a7.416 7.416 0 0 0-.866.8 6.906 6.906 0 0 0 .566 1.526 9.435 9.435 0 0 0 4.362 4.36 6.906 6.906 0 0 0 1.526.566 7.416 7.416 0 0 0 .8-.866c.527-.628.723-.847.981-.893.549-.1 3.843 1.991 4.405 2.463.234.2.39.375.39.605C25 22 21.289 25 20.808 25zm2.906-9.643a7.079 7.079 0 0 0-7.071-7.071V7A8.367 8.367 0 0 1 25 15.357z"></path></g></svg>',
        ],
    ];
}

/**
 * Static configuration for the four predefined CTA actions: labels,
 * input placeholders, default order/target and a bundled default icon.
 * Centralising this avoids duplicating logic between the admin page,
 * the sanitizer and the frontend renderer.
 */
function vican_cta_predefined_config() {
    static $config = null;

    if ( null !== $config ) {
        return $config;
    }

    $config = [
        'telegram'  => [
            'label'       => 'Telegram',
            'placeholder' => '@username or https://t.me/username',
            'target'      => '_blank',
            'default_icon'=> vican_cta_default_items()[0]['icon'],
            'defaults'    => [
                'enabled'   => '0',
                'title'     => 'تلگرام',
                'value'     => '',
                'icon_type' => 'default',
                'icon'      => '',
                'order'     => 100,
                'color'     => '',
            ],
        ],
        'instagram' => [
            'label'       => 'Instagram',
            'placeholder' => '@username or https://instagram.com/username',
            'target'      => '_blank',
            'default_icon'=> '<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 32 32"><defs><linearGradient id="vican-ig-grad" x1="0" y1="32" x2="32" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#ffd600"></stop><stop offset="0.5" stop-color="#ff3b7f"></stop><stop offset="1" stop-color="#a233ff"></stop></linearGradient></defs><rect x="2" y="2" width="28" height="28" rx="8" fill="url(#vican-ig-grad)"></rect><rect x="9" y="9" width="14" height="14" rx="5" fill="none" stroke="#ffffff" stroke-width="2"></rect><circle cx="16" cy="16" r="4" fill="none" stroke="#ffffff" stroke-width="2"></circle><circle cx="22.5" cy="9.5" r="1.4" fill="#ffffff"></circle></svg>',
            'defaults'    => [
                'enabled'   => '0',
                'title'     => 'اینستاگرام',
                'value'     => '',
                'icon_type' => 'default',
                'icon'      => '',
                'order'     => 200,
                'color'     => '',
            ],
        ],
        'phone'     => [
            'label'       => 'Phone Call',
            'placeholder' => '09123456789',
            'target'      => '_self',
            'default_icon'=> vican_cta_default_items()[1]['icon'],
            'defaults'    => [
                'enabled'   => '0',
                'title'     => 'تماس تلفنی',
                'value'     => '',
                'icon_type' => 'default',
                'icon'      => '',
                'order'     => 300,
                'color'     => '',
            ],
        ],
        'whatsapp'  => [
            'label'       => 'WhatsApp',
            'placeholder' => '+989123456789',
            'target'      => '_blank',
            'default_icon'=> '<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 32 32"><circle cx="16" cy="16" r="15" fill="#25D366"></circle><path fill="#ffffff" d="M16 6.5c-5.25 0-9.5 4.25-9.5 9.5 0 1.68.44 3.26 1.22 4.63L6.5 25.5l5.06-1.33a9.44 9.44 0 0 0 4.44 1.13c5.25 0 9.5-4.25 9.5-9.5S21.25 6.5 16 6.5zm5.54 13.4c-.24.66-1.38 1.27-1.9 1.33-.49.06-1.03.25-3.44-.72-2.9-1.16-4.77-4.08-4.92-4.27-.14-.19-1.18-1.57-1.18-3 0-1.42.75-2.12 1.02-2.41.27-.29.58-.36.78-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2 .9 2.15.07.15.12.33.02.53-.1.19-.15.31-.3.48-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.13.63-.08.17-.2.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.68.79 1.97.93.29.15.49.22.56.34.07.13.07.72-.17 1.38z"></path></svg>',
            'defaults'    => [
                'enabled'   => '0',
                'title'     => 'واتساپ',
                'value'     => '',
                'icon_type' => 'default',
                'icon'      => '',
                'order'     => 400,
                'color'     => '',
            ],
        ],
    ];

    return $config;
}

function vican_cta_default_predefined() {
    $defaults = [];
    foreach ( vican_cta_predefined_config() as $type => $cfg ) {
        $defaults[ $type ] = $cfg['defaults'];
    }
    return $defaults;
}

/**
 * Turns the raw value stored for a predefined action (a username, a
 * phone number, or a full URL) into a real, usable href.
 */
function vican_cta_build_predefined_url( $type, $value ) {
    $value = trim( (string) $value );

    if ( '' === $value ) {
        return '';
    }

    switch ( $type ) {
        case 'phone':
            $digits = preg_replace( '/[^0-9+]/', '', $value );
            return 'tel:' . $digits;

        case 'whatsapp':
            $digits = preg_replace( '/[^0-9]/', '', $value );
            return $digits ? 'https://wa.me/' . $digits : '';

        case 'telegram':
            if ( preg_match( '#^https?://#i', $value ) ) {
                return esc_url_raw( $value );
            }
            return 'https://t.me/' . ltrim( $value, '@' );

        case 'instagram':
            if ( preg_match( '#^https?://#i', $value ) ) {
                return esc_url_raw( $value );
            }
            return 'https://instagram.com/' . ltrim( $value, '@' );

        default:
            return esc_url_raw( $value );
    }
}

/**
 * Allowed SVG markup for wp_kses(), used to sanitize the user-supplied
 * icon fields (both custom items and predefined "custom SVG" icons)
 * while still allowing multi-colored/gradient icons to be pasted in.
 */
function vican_cta_svg_allowed_html() {
    return [
        'svg'            => [
            'xmlns'         => true,
            'width'         => true,
            'height'        => true,
            'viewbox'       => true,
            'version'       => true,
            'fill'          => true,
            'stroke'        => true,
            'stroke-width'  => true,
            'class'         => true,
        ],
        'title'          => [],
        'defs'           => [],
        'style'          => [],
        'g'              => [
            'fill'      => true,
            'stroke'    => true,
            'transform' => true,
        ],
        'path'           => [
            'd'            => true,
            'fill'         => true,
            'stroke'       => true,
            'stroke-width' => true,
            'transform'    => true,
        ],
        'circle'         => [
            'cx'     => true,
            'cy'     => true,
            'r'      => true,
            'fill'   => true,
            'stroke' => true,
        ],
        'rect'           => [
            'x'      => true,
            'y'      => true,
            'width'  => true,
            'height' => true,
            'rx'     => true,
            'ry'     => true,
            'fill'   => true,
            'stroke' => true,
        ],
        'ellipse'        => [
            'cx'   => true,
            'cy'   => true,
            'rx'   => true,
            'ry'   => true,
            'fill' => true,
        ],
        'polygon'        => [
            'points' => true,
            'fill'   => true,
        ],
        'polyline'       => [
            'points' => true,
            'fill'   => true,
            'stroke' => true,
        ],
        'line'           => [
            'x1'     => true,
            'y1'     => true,
            'x2'     => true,
            'y2'     => true,
            'stroke' => true,
        ],
        'lineargradient' => [
            'id'            => true,
            'x1'            => true,
            'y1'            => true,
            'x2'            => true,
            'y2'            => true,
            'gradientunits' => true,
        ],
        'radialgradient' => [
            'id'            => true,
            'cx'            => true,
            'cy'            => true,
            'r'             => true,
            'gradientunits' => true,
        ],
        'stop'           => [
            'offset'       => true,
            'stop-color'   => true,
            'stop-opacity' => true,
        ],
    ];
}

// ------------------------------------------------------------------
// 4. Sanitization callbacks (run automatically by register_setting)
// ------------------------------------------------------------------
function vican_cta_sanitize_enabled( $input ) {
    return empty( $input ) ? '0' : '1';
}

function vican_cta_sanitize_colors( $input ) {
    $defaults = vican_cta_default_colors();
    $output   = [];

    foreach ( $defaults as $key => $default_value ) {
        $value            = isset( $input[ $key ] ) ? $input[ $key ] : '';
        $sanitized         = sanitize_hex_color( $value );
        $output[ $key ]   = $sanitized ? $sanitized : $default_value;
    }

    return $output;
}

function vican_cta_sanitize_items( $input ) {
    if ( ! is_array( $input ) ) {
        return [];
    }

    $output = [];

    foreach ( $input as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }

        $title = isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : '';
        $url   = isset( $item['url'] ) ? esc_url_raw( $item['url'] ) : '';

        // Skip fully empty rows (e.g. an "Add New Item" row left blank).
        if ( '' === $title && '' === $url ) {
            continue;
        }

        $output[] = [
            'title'  => $title,
            'url'    => $url,
            'target' => ( isset( $item['target'] ) && '_blank' === $item['target'] ) ? '_blank' : '_self',
            'icon'   => isset( $item['icon'] ) ? wp_kses( $item['icon'], vican_cta_svg_allowed_html() ) : '',
        ];
    }

    return $output;
}

function vican_cta_sanitize_predefined( $input ) {
    $config = vican_cta_predefined_config();
    $output = [];

    foreach ( $config as $type => $cfg ) {
        $row = ( isset( $input[ $type ] ) && is_array( $input[ $type ] ) ) ? $input[ $type ] : [];

        $output[ $type ] = [
            'enabled'   => empty( $row['enabled'] ) ? '0' : '1',
            'title'     => isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '',
            'value'     => isset( $row['value'] ) ? sanitize_text_field( $row['value'] ) : '',
            'icon_type' => ( isset( $row['icon_type'] ) && 'custom' === $row['icon_type'] ) ? 'custom' : 'default',
            'icon'      => isset( $row['icon'] ) ? wp_kses( $row['icon'], vican_cta_svg_allowed_html() ) : '',
            'order'     => isset( $row['order'] ) ? (int) $row['order'] : $cfg['defaults']['order'],
            'color'     => ( ! empty( $row['color'] ) && sanitize_hex_color( $row['color'] ) ) ? sanitize_hex_color( $row['color'] ) : '',
        ];
    }

    return $output;
}

// ------------------------------------------------------------------
// 5. Admin Settings Page Output
// ------------------------------------------------------------------
function vican_cta_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $enabled    = get_option( 'vican_cta_enabled', '1' );
    $colors     = wp_parse_args( get_option( 'vican_cta_colors', [] ), vican_cta_default_colors() );
    $items      = get_option( 'vican_cta_items', vican_cta_default_items() );
    $predefined = get_option( 'vican_cta_predefined', vican_cta_default_predefined() );
    $config     = vican_cta_predefined_config();
    ?>
    <style>
        .vican-cta-admin-field { margin-bottom: 10px; }
        #vican-cta-predefined-table td { vertical-align: top; padding-top: 12px; }
        #vican-cta-predefined-table .vican-custom-icon-field { width: 100%; font-family: monospace; margin-top: 6px; }
        #vican-cta-predefined-table input[type="text"],
        #vican-cta-predefined-table input[type="number"] { width: 100%; }
        #vican-cta-predefined-table input[type="number"] { max-width: 80px; }
    </style>
    <div class="wrap">
        <h1>Vican CTA Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'vican_cta_options_group' ); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">Enable CTA</th>
                    <td>
                        <label>
                            <input type="checkbox" name="vican_cta_enabled" value="1" <?php checked( 1, $enabled, true ); ?> />
                            Show floating CTA on the website
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Colors</th>
                    <td>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[btn_bg]" value="<?php echo esc_attr( $colors['btn_bg'] ); ?>" class="vican-color-picker" data-default-color="#F3EDE5" />
                            <span class="description">Main Button Background</span>
                        </div>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[btn_hover]" value="<?php echo esc_attr( $colors['btn_hover'] ); ?>" class="vican-color-picker" data-default-color="#ead9c3" />
                            <span class="description">Main Button Hover</span>
                        </div>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[menu_bg]" value="<?php echo esc_attr( $colors['menu_bg'] ); ?>" class="vican-color-picker" data-default-color="#ffffff" />
                            <span class="description">Menu Item Background</span>
                        </div>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[menu_text]" value="<?php echo esc_attr( $colors['menu_text'] ); ?>" class="vican-color-picker" data-default-color="#333333" />
                            <span class="description">Menu Item Text</span>
                        </div>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[menu_hover]" value="<?php echo esc_attr( $colors['menu_hover'] ); ?>" class="vican-color-picker" data-default-color="#f8f8f8" />
                            <span class="description">Menu Item Hover Background</span>
                        </div>
                        <div class="vican-cta-admin-field">
                            <input type="text" name="vican_cta_colors[menu_hover_text]" value="<?php echo esc_attr( $colors['menu_hover_text'] ); ?>" class="vican-color-picker" data-default-color="#e67700" />
                            <span class="description">Menu Item Hover Text</span>
                        </div>
                    </td>
                </tr>
            </table>

            <hr>
            <h2>Predefined CTA Actions</h2>
            <p>Enable any of these common contact actions. They're combined with your custom items below and sorted together by the <strong>Order</strong> value (lower numbers appear first; custom items below default to their row position).</p>

            <table class="wp-list-table widefat fixed striped" id="vican-cta-predefined-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">Enable</th>
                        <th style="width: 12%;">Action</th>
                        <th style="width: 18%;">Title</th>
                        <th style="width: 20%;">URL / Phone</th>
                        <th style="width: 24%;">Icon</th>
                        <th style="width: 80px;">Order</th>
                        <th style="width: 110px;">Color</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $config as $type => $cfg ) :
                        $row = wp_parse_args( isset( $predefined[ $type ] ) ? $predefined[ $type ] : [], $cfg['defaults'] );
                        ?>
                        <tr>
                            <td>
                                <label>
                                    <input type="checkbox" name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][enabled]" value="1" <?php checked( '1', $row['enabled'] ); ?> />
                                </label>
                            </td>
                            <td><strong><?php echo esc_html( $cfg['label'] ); ?></strong></td>
                            <td>
                                <input type="text" name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][title]" value="<?php echo esc_attr( $row['title'] ); ?>" class="regular-text" />
                            </td>
                            <td>
                                <input type="text" name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][value]" value="<?php echo esc_attr( $row['value'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $cfg['placeholder'] ); ?>" />
                            </td>
                            <td>
                                <select name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][icon_type]" class="vican-icon-type-select">
                                    <option value="default" <?php selected( 'default', $row['icon_type'] ); ?>>Default Icon</option>
                                    <option value="custom" <?php selected( 'custom', $row['icon_type'] ); ?>>Custom SVG</option>
                                </select>
                                <textarea name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][icon]" rows="3" class="vican-custom-icon-field" placeholder="<svg>...</svg>"><?php echo esc_textarea( $row['icon'] ); ?></textarea>
                            </td>
                            <td>
                                <input type="number" step="1" name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][order]" value="<?php echo esc_attr( $row['order'] ); ?>" />
                            </td>
                            <td>
                                <input type="text" name="vican_cta_predefined[<?php echo esc_attr( $type ); ?>][color]" value="<?php echo esc_attr( $row['color'] ); ?>" class="vican-color-picker" data-default-color="" />
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <hr>
            <h2>Custom Menu Items</h2>
            <p>Drag and drop rows to reorder them. Use SVG code for icons.</p>

            <table class="wp-list-table widefat fixed striped" id="vican-cta-items-table">
                <thead>
                    <tr>
                        <th style="width: 40px; cursor: move;">↕️</th>
                        <th style="width: 25%;">Title</th>
                        <th style="width: 25%;">URL</th>
                        <th style="width: 10%;">New Tab</th>
                        <th style="width: 30%;">Icon (SVG HTML)</th>
                        <th style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody id="vican-cta-items-body">
                    <?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
                        <?php foreach ( $items as $index => $item ) : ?>
                            <tr>
                                <td style="cursor: move;">☰</td>
                                <td><input type="text" name="vican_cta_items[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( $item['title'] ); ?>" class="regular-text" style="width: 100%;" /></td>
                                <td><input type="url" name="vican_cta_items[<?php echo esc_attr( $index ); ?>][url]" value="<?php echo esc_url( $item['url'] ); ?>" class="regular-text" style="width: 100%;" /></td>
                                <td>
                                    <select name="vican_cta_items[<?php echo esc_attr( $index ); ?>][target]">
                                        <option value="_self" <?php selected( $item['target'] ?? '_self', '_self' ); ?>>No</option>
                                        <option value="_blank" <?php selected( $item['target'] ?? '_self', '_blank' ); ?>>Yes</option>
                                    </select>
                                </td>
                                <td><textarea name="vican_cta_items[<?php echo esc_attr( $index ); ?>][icon]" rows="3" style="width: 100%; font-family: monospace;"><?php echo esc_textarea( $item['icon'] ); ?></textarea></td>
                                <td><button type="button" class="button vican-remove-row">Remove</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <p><button type="button" class="button button-secondary" id="vican-add-row">Add New Item</button></p>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// ------------------------------------------------------------------
// 6. Build the combined, ordered list of menu entries
// ------------------------------------------------------------------
function vican_cta_get_menu_entries() {
    $entries = [];

    $items = get_option( 'vican_cta_items', vican_cta_default_items() );

    if ( is_array( $items ) ) {
        foreach ( array_values( $items ) as $index => $item ) {
            $title = isset( $item['title'] ) ? $item['title'] : '';
            $url   = isset( $item['url'] ) ? $item['url'] : '';

            if ( '' === $title || '' === $url ) {
                continue;
            }

            $entries[] = [
                'title'  => $title,
                'url'    => $url,
                'target' => ( isset( $item['target'] ) && '_blank' === $item['target'] ) ? '_blank' : '_self',
                'icon'   => isset( $item['icon'] ) ? $item['icon'] : '',
                'accent' => '',
                'order'  => $index,
            ];
        }
    }

    $config     = vican_cta_predefined_config();
    $predefined = get_option( 'vican_cta_predefined', vican_cta_default_predefined() );

    if ( is_array( $predefined ) ) {
        foreach ( $config as $type => $cfg ) {
            $row = wp_parse_args( isset( $predefined[ $type ] ) ? $predefined[ $type ] : [], $cfg['defaults'] );

            if ( empty( $row['enabled'] ) || '' === trim( (string) $row['value'] ) ) {
                continue;
            }

            $url = vican_cta_build_predefined_url( $type, $row['value'] );

            if ( '' === $url ) {
                continue;
            }

            $icon = $cfg['default_icon'];
            if ( 'custom' === $row['icon_type'] && ! empty( $row['icon'] ) ) {
                $icon = $row['icon'];
            }

            $entries[] = [
                'title'  => '' !== $row['title'] ? $row['title'] : $cfg['label'],
                'url'    => $url,
                'target' => $cfg['target'],
                'icon'   => $icon,
                'accent' => $row['color'],
                'order'  => (int) $row['order'],
            ];
        }
    }

    usort( $entries, function ( $a, $b ) {
        return $a['order'] <=> $b['order'];
    } );

    return $entries;
}

// ------------------------------------------------------------------
// 7. Render Frontend
// ------------------------------------------------------------------
function vican_floating_cta_render() {
    $enabled = get_option( 'vican_cta_enabled', '1' );
    if ( ! $enabled ) {
        return;
    }

    $colors  = wp_parse_args( get_option( 'vican_cta_colors', [] ), vican_cta_default_colors() );
    $entries = vican_cta_get_menu_entries();

    // Inject dynamic colors as CSS variables.
    ?>
    <style>
        :root {
            --vican-btn-bg: <?php echo esc_attr( $colors['btn_bg'] ); ?>;
            --vican-btn-hover: <?php echo esc_attr( $colors['btn_hover'] ); ?>;
            --vican-menu-bg: <?php echo esc_attr( $colors['menu_bg'] ); ?>;
            --vican-menu-text: <?php echo esc_attr( $colors['menu_text'] ); ?>;
            --vican-menu-hover: <?php echo esc_attr( $colors['menu_hover'] ); ?>;
            --vican-menu-hover-text: <?php echo esc_attr( $colors['menu_hover_text'] ); ?>;
        }
    </style>

    <div class="vican-fab-container">
        <div class="vican-fab-backdrop"></div>

        <?php /*
         * The menu is always in the markup (so it works with JS
         * disabled-tolerant progressive enhancement is not possible
         * here since opening requires JS anyway), but it is hidden via
         * CSS with no layout footprint by default — see style.css.
         * This is what prevents both the initial flicker/flash and
         * the invisible-overlay click-blocking issue.
         */ ?>
        <div class="vican-fab-menu" role="menu" aria-hidden="true">
            <?php foreach ( $entries as $entry ) :
                $item_style = '';
                if ( ! empty( $entry['accent'] ) ) {
                    $item_style = ' style="--vican-item-accent:' . esc_attr( $entry['accent'] ) . ';"';
                }
                $rel = '_blank' === $entry['target'] ? ' rel="noopener noreferrer"' : '';
                ?>
                <a
                    href="<?php echo esc_url( $entry['url'] ); ?>"
                    target="<?php echo esc_attr( $entry['target'] ); ?>"
                    role="menuitem"
                    <?php echo $item_style; /* phpcs: value built above via esc_attr(), safe to output */ ?>
                    <?php echo $rel; /* phpcs: static, safe to output */ ?>
                >
                    <span class="vican-icon"><?php echo $entry['icon']; /* Sanitized on save via wp_kses(). */ ?></span>
                    <?php echo esc_html( $entry['title'] ); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <button type="button" class="vican-fab-button" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo esc_attr__( 'باز کردن منوی ارتباط با ما', 'vican-cta' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" version="1.2" viewBox="0 0 708 647" width="50">
                <title>cta</title>
                <style>
                    .s0 { fill: #8E694A } 
                    .s1 { fill: #ffd2b4 } 
                    .s2 { fill: #6e2e07 } 
                    .s3 { fill: #4c4a40 } 
                </style>
                <g>
                    <path class="s0" d="m28 624.7c0-6.8 1-13.7 3-20.3 2.1-6.6 5-12.8 8.9-18.6 3.9-5.7 8.6-10.9 14-15.3 5.4-4.4 11.4-8 17.9-10.7l165.4-69q0.8-0.4 1.8-0.7 0.9-0.3 1.8-0.5 1-0.1 1.9-0.2 1-0.1 1.9-0.1h219.5c2.6 0 5.1 0.5 7.5 1.5l165.4 69c6.5 2.7 12.5 6.3 17.9 10.7 5.4 4.4 10.1 9.6 14 15.3 3.8 5.8 6.8 12 8.8 18.6 2 6.6 3.1 13.5 3.1 20.3v18.8h-652.8z"/>
                    <path class="s0" d="m637 559.8l-165.4-69q-0.9-0.4-1.8-0.7-0.9-0.3-1.9-0.5-0.9-0.1-1.9-0.2-0.9-0.1-1.9-0.1h-109.7v154.2h326.4v-18.8c0-6.8-1.1-13.7-3.1-20.3-2-6.6-5-12.8-8.8-18.6-3.9-5.7-8.6-10.9-14-15.3-5.4-4.4-11.4-8-17.9-10.7z"/>
                    <path class="s1" d="m354.4 643.5c-38.4 0-69.4-11.7-91.9-34.7-37.7-38.5-37.1-95-37-101.1v-93.1c0-10.4 8.6-18.8 19.1-18.8h219.5c10.6 0 19.1 8.4 19.1 18.8v93.1c0.2 6.1 0.7 62.6-36.9 101.1-22.6 23-53.5 34.7-91.9 34.7zm-109.8-135.5h0.1z"/>
                    <path class="s1" d="m483.2 414.6c0-10.4-8.5-18.8-19.1-18.8h-109.7v247.7c38.4 0 69.3-11.7 91.9-34.7 37.6-38.5 37.1-95 36.9-101.1z"/>
                    <path class="s2" d="m354.4 426.3c-53 0-102.4-19.6-139.2-55.4-41.1-39.9-62.8-96.3-62.8-163.2v-6.5c0-129.6 69.8-198.2 202-198.2 132.1 0 202 68.6 202 198.2v6.5c0 66.9-21.7 123.3-62.8 163.2-36.8 35.8-86.2 55.4-139.2 55.4z"/>
                    <path class="s2" d="m493.6 370.9c41.1-39.9 62.8-96.3 62.8-163.2v-6.5c0-129.6-69.9-198.2-202-198.2v423.3c53 0 102.4-19.6 139.2-55.4z"/>
                    <path class="s3" d="m211.5 382.3h-51c-31.6 0-57.3-25.3-57.3-56.3v-80.7c0-31.1 25.7-56.3 57.3-56.3h51c10.6 0 19.2 8.4 19.2 18.7v155.8c0 10.3-8.6 18.8-19.2 18.8z"/>
                    <path class="s3" d="m548.2 382.3h-51c-10.5 0-19.1-8.5-19.1-18.8v-155.8c0-10.3 8.6-18.7 19.1-18.7h51c31.7 0 57.4 25.2 57.4 56.3v80.7c0 31-25.7 56.3-57.4 56.3z"/>
                    <path class="s1" d="m354.4 495.7c-83 0-142.9-60-142.9-133.9v-133.9c0-17.8 2.9-35.4 8.9-52.2 33.2-93.1 96.7-30.1 134-30.1 36.2 0 94.1-59.3 130 22.3 8.6 19.7 12.8 41 12.8 62.5v131.4c0 73.9-59.9 133.9-142.8 133.9z"/>
                    <path class="s1" d="m497.2 361.8v-131.4c0-21.5-4.2-42.8-12.8-62.5-35.9-81.6-93.8-22.3-130-22.3v350.1c82.9 0 142.8-60 142.8-133.9z"/>
                    <path class="s3" d="m402.8 426.3h-29.3c-10.6 0-19.1-8.4-19.1-18.7 0-10.4 8.5-18.8 19.1-18.8h29.3q5.2 0 10.3-0.7 5.1-0.8 10.1-2.2 4.9-1.5 9.6-3.7 4.6-2.1 8.9-4.9l65.3-42.7c8.8-5.8 20.6-3.5 26.5 5.2 5.8 8.6 3.5 20.2-5.3 26l-65.2 42.7q-6.7 4.3-13.9 7.7-7.2 3.3-14.9 5.6-7.6 2.3-15.5 3.4-7.9 1.1-15.9 1.1z"/>
                </g>
            </svg>
        </button>
    </div>
    <?php
}
add_action( 'wp_footer', 'vican_floating_cta_render' );
