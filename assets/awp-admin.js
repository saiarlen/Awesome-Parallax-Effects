(function () {
    'use strict';

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.awp-copy-btn');
        if (!btn) {
            return;
        }

        var text = btn.getAttribute('data-copy') || '';
        if (!text) {
            return;
        }

        var original = btn.textContent;
        function showCopied() {
            btn.textContent = 'Copied!';
            setTimeout(function () {
                btn.textContent = original;
            }, 1500);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(showCopied);
        } else {
            var temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            showCopied();
        }
    });
})();
