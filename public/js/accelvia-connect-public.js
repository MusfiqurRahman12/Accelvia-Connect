document.addEventListener('DOMContentLoaded', function () {
    if (typeof accelviaConnectData === 'undefined') {
        return;
    }

    var container = document.querySelector('.ac-buttons-container');
    if (!container) return;

    var trigger = accelviaConnectData.trigger;
    var triggerValue = parseInt(accelviaConnectData.triggerValue) || 0;
    
    // Display Triggers Logic
    if (trigger === 'immediate') {
        container.classList.add('ac-visible');
    } else if (trigger === 'delay') {
        setTimeout(function() {
            container.classList.add('ac-visible');
        }, triggerValue * 1000);
    } else if (trigger === 'scroll') {
        var scrollHandler = function() {
            var scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            if (scrollPercent >= triggerValue) {
                container.classList.add('ac-visible');
                window.removeEventListener('scroll', scrollHandler);
            }
        };
        window.addEventListener('scroll', scrollHandler);
        scrollHandler(); // check immediately
    } else {
        container.classList.add('ac-visible');
    }

    // Analytics Tracking Logic
    var ga4Enabled = accelviaConnectData.ga4 === '1' || accelviaConnectData.ga4 === true || accelviaConnectData.ga4 === 'true';
    var metaEnabled = accelviaConnectData.meta === '1' || accelviaConnectData.meta === true || accelviaConnectData.meta === 'true';

    if (ga4Enabled || metaEnabled) {
        var buttons = document.querySelectorAll('.ac-button');
        buttons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var type = this.getAttribute('data-type') || 'link';
                var label = this.getAttribute('aria-label') || 'CTA Button Click';

                // GA4
                if (ga4Enabled && typeof gtag === 'function') {
                    gtag('event', 'click', {
                        'event_category': 'Accelvia Connect',
                        'event_label': label,
                        'button_type': type
                    });
                } else if (ga4Enabled && typeof ga === 'function') {
                    // Legacy GA
                    ga('send', 'event', 'Accelvia Connect', 'click', label);
                }

                // Meta Pixel
                if (metaEnabled && typeof fbq === 'function') {
                    fbq('trackCustom', 'AccelviaConnectClick', {
                        content_name: label,
                        content_type: type
                    });
                }
            });
        });
    }
});
