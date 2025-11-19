document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('[data-auth-root]');
    if (!root) return;

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    var tabsContainer = root.querySelector('.auth-tabs');
    var tabButtons = {
        login: root.querySelector('[data-auth-tab="login"]'),
        register: root.querySelector('[data-auth-tab="register"]')
    };

    var panels = {
        login: root.querySelector('[data-auth-panel="login"]'),
        register: root.querySelector('[data-auth-panel="register"]'),
        otp: root.querySelector('[data-auth-panel="otp"]')
    };

    var state = {
        mode: 'login',
        otpEmail: null
    };

    function setActivePanel(name) {
        Object.keys(panels).forEach(function (key) {
            var panel = panels[key];
            if (!panel) return;
            if (key === name) {
                panel.classList.add('active');
            } else {
                panel.classList.remove('active');
            }
        });
    }

    function showTabs() {
        if (tabsContainer) {
            tabsContainer.style.display = 'flex';
        }
    }

    function hideTabs() {
        if (tabsContainer) {
            tabsContainer.style.display = 'none';
        }
    }

    function updateTabActive(name) {
        Object.keys(tabButtons).forEach(function (key) {
            var btn = tabButtons[key];
            if (!btn) return;
            btn.classList.toggle('active', key === name);
        });
    }

    function switchToMode(name) {
        state.mode = name;
        showTabs();
        updateTabActive(name);
        setActivePanel(name);
    }

    function updateOtpEmailDisplay() {
        var otpEmailInput = document.getElementById('otp-email-input');
        var otpEmailText = document.getElementById('otp-email-text');
        if (state.otpEmail) {
            if (otpEmailInput) otpEmailInput.value = state.otpEmail;
            if (otpEmailText) otpEmailText.textContent = state.otpEmail;
        }
    }

    function enterOtpMode(email) {
        if (email) {
            state.otpEmail = email;
        }
        updateOtpEmailDisplay();
        hideTabs();
        updateTabActive(null);
        setActivePanel('otp');
        var firstOtpBox = document.querySelector('[data-otp-input]');
        if (firstOtpBox) {
            firstOtpBox.focus();
        }
    }

    if (tabButtons.login) {
        tabButtons.login.addEventListener('click', function (e) {
            e.preventDefault();
            switchToMode('login');
        });
    }

    if (tabButtons.register) {
        tabButtons.register.addEventListener('click', function (e) {
            e.preventDefault();
            switchToMode('register');
        });
    }

    var passwordInputs = root.querySelectorAll('[data-password-helper-id]');
    passwordInputs.forEach(function (input) {
        var helperId = input.getAttribute('data-password-helper-id');
        var helper = helperId ? document.getElementById(helperId) : null;
        if (!helper) return;
        input.addEventListener('focus', function () {
            helper.classList.add('visible');
        });
        input.addEventListener('blur', function () {
            helper.classList.remove('visible');
        });
    });

    var passwordToggles = root.querySelectorAll('[data-password-toggle]');
    passwordToggles.forEach(function (btn) {
        var targetId = btn.getAttribute('data-password-toggle');
        var target = targetId ? document.getElementById(targetId) : null;
        if (!target) return;

        btn.addEventListener('click', function () {
            var currentlyHidden = target.getAttribute('type') === 'password';
            target.setAttribute('type', currentlyHidden ? 'text' : 'password');

            if (currentlyHidden) {
                btn.classList.add('is-visible');
                btn.setAttribute('aria-label', 'Hide password');
            } else {
                btn.classList.remove('is-visible');
                btn.setAttribute('aria-label', 'Show password');
            }
        });
    });

    var loginForm = document.getElementById('login-form');
    var loginError = document.getElementById('login-error');

    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (loginError) loginError.textContent = '';
            var submitBtn = loginForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            var formData = new FormData(loginForm);

            fetch(loginForm.getAttribute('action'), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function (result) {
                    var data = result.data || {};

                    if (result.ok) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.reload();
                        }
                        return;
                    }

                    if (result.status === 403 && data.redirect && data.redirect.indexOf('/verify-otp') !== -1) {
                        var emailMatch = data.redirect.match(/email=([^&]+)/);
                        var email = emailMatch ? decodeURIComponent(emailMatch[1]) : null;
                        if (email) {
                            enterOtpMode(email);
                            if (loginError) loginError.textContent = 'Please verify your email with the OTP code.';
                            return;
                        }
                    }

                    if (loginError) {
                        loginError.textContent = data.message || 'Login failed. Please check your email/username and password.';
                    }
                })
                .catch(function () {
                    if (loginError) loginError.textContent = 'An error occurred. Please try again.';
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                });
        });
    }

    var registerForm = document.getElementById('register-form');
    var registerError = document.getElementById('register-error');
    var registerSuccess = document.getElementById('register-success');

    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (registerError) registerError.textContent = '';
            if (registerSuccess) registerSuccess.textContent = '';
            var submitBtn = registerForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            var formData = new FormData(registerForm);

            fetch(registerForm.getAttribute('action'), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    var data = result.data || {};

                    if (result.ok) {
                        if (registerSuccess) {
                            registerSuccess.textContent = data.message || 'Registration successful. Please check your OTP.';
                        }

                        var email = data.email || registerForm.querySelector('input[name="email"]').value;

                        if (data.redirect_to_otp) {
                            enterOtpMode(email);
                        } else {
                            switchToMode('login');
                        }

                        registerForm.reset();
                        return;
                    }

                    if (registerError) {
                        registerError.textContent = data.message || 'Registration failed. Please review your details.';
                    }
                })
                .catch(function () {
                    if (registerError) registerError.textContent = 'An error occurred. Please try again.';
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                });
        });
    }

    var otpForm = document.getElementById('otp-form');
    var otpError = document.getElementById('otp-error');
    var otpSuccess = document.getElementById('otp-success');
    var otpInputs = otpForm ? otpForm.querySelectorAll('[data-otp-input]') : [];

    if (otpInputs && otpInputs.length) {
        otpInputs.forEach(function (input, index) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 1);
                if (this.value && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });
    }

    if (otpForm) {
        otpForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (otpError) otpError.textContent = '';
            if (otpSuccess) otpSuccess.textContent = '';
            var submitBtn = otpForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            var otpEmailInput = document.getElementById('otp-email-input');
            var combinedOtp = '';
            if (otpInputs && otpInputs.length) {
                otpInputs.forEach(function (box) {
                    combinedOtp += (box.value || '');
                });
            }

            var payload = {
                email: otpEmailInput ? otpEmailInput.value : '',
                otp: combinedOtp
            };

            fetch(otpForm.getAttribute('data-action'), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    var data = result.data || {};

                    if (result.ok) {
                        if (otpSuccess) {
                            otpSuccess.textContent = data.message || 'OTP verification successful. You can now sign in.';
                        }
                        switchToMode('login');
                        return;
                    }

                    if (otpError) {
                        otpError.textContent = data.message || 'Invalid or expired OTP code.';
                    }
                })
                .catch(function () {
                    if (otpError) otpError.textContent = 'An error occurred. Please try again.';
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                });
        });
    }

    switchToMode('login');
});
