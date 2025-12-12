<?php
if (!defined('ABSPATH')) {
    exit;
}

class OneNotaryAdmin {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_admin_menu() {
        add_options_page(
            'OneNotary Integration',
            'OneNotary',
            'manage_options',
            'onenotary-integration',
            array($this, 'admin_page')
        );
    }

    public function register_settings() {
        register_setting('onenotary_settings', 'onenotary_api_key');
        register_setting('onenotary_settings', 'onenotary_webhook_secret');
        register_setting('onenotary_settings', 'onenotary_webhook_url');
    }

    public function admin_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('OneNotary Integration Settings', 'onenotary-integration'); ?></h1>

            <form method="post" action="options.php">
                <?php settings_fields('onenotary_settings'); ?>
                <?php do_settings_sections('onenotary_settings'); ?>

                <table class="form-table">
                    <tr valign="top">
                        <th scope="row"><?php _e('API Key', 'onenotary-integration'); ?></th>
                        <td>
                            <input type="text" name="onenotary_api_key" value="<?php echo esc_attr(get_option('onenotary_api_key')); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter your OneNotary API key', 'onenotary-integration'); ?></p>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row"><?php _e('Webhook Secret', 'onenotary-integration'); ?></th>
                        <td>
                            <input type="text" name="onenotary_webhook_secret" value="<?php echo esc_attr(get_option('onenotary_webhook_secret')); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter your OneNotary webhook secret', 'onenotary-integration'); ?></p>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row"><?php _e('Webhook URL', 'onenotary-integration'); ?></th>
                        <td>
                            <input type="text" name="onenotary_webhook_url" value="<?php echo esc_attr(get_option('onenotary_webhook_url')); ?>" class="regular-text" readonly />
                            <p class="description"><?php _e('This URL will receive webhook notifications from OneNotary', 'onenotary-integration'); ?></p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>

            <h2><?php _e('Usage', 'onenotary-integration'); ?></h2>
            <p><?php _e('Use the following shortcode to display the notary session form:', 'onenotary-integration'); ?></p>
            <code>[onenotary_session]</code>
        </div>
        <?php
    }
}