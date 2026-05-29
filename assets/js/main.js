(function () {
    'use strict';

    var body = document.body;
    var menuToggle = document.querySelector('[data-menu-toggle]');
    var nav = document.querySelector('[data-nav]');
    var navLinks = Array.prototype.slice.call(document.querySelectorAll('.main-nav a'));
    var forms = Array.prototype.slice.call(document.querySelectorAll('.js-lead-form'));
    var revealItems = Array.prototype.slice.call(document.querySelectorAll('.reveal'));

    function closeMenu() {
        body.classList.remove('menu-open');
        if (menuToggle) {
            menuToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = body.classList.toggle('menu-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navLinks.forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });
    }

    function setTrackingFields(form) {
        var params = new URLSearchParams(window.location.search);
        var pageUrl = form.querySelector('[name="page_url"]');
        var source = form.querySelector('[name="utm_source"]');
        var medium = form.querySelector('[name="utm_medium"]');
        var campaign = form.querySelector('[name="utm_campaign"]');

        if (pageUrl) {
            pageUrl.value = window.location.href;
        }
        if (source && params.has('utm_source')) {
            source.value = params.get('utm_source') || '';
        }
        if (medium && params.has('utm_medium')) {
            medium.value = params.get('utm_medium') || '';
        }
        if (campaign && params.has('utm_campaign')) {
            campaign.value = params.get('utm_campaign') || '';
        }
    }

    function formatPhone(value) {
        var digits = value.replace(/\D/g, '');

        if (digits.charAt(0) === '8') {
            digits = '7' + digits.slice(1);
        }
        if (digits.charAt(0) !== '7' && digits.length > 0) {
            digits = '7' + digits;
        }
        digits = digits.slice(0, 11);

        var result = '+7';
        if (digits.length > 1) {
            result += ' (' + digits.slice(1, 4);
        }
        if (digits.length >= 4) {
            result += ') ' + digits.slice(4, 7);
        }
        if (digits.length >= 7) {
            result += '-' + digits.slice(7, 9);
        }
        if (digits.length >= 9) {
            result += '-' + digits.slice(9, 11);
        }

        return result;
    }

    function isPhoneValid(value) {
        var digits = value.replace(/\D/g, '');
        return digits.length >= 10 && digits.length <= 15;
    }

    function setMessage(form, text, type) {
        var message = form.querySelector('.form-message');
        if (!message) {
            return;
        }
        message.textContent = text;
        message.classList.remove('is-success', 'is-error');
        if (type) {
            message.classList.add(type === 'success' ? 'is-success' : 'is-error');
        }
    }

    forms.forEach(function (form) {
        setTrackingFields(form);

        var phone = form.querySelector('[name="phone"]');
        if (phone) {
            phone.addEventListener('input', function () {
                var startLength = phone.value.length;
                phone.value = formatPhone(phone.value);
                if (document.activeElement === phone && phone.setSelectionRange) {
                    var end = phone.value.length;
                    phone.setSelectionRange(end, end);
                }
                if (startLength === 0 && phone.value === '+7') {
                    phone.value = '+7 ';
                }
                phone.classList.remove('is-invalid');
            });
        }

        form.addEventListener('submit', function (event) {
            setMessage(form, '', null);

            if (!phone || !isPhoneValid(phone.value)) {
                event.preventDefault();
                if (phone) {
                    phone.classList.add('is-invalid');
                    phone.focus();
                }
                setMessage(form, 'Укажите корректный телефон для обратной связи.', 'error');
                return;
            }

            if (!window.fetch) {
                return;
            }

            event.preventDefault();

            var submit = form.querySelector('[type="submit"]');
            var originalText = submit ? submit.textContent : '';
            var data = new FormData(form);

            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Отправляем...';
            }

            fetch(form.action, {
                method: 'POST',
                body: data,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) {
                    return response.json().then(function (payload) {
                        return {
                            ok: response.ok,
                            payload: payload
                        };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.payload.success) {
                        form.reset();
                        setTrackingFields(form);
                        setMessage(form, result.payload.message || 'Заявка отправлена.', 'success');
                        return;
                    }

                    var message = result.payload.message || 'Не удалось отправить заявку. Попробуйте позже.';
                    if (result.payload.errors && result.payload.errors.phone && phone) {
                        phone.classList.add('is-invalid');
                    }
                    setMessage(form, message, 'error');
                })
                .catch(function () {
                    setMessage(form, 'Не удалось отправить заявку. Позвоните по телефону +7 (980) 000-66-62.', 'error');
                })
                .finally(function () {
                    if (submit) {
                        submit.disabled = false;
                        submit.textContent = originalText;
                    }
                });
        });
    });

    if ('IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });

        var sectionObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                var id = entry.target.getAttribute('id');
                navLinks.forEach(function (link) {
                    link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
                });
            });
        }, {
            rootMargin: '-35% 0px -55% 0px',
            threshold: 0
        });

        navLinks.forEach(function (link) {
            var id = link.getAttribute('href');
            var section = id ? document.querySelector(id) : null;
            if (section) {
                sectionObserver.observe(section);
            }
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    Array.prototype.slice.call(document.querySelectorAll('.faq-item')).forEach(function (item) {
        item.addEventListener('toggle', function () {
            if (!item.open) {
                return;
            }
            Array.prototype.slice.call(document.querySelectorAll('.faq-item')).forEach(function (other) {
                if (other !== item) {
                    other.removeAttribute('open');
                }
            });
        });
    });
})();
