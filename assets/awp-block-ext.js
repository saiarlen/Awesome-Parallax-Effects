(function (hooks, element, blockEditor, components, compose, i18n) {
    'use strict';

    var el = element.createElement;
    var __ = i18n.__;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody = components.PanelBody;
    var SelectControl = components.SelectControl;

    var SUPPORTED_BLOCKS = [
        'core/image',
        'core/cover',
        'core/video',
        'core/media-text',
        'core/group'
    ];

    var EFFECT_CLASSES = [
        'awp_effect1_up',
        'awp_effect1_right',
        'awp_effect1_down',
        'awp_effect1_left',
        'awp_effect1_up_left',
        'awp_effect1_up_right',
        'awp_effect1_down_left',
        'awp_effect1_left_right',
        'awp_effect2_up',
        'awp_effect2_right',
        'awp_effect2_down',
        'awp_effect2_left',
        'awp_effect3'
    ];

    var EFFECT_OPTIONS = [
        { label: __('None', 'arlen-awesome-parallax'), value: '' },
        { label: __('Effect 1 — Up (Subtle)', 'arlen-awesome-parallax'), value: 'awp_effect1_up' },
        { label: __('Effect 1 — Right (Subtle)', 'arlen-awesome-parallax'), value: 'awp_effect1_right' },
        { label: __('Effect 1 — Down (Subtle)', 'arlen-awesome-parallax'), value: 'awp_effect1_down' },
        { label: __('Effect 1 — Left (Subtle)', 'arlen-awesome-parallax'), value: 'awp_effect1_left' },
        { label: __('Effect 1 — Up Left', 'arlen-awesome-parallax'), value: 'awp_effect1_up_left' },
        { label: __('Effect 1 — Up Right', 'arlen-awesome-parallax'), value: 'awp_effect1_up_right' },
        { label: __('Effect 1 — Down Left', 'arlen-awesome-parallax'), value: 'awp_effect1_down_left' },
        { label: __('Effect 1 — Left Right', 'arlen-awesome-parallax'), value: 'awp_effect1_left_right' },
        { label: __('Effect 2 — Up (Strong 1.6x)', 'arlen-awesome-parallax'), value: 'awp_effect2_up' },
        { label: __('Effect 2 — Right (Strong 1.6x)', 'arlen-awesome-parallax'), value: 'awp_effect2_right' },
        { label: __('Effect 2 — Down (Strong 1.6x)', 'arlen-awesome-parallax'), value: 'awp_effect2_down' },
        { label: __('Effect 2 — Left (Strong 1.6x)', 'arlen-awesome-parallax'), value: 'awp_effect2_left' },
        { label: __('Effect 3 — Overflow Right', 'arlen-awesome-parallax'), value: 'awp_effect3' }
    ];

    function getActiveEffect(className) {
        var classes = String(className || '').split(/\s+/);
        for (var i = 0; i < classes.length; i++) {
            if (EFFECT_CLASSES.indexOf(classes[i]) !== -1) {
                return classes[i];
            }
        }
        return '';
    }

    function replaceEffectClass(className, nextEffect) {
        var classes = String(className || '').split(/\s+/).filter(function (c) {
            return c && EFFECT_CLASSES.indexOf(c) === -1;
        });
        if (nextEffect) {
            classes.push(nextEffect);
        }
        return classes.join(' ');
    }

    var withParallaxControl = compose.createHigherOrderComponent(function (BlockEdit) {
        return function (props) {
            if (SUPPORTED_BLOCKS.indexOf(props.name) === -1) {
                return el(BlockEdit, props);
            }

            var currentEffect = getActiveEffect(props.attributes.className);

            return el(
                element.Fragment,
                null,
                el(BlockEdit, props),
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        {
                            title: __('Awesome Parallax Effect', 'arlen-awesome-parallax'),
                            initialOpen: Boolean(currentEffect)
                        },
                        el(SelectControl, {
                            label: __('Parallax Animation', 'arlen-awesome-parallax'),
                            value: currentEffect,
                            options: EFFECT_OPTIONS,
                            help: __('Applies the selected Awesome Parallax class directly to this block.', 'arlen-awesome-parallax'),
                            onChange: function (val) {
                                props.setAttributes({
                                    className: replaceEffectClass(props.attributes.className, val)
                                });
                            }
                        })
                    )
                )
            );
        };
    }, 'withParallaxControl');

    hooks.addFilter(
        'editor.BlockEdit',
        'arlen-awesome-parallax/parallax-control',
        withParallaxControl
    );
})(window.wp.hooks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.compose, window.wp.i18n);
