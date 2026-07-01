/**
 * AppToast
 *
 * Small wrapper around Toastify.js.
 * Requires toastify.js to be loaded before this file.
 */
(function (window) {
    'use strict';

    window.AppToast = {
        defaults: {
            duration: 3500,
            gravity: 'top',
            position: 'right',
            close: true,
            stopOnFocus: true,
            escapeMarkup: true,
            offset: {
                x: 20,
                y: 20
            }
        },

        show(message, type = 'info', options = {}) {
            if (typeof window.Toastify !== 'function') {
                console.error('Toastify is not loaded.');
                return null;
            }

            const extraClassName = options.className ? ' ' + options.className : '';

            const config = Object.assign({}, this.defaults, options, {
                text: message,
                className: 'app-toast app-toast--' + type + extraClassName
            });

            return window.Toastify(config).showToast();
        },

        success(message, options = {}) {
            return this.show(message, 'success', options);
        },

        warning(message, options = {}) {
            return this.show(message, 'warning', options);
        },

        error(message, options = {}) {
            return this.show(message, 'error', options);
        },

        info(message, options = {}) {
            return this.show(message, 'info', options);
        }
    };

})(window);