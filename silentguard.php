<?php
/**
 * Plugin Name: SilentGuard — Bot Protection Without CAPTCHA
 * Plugin URI:  https://silent-shield-saa-s.replit.app
 * Description: Protect every form on your WordPress site from bots — no CAPTCHA, invisible to real users. One site key, instant protection.
 * Version:     1.0.2
 * Author:      SilentShield
 * License:     GPL v2 or later
 * Text Domain: silentguard-bot-protection
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SILENTGUARD_CDN', 'https://silent-shield-saa-s.replit.app' );

add_action( 'admin_menu',  'silentguard_admin_menu' );
add_action( 'admin_init',  'silentguard_register_settings' );
add_action( 'wp_head',     'silentguard_inject_script' );

/* ── Admin menu ── */
function silentguard_admin_menu() {
    add_options_page(
        'SilentGuard Settings',
        'SilentGuard',
        'manage_options',
        'silentguard',
        'silentguard_settings_page'
    );
}

/* ── Register setting ── */
function silentguard_register_settings() {
    register_setting( 'silentguard_settings', 'silentguard_site_key', [
        'sanitize_callback' => 'sanitize_text_field',
    ] );
}

/* ── Settings page ── */
function silentguard_settings_page() {
    $site_key = get_option( 'silentguard_site_key', '' );
    ?>
    <div class="wrap">
        <h1>🛡 SilentGuard</h1>
        <p style="font-size:15px; color:#555;">
            Stop bots from submitting your forms — completely invisible to real visitors. No CAPTCHA, no puzzles.
        </p>

        <?php if ( empty( $site_key ) ) : ?>
        <div class="notice notice-warning inline">
            <p>
                You need a free site key to activate.
                <a href="<?php echo esc_url( SILENTGUARD_CDN . '/signup' ); ?>" target="_blank">
                    Create a free account at SilentShield →
                </a>
            </p>
        </div>
        <?php else : ?>
        <div class="notice notice-success inline" style="border-left-color:#34d399;">
            <p>✓ <strong>SilentGuard is active.</strong> All forms on this site are now protected.</p>
        </div>
        <?php endif; ?>

        <form method="post" action="options.php" style="max-width:520px; margin-top:1.5rem;">
            <?php settings_fields( 'silentguard_settings' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">
                        <label for="silentguard_site_key">Site Key</label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="silentguard_site_key"
                            name="silentguard_site_key"
                            value="<?php echo esc_attr( $site_key ); ?>"
                            class="regular-text"
                            placeholder="sk_..."
                            autocomplete="off"
                        />
                        <p class="description">
                            Found in your
                            <a href="<?php echo esc_url( SILENTGUARD_CDN . '/sites' ); ?>" target="_blank">SilentShield dashboard</a>
                            under your site.
                        </p>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Save & Activate' ); ?>
        </form>

        <?php if ( ! empty( $site_key ) ) : ?>
        <hr style="margin: 2rem 0;" />
        <h2>How it works</h2>
        <ol style="font-size:14px; line-height:2; max-width:520px;">
            <li>SilentGuard watches how each visitor fills in your forms (timing, behaviour)</li>
            <li>Real humans are let through instantly — no interruption</li>
            <li>Bots are blocked silently before the form ever submits</li>
            <li>See every decision in your <a href="<?php echo esc_url( SILENTGUARD_CDN . '/dashboard' ); ?>" target="_blank">dashboard</a></li>
        </ol>
        <?php endif; ?>
    </div>
    <?php
}

/* ── Inject protect.js into <head> ── */
function silentguard_inject_script() {
    $site_key = get_option( 'silentguard_site_key', '' );
    if ( ! empty( $site_key ) ) {
        printf(
            '<script src="%s/protect.js" data-site-key="%s"></script>' . "\n",
            esc_url( SILENTGUARD_CDN ),
            esc_attr( $site_key )
        );
    }
}
