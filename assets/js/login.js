// login.js - Sign In and Create Account forms (login.php)
// Flow: check the inputs here first -> send them to the back-end with fetch()
//       -> the PHP file replies with JSON -> show an error or the success screen.

document.addEventListener('DOMContentLoaded', function () {

    // ========== ELEMENTS ==========
    const loginTab = document.getElementById('tabLogin');
    const registerTab = document.getElementById('tabRegister');
    const loginForm = document.getElementById('panelLogin');
    const registerForm = document.getElementById('panelRegister');
    const forgotLink = document.getElementById('forgotLink');

    const alertBanner = document.getElementById('alertBanner');
    const alertMessage = document.getElementById('alertMsg');
    const greetingTitle = document.querySelector('.login-greeting h1');
    const greetingText = document.querySelector('.login-greeting p');

    const successScreen = document.getElementById('loginSuccess');
    const successHeading = document.getElementById('successHeading');
    const successMessage = document.getElementById('successMsg');
    const successButton = document.querySelector('#loginSuccess .btn-go');

    const strengthFill = document.getElementById('strengthFill');
    const strengthLabel = document.getElementById('strengthLabel');

    // Patterns used to check the inputs
    const EMAIL_PATTERN = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/;
    // Letters (including ñ, é ...), with single spaces, dots, dashes or apostrophes between words
    const NAME_PATTERN = /^[\p{L}\p{M}]+(?:(?:\. ?|[ '-])[\p{L}\p{M}]+)*\.?$/u; // allows "Juan P. Dela Cruz"

    // ========== SMALL HELPERS ==========

    function showAlert(message) {
        alertMessage.textContent = message;
        alertBanner.classList.add('show');
    }

    function hideAlert() {
        alertBanner.classList.remove('show');
    }

    // Removes spaces, dashes and the country code, so "0917 123 4567" and "+63 917..." both become "9171234567"
    function cleanPhoneNumber(phone) {
        let digits = phone.replace(/[\s\-()+]/g, '');

        if (digits.startsWith('63') && digits.length === 12) {
            digits = digits.slice(2);
        } else if (digits.startsWith('0')) {
            digits = digits.slice(1);
        }

        return digits;
    }

    // ========== VALIDATION ==========
    // Each check returns an error message, or '' (empty) when the value is OK.

    function checkEmail(value) {
        value = value.trim();
        if (value === '') return 'Email address is required.';
        if (value.includes(' ')) return 'Email cannot contain spaces.';
        if (!EMAIL_PATTERN.test(value)) return 'Enter a valid email (e.g. juan@email.com).';
        return '';
    }

    function checkLoginPassword(value) {
        if (value === '') return 'Password is required.';
        return '';
    }

    function checkName(value, label) {
        value = value.trim();
        if (value === '') return label + ' is required.';
        if (value.length < 2) return 'At least 2 characters.';
        if (!NAME_PATTERN.test(value)) return 'Letters, spaces, - . \' only.';
        return '';
    }

    function checkPhone(value) {
        if (value.trim() === '') return 'Phone number is required.';
        if (/[^\d\s\-()+]/.test(value)) return 'Digits only, please.';
        // A PH mobile number is 9 followed by 9 more digits
        if (!/^9\d{9}$/.test(cleanPhoneNumber(value))) return 'Enter a valid PH mobile (9XX XXX XXXX).';
        return '';
    }

    function checkNewPassword(value) {
        if (value === '') return 'Password is required.';
        if (value.length < 8) return 'At least 8 characters.';
        if (value.includes(' ')) return 'No spaces allowed.';

        const missing = [];
        if (!/[a-z]/.test(value)) missing.push('lowercase');
        if (!/[A-Z]/.test(value)) missing.push('uppercase');
        if (!/\d/.test(value)) missing.push('number');

        if (missing.length > 0) {
            return 'Add: ' + missing.join(', ') + '.';
        }
        return '';
    }

    function checkConfirmPassword(value) {
        if (value === '') return 'Please confirm your password.';
        if (value !== document.getElementById('regPw').value) return 'Passwords do not match.';
        return '';
    }

    // Runs the right check for one input box, then shows or clears its red message.
    // Returns true when the input is valid.
    function validateField(inputId) {
        const input = document.getElementById(inputId);
        const errorBox = document.getElementById(inputId + 'Err');
        const value = input.value;
        let error = '';

        if (inputId === 'loginEmail' || inputId === 'regEmail') {
            error = checkEmail(value);
        } else if (inputId === 'loginPw') {
            error = checkLoginPassword(value);
        } else if (inputId === 'regFirst') {
            error = checkName(value, 'First name');
        } else if (inputId === 'regLast') {
            error = checkName(value, 'Last name');
        } else if (inputId === 'regPhone') {
            error = checkPhone(value);
        } else if (inputId === 'regPw') {
            error = checkNewPassword(value);
        } else if (inputId === 'regPwConf') {
            error = checkConfirmPassword(value);
        }

        errorBox.textContent = error;

        if (error !== '') {
            errorBox.classList.add('show');
            input.classList.add('err');
            input.classList.remove('ok');
            return false;
        }

        errorBox.classList.remove('show');
        input.classList.remove('err');
        if (value !== '') {
            input.classList.add('ok'); // green border
        } else {
            input.classList.remove('ok');
        }
        return true;
    }

    // Validates a list of inputs. Puts the cursor on the first wrong one.
    function validateFields(inputIds) {
        let firstWrongInput = null;

        for (let i = 0; i < inputIds.length; i++) {
            const input = document.getElementById(inputIds[i]);
            input.dataset.submitted = '1';

            const isValid = validateField(inputIds[i]);
            if (!isValid && firstWrongInput === null) {
                firstWrongInput = input;
            }
        }

        if (firstWrongInput !== null) {
            firstWrongInput.focus();
            return false;
        }
        return true;
    }

    // ========== PASSWORD STRENGTH BAR ==========

    function showPasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++; // symbol

        let width = '0%';
        let color = 'transparent';
        let label = '';

        if (password.length > 0) {
            if (score <= 1) {
                width = '25%';  color = '#e05a4f'; label = 'Weak';
            } else if (score === 2) {
                width = '55%';  color = '#F0B13D'; label = 'Fair';
            } else if (score === 3) {
                width = '78%';  color = '#4fb8e0'; label = 'Good';
            } else {
                width = '100%'; color = '#3aaa6e'; label = 'Strong';
            }
        }

        strengthFill.style.width = width;
        strengthFill.style.background = color;
        strengthLabel.textContent = label;
        strengthLabel.style.color = color;
    }

    // ========== TABS AND BUTTONS ==========

    // Switches between the "Sign In" and "Create Account" forms
    function switchTab(tabName) {
        const showLogin = (tabName === 'login');

        loginTab.classList.toggle('active', showLogin);
        registerTab.classList.toggle('active', !showLogin);
        loginForm.classList.toggle('active', showLogin);
        registerForm.classList.toggle('active', !showLogin);
        successScreen.classList.remove('show');

        if (showLogin) {
            greetingTitle.textContent = 'Welcome Back';
            greetingText.textContent = 'Sign in to continue your journey';
        } else {
            greetingTitle.textContent = 'Join Bryvelrisse';
            greetingText.textContent = 'Create an account to start planning';
        }
        hideAlert();
    }

    // Shows or hides the password text when the eye icon is clicked
    function togglePasswordVisibility(button) {
        const input = document.getElementById(button.dataset.target);

        if (input.type === 'password') {
            input.type = 'text';
            button.innerHTML = '<i class="fa-regular fa-eye"></i>';
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            button.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
            button.setAttribute('aria-label', 'Show password');
        }
    }

    // Disables a button and shows a spinner while we wait for the server
    function setButtonLoading(button, isLoading, normalText) {
        button.disabled = isLoading;

        if (isLoading) {
            button.style.opacity = '.7';
            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Please wait…';
        } else {
            button.style.opacity = '';
            button.innerHTML = normalText;
        }
    }

    // Shows the green check screen, then goes to the next page after 1.5 seconds
    function showSuccess(name, isNewAccount, redirectPage) {
        loginForm.classList.remove('active');
        registerForm.classList.remove('active');
        hideAlert();

        if (isNewAccount) {
            successHeading.textContent = 'Account Created! 🎉';
            successMessage.textContent = 'Your account is ready. Start planning your dream trip!';
        } else {
            const firstName = name.charAt(0).toUpperCase() + name.slice(1);
            successHeading.textContent = 'Welcome back, ' + firstName + '!';
            successMessage.textContent = "You're signed in. Redirecting you now…";
        }

        const nextPage = redirectPage || '../index.php';
        successButton.href = nextPage;
        successScreen.classList.add('show');

        setTimeout(function () {
            window.location.href = nextPage;
        }, 1500);
    }

    // ========== SENDING TO THE SERVER ==========

    // Sends form data to a PHP file and returns its JSON reply
    async function sendToServer(url, formData) {
        const response = await fetch(url, { method: 'POST', body: formData });

        try {
            return await response.json();
        } catch (error) {
            throw new Error('Server error. Please check that XAMPP (Apache + MySQL) is running.');
        }
    }

    async function handleLogin(event) {
        event.preventDefault(); // we send the form with fetch() instead
        hideAlert();

        if (!validateFields(['loginEmail', 'loginPw'])) {
            return;
        }

        const button = loginForm.querySelector('.btn-primary');
        if (button.disabled) {
            return; // already sending
        }
        const buttonText = button.innerHTML;

        const formData = new FormData();
        formData.append('email', document.getElementById('loginEmail').value.trim());
        formData.append('password', document.getElementById('loginPw').value);

        setButtonLoading(button, true);
        try {
            const result = await sendToServer('../back-end/login_back-end.php', formData);

            if (result.success) {
                showSuccess(result.name, false, result.redirect);
            } else {
                showAlert(result.message || 'Login failed.');
                setButtonLoading(button, false, buttonText);
            }
        } catch (error) {
            showAlert(error.message);
            setButtonLoading(button, false, buttonText);
        }
    }

    async function handleRegister(event) {
        event.preventDefault();
        hideAlert();

        const inputIds = ['regFirst', 'regLast', 'regEmail', 'regPhone', 'regPw', 'regPwConf'];
        if (!validateFields(inputIds)) {
            return;
        }

        const button = registerForm.querySelector('.btn-primary');
        if (button.disabled) {
            return;
        }
        const buttonText = button.innerHTML;

        const formData = new FormData();
        formData.append('first_name', document.getElementById('regFirst').value.trim());
        formData.append('last_name', document.getElementById('regLast').value.trim());
        formData.append('email', document.getElementById('regEmail').value.trim());
        formData.append('phone', '+63' + cleanPhoneNumber(document.getElementById('regPhone').value));
        formData.append('password', document.getElementById('regPw').value);
        formData.append('confirm_password', document.getElementById('regPwConf').value);

        setButtonLoading(button, true);
        try {
            const result = await sendToServer('../back-end/signup_back-end.php', formData);

            if (result.success) {
                showSuccess(result.name, true, result.redirect);
            } else {
                showAlert(result.message || 'Sign up failed.');
                setButtonLoading(button, false, buttonText);
            }
        } catch (error) {
            showAlert(error.message);
            setButtonLoading(button, false, buttonText);
        }
    }

    // ========== BACKGROUND ANIMATION (stars and sparkles on the water) ==========

    function addStars() {
        const sky = document.getElementById('stars');

        for (let i = 0; i < 26; i++) {
            const star = document.createElement('div');
            star.className = 'star';

            let size = 2;
            if (Math.random() > 0.8) {
                size = 3; // a few bigger stars
            }

            star.style.left = (Math.random() * 100) + '%';
            star.style.top = (2 + Math.random() * 30) + '%'; // upper sky only
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            star.style.animationDuration = (3 + Math.random() * 4) + 's';
            star.style.animationDelay = (Math.random() * 4) + 's';
            sky.appendChild(star);
        }
    }

    function addWaterSparkles() {
        const sea = document.getElementById('particles');

        for (let i = 0; i < 12; i++) {
            const sparkle = document.createElement('div');
            sparkle.className = 'particle';

            sparkle.style.left = (46 + Math.random() * 44) + '%'; // under the sun, on the right
            sparkle.style.top = (41 + Math.random() * 3.4) + '%';
            sparkle.style.width = (12 + Math.random() * 26) + 'px';
            sparkle.style.animationDuration = (3 + Math.random() * 4) + 's';
            sparkle.style.animationDelay = (Math.random() * 5) + 's';
            sea.appendChild(sparkle);
        }
    }

    // ========== EVENT LISTENERS ==========

    loginTab.addEventListener('click', function () {
        switchTab('login');
    });

    registerTab.addEventListener('click', function () {
        switchTab('register');
    });

    loginForm.addEventListener('submit', handleLogin);
    registerForm.addEventListener('submit', handleRegister);

    // Eye icons inside the password boxes
    const eyeButtons = document.querySelectorAll('.toggle-pw');
    for (let i = 0; i < eyeButtons.length; i++) {
        eyeButtons[i].addEventListener('click', function () {
            togglePasswordVisibility(this);
        });
    }

    // "Forgot password?" carries the typed email over to the next page
    forgotLink.addEventListener('click', function (event) {
        event.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();

        let url = 'forgot-password.php';
        if (email !== '') {
            url = url + '?email=' + encodeURIComponent(email);
        }
        window.location.href = url;
    });

    // Live checking: check a box when the user leaves it, then again on every key press
    const allInputIds = ['loginEmail', 'loginPw', 'regFirst', 'regLast', 'regEmail', 'regPhone', 'regPw', 'regPwConf'];
    for (let i = 0; i < allInputIds.length; i++) {
        const input = document.getElementById(allInputIds[i]);

        input.addEventListener('blur', function () {
            input.dataset.touched = '1';
            if (input.value !== '' || input.dataset.submitted) {
                validateField(input.id);
            }
        });

        input.addEventListener('input', function () {
            hideAlert();
            if (input.dataset.touched || input.dataset.submitted) {
                validateField(input.id);
            }
        });
    }

    // Name boxes: remove numbers and symbols as they are typed
    const nameInputs = [document.getElementById('regFirst'), document.getElementById('regLast')];
    for (let i = 0; i < nameInputs.length; i++) {
        nameInputs[i].addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\p{M}\s.'-]/gu, '');
        });
    }

    // Phone box: only digits, spaces, dashes, brackets and +
    document.getElementById('regPhone').addEventListener('input', function () {
        this.value = this.value.replace(/[^\d\s\-()+]/g, '');
    });

    // New password box: update the strength bar and re-check the confirm box
    document.getElementById('regPw').addEventListener('input', function () {
        showPasswordStrength(this.value);
        if (document.getElementById('regPwConf').value !== '') {
            validateField('regPwConf');
        }
    });

    addStars();
    addWaterSparkles();
});
