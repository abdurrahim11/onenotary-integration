<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="onenotary-container">
    <h2><?php echo esc_html($atts['title']); ?></h2>
    <p><?php echo esc_html($atts['description']); ?></p>

    <div class="onenotary-form">
        <form id="onenotary-form">
            <div class="form-group">
                <label for="onenotary-name"><?php _e('Name', 'onenotary-integration'); ?></label>
                <input type="text" id="onenotary-name" name="name" required>
            </div>

            <div class="form-group">
                <label for="onenotary-email"><?php _e('Email', 'onenotary-integration'); ?></label>
                <input type="email" id="onenotary-email" name="email" required>
            </div>

            <input type="hidden" name="title" value="<?php echo esc_attr($atts['title']); ?>">
            <input type="hidden" name="description" value="<?php echo esc_attr($atts['description']); ?>">
            <input type="hidden" name="redirect_url" value="<?php echo esc_attr($atts['redirect_url']); ?>">

            <button type="submit" class="onenotary-btn"><?php _e('Start Notary Session', 'onenotary-integration'); ?></button>
        </form>
    </div>

    <div class="onenotary-loading" style="display: none;">
        <p><?php _e('Creating your notary session...', 'onenotary-integration'); ?></p>
    </div>

    <div class="onenotary-session" style="display: none;">
        <iframe id="onenotary-frame" width="100%" height="600" frameborder="0"></iframe>
    </div>
</div>