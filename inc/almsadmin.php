<?php
defined('ABSPATH') || exit;

$awp_settings = AlmsAwpBootup::getSettings();
?>
<div class="wrap awp-admin-wrap">
    <div class="awp-header">
        <h1><?php esc_html_e('Awesome Parallax Effects', 'arlen-awesome-parallax'); ?></h1>
        <p><?php esc_html_e('Add smooth, lightweight parallax animations to images, videos, and containers using Gutenberg, page builders, or shortcodes.', 'arlen-awesome-parallax'); ?></p>
    </div>

    <?php settings_errors('awp_settings'); ?>

    <div class="awp-grid">
        <div>
            <div class="awp-card">
                <h2><?php esc_html_e('How to Use', 'arlen-awesome-parallax'); ?></h2>
                <div class="awp-guide-grid">
                    <div class="awp-guide-box">
                        <h3><?php esc_html_e('Gutenberg Block Editor', 'arlen-awesome-parallax'); ?></h3>
                        <p><?php esc_html_e('Select any Image, Cover, Video, Media & Text, or Group block and choose an effect in the Awesome Parallax Effect sidebar panel.', 'arlen-awesome-parallax'); ?></p>
                    </div>
                    <div class="awp-guide-box">
                        <h3><?php esc_html_e('Elementor & WPBakery', 'arlen-awesome-parallax'); ?></h3>
                        <p><?php esc_html_e('Copy any class from the table on the right and paste it into the widget\'s CSS Classes field.', 'arlen-awesome-parallax'); ?></p>
                    </div>
                    <div class="awp-guide-box">
                        <h3><?php esc_html_e('Shortcode', 'arlen-awesome-parallax'); ?></h3>
                        <p><code>[awp_parallax effect="awp_effect1_up" scale="1.4" delay="0.2"]...[/awp_parallax]</code></p>
                    </div>
                </div>
            </div>

            <div class="awp-card">
                <h2><?php esc_html_e('Live Demo Effects', 'arlen-awesome-parallax'); ?></h2>
                <p><?php esc_html_e('Scroll this page to preview the parallax animations below.', 'arlen-awesome-parallax'); ?></p>
                <div class="awp-demo-grid">
                    <div class="awp-demo-item">
                        <h3><?php esc_html_e('Effect 1 — Up', 'arlen-awesome-parallax'); ?></h3>
                        <div class="awp_exp_2">
                            <img src="<?php echo esc_url(plugins_url(AWPIMG_PATH . '/expb.jpg', __FILE__)); ?>" alt="<?php esc_attr_e('Effect 1 Up Demo', 'arlen-awesome-parallax'); ?>">
                        </div>
                    </div>
                    <div class="awp-demo-item">
                        <h3><?php esc_html_e('Effect 1 — Right', 'arlen-awesome-parallax'); ?></h3>
                        <div class="awp_exp_3">
                            <img src="<?php echo esc_url(plugins_url(AWPIMG_PATH . '/expc.jpg', __FILE__)); ?>" alt="<?php esc_attr_e('Effect 1 Right Demo', 'arlen-awesome-parallax'); ?>">
                        </div>
                    </div>
                    <div class="awp-demo-item">
                        <h3><?php esc_html_e('Effect 3 — Overflow', 'arlen-awesome-parallax'); ?></h3>
                        <div>
                            <img class="awp_exp_1" src="<?php echo esc_url(plugins_url(AWPIMG_PATH . '/expa.jpg', __FILE__)); ?>" alt="<?php esc_attr_e('Effect 3 Overflow Demo', 'arlen-awesome-parallax'); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="awp-card">
                <h2><?php esc_html_e('Performance & Accessibility Settings', 'arlen-awesome-parallax'); ?></h2>
                <form method="post" action="options.php">
                    <?php settings_fields('awp_settings_group'); ?>

                    <label class="awp-setting-row">
                        <input type="checkbox" name="awp_settings[respect_reduced_motion]" value="1" <?php checked(1, !empty($awp_settings['respect_reduced_motion']) ? 1 : 0); ?>>
                        <span>
                            <strong><?php esc_html_e('Respect "Reduce Motion" preference', 'arlen-awesome-parallax'); ?></strong>
                            <span class="awp-setting-desc"><?php esc_html_e('Automatically disables parallax animations for visitors with prefers-reduced-motion enabled.', 'arlen-awesome-parallax'); ?></span>
                        </span>
                    </label>

                    <label class="awp-setting-row">
                        <input type="checkbox" name="awp_settings[disable_on_mobile]" value="1" <?php checked(1, !empty($awp_settings['disable_on_mobile']) ? 1 : 0); ?>>
                        <span>
                            <strong><?php esc_html_e('Disable parallax on mobile screens (< 768px)', 'arlen-awesome-parallax'); ?></strong>
                            <span class="awp-setting-desc"><?php esc_html_e('Improves mobile scroll performance on smaller devices.', 'arlen-awesome-parallax'); ?></span>
                        </span>
                    </label>

                    <?php submit_button(__('Save Settings', 'arlen-awesome-parallax')); ?>
                </form>
            </div>
        </div>

        <div class="awp-card">
            <h2><?php esc_html_e('Effect Classes', 'arlen-awesome-parallax'); ?></h2>
            <p><?php esc_html_e('Click Copy to grab any class name for your blocks or page builder.', 'arlen-awesome-parallax'); ?></p>

            <?php
            $effect_groups = array(
                __('Effect 1 (Subtle 1.3x)', 'arlen-awesome-parallax') => array(
                    'awp_effect1_up',
                    'awp_effect1_right',
                    'awp_effect1_down',
                    'awp_effect1_left',
                    'awp_effect1_up_left',
                    'awp_effect1_up_right',
                    'awp_effect1_down_left',
                    'awp_effect1_left_right',
                ),
                __('Effect 2 (Strong 1.6x)', 'arlen-awesome-parallax') => array(
                    'awp_effect2_up',
                    'awp_effect2_right',
                    'awp_effect2_down',
                    'awp_effect2_left',
                ),
                __('Effect 3 (Overflow)', 'arlen-awesome-parallax') => array(
                    'awp_effect3',
                ),
            );
            ?>

            <?php foreach ($effect_groups as $group_label => $classes) : ?>
                <table class="widefat striped awp-class-table">
                    <thead>
                        <tr>
                            <th><?php echo esc_html($group_label); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $cls) : ?>
                            <tr>
                                <td>
                                    <div class="awp-copy-row">
                                        <code><?php echo esc_html($cls); ?></code>
                                        <button type="button" class="button button-small awp-copy-btn" data-copy="<?php echo esc_attr($cls); ?>"><?php esc_html_e('Copy', 'arlen-awesome-parallax'); ?></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
        </div>
    </div>
</div>
