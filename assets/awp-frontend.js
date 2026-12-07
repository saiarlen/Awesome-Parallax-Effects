(function () {
    'use strict';

    if (typeof window.simpleParallax !== 'function') {
        return;
    }

    var cfg = window.awpSettings || {};

    if (cfg.respectReducedMotion && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    if (cfg.disableOnMobile && window.matchMedia && window.matchMedia('(max-width: 767px)').matches) {
        return;
    }

    var effects = [
        { selector: '.awp_effect1_up', options: { orientation: 'up' } },
        { selector: '.awp_effect1_right', options: { orientation: 'right' } },
        { selector: '.awp_effect1_down', options: { orientation: 'down' } },
        { selector: '.awp_effect1_left', options: { orientation: 'left' } },
        { selector: '.awp_effect1_up_left', options: { orientation: 'up left' } },
        { selector: '.awp_effect1_up_right', options: { orientation: 'up right' } },
        { selector: '.awp_effect1_down_left', options: { orientation: 'down left' } },
        { selector: '.awp_effect1_left_right', options: { orientation: 'left right' } },
        { selector: '.awp_effect2_up', options: { orientation: 'up', scale: 1.6 } },
        { selector: '.awp_effect2_right', options: { orientation: 'right', scale: 1.6 } },
        { selector: '.awp_effect2_left', options: { orientation: 'left', scale: 1.6 } },
        { selector: '.awp_effect2_down', options: { orientation: 'down', scale: 1.6 } },
        { selector: '.awp_effect3', options: { orientation: 'right', overflow: true } },
        { selector: '.awp_exp_1', options: { orientation: 'right', overflow: true } },
        { selector: '.awp_exp_2', options: { scale: 1.6 } },
        { selector: '.awp_exp_3', options: { orientation: 'right', overflow: false } }
    ];

    function initParallax() {
        for (var i = 0; i < effects.length; i++) {
            var nodes = document.querySelectorAll(effects[i].selector);
            if (nodes.length === 0) {
                continue;
            }
            for (var j = 0; j < nodes.length; j++) {
                var node = nodes[j];
                var opts = Object.assign({}, effects[i].options);
                var customScale = parseFloat(node.getAttribute('data-awp-scale'));
                var customDelay = parseFloat(node.getAttribute('data-awp-delay'));
                if (!isNaN(customScale) && customScale >= 1 && customScale <= 3) {
                    opts.scale = customScale;
                }
                if (!isNaN(customDelay) && customDelay >= 0 && customDelay <= 5) {
                    opts.delay = customDelay;
                }
                new window.simpleParallax(node, opts);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initParallax);
    } else {
        initParallax();
    }
})();
