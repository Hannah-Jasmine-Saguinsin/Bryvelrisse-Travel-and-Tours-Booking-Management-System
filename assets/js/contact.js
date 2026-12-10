// contact.js - Contact page (contact.php)
//
//   1. Contact form: checks the inputs, then sends them to back-end/contact_submit.php
//   2. Message hint that changes with the chosen subject
//   3. FAQ: click a question to open its answer (one at a time)
//   4. Fade-in animation and smooth scrolling for links on this page

document.addEventListener('DOMContentLoaded', function () {

    // ========== ELEMENTS ==========
    const contactForm = document.getElementById('mainForm');
    const fullNameInput = document.getElementById('fullName');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const subjectSelect = document.getElementById('subject');
    const messageInput = document.getElementById('message');
    const submitButton = document.getElementById('mainSubmit');
    const successBox = document.getElementById('mainSuccess');
    const errorBox = document.getElementById('mainError');
    const errorText = document.getElementById('mainErrorMsg');

    // Example messages shown inside the message box for each subject
    const MESSAGE_HINTS = {
        'Tour Inquiry': 'E.g. Can you suggest itineraries for Japan or Batanes? When is the best time to visit?',
        'Booking': 'E.g. I would like to book a tour to Taiwan for 4 people in January. What packages are available?',
        'Package Pricing': 'E.g. How much is the Bali package for 2 adults and 1 child in March?',
        'Payments': 'E.g. Do you accept GCash or bank transfer? Is a downpayment required to confirm my booking?',
        'Refunds': 'E.g. I need to cancel my booking because of an emergency. What is the refund process?',
        'Travel Insurance': 'E.g. What does your travel insurance cover, and how much is it per person?',
        'Visa Assistance': 'E.g. Can you help with a Japan tourist visa? What documents do I need?',
        'Custom Itinerary': 'E.g. 2 adults, 6 days in Palawan in May, beaches and island hopping, mid-range budget.',
        'Other': 'Please describe your concern in as much detail as you can so we can help you quickly.'
    };
    const defaultHint = messageInput.getAttribute('placeholder');

    // ========== HELPER FUNCTIONS ==========

    // Shows a red message under one input
    function showFieldError(input, message) {
        const group = input.closest('[data-field]');
        group.classList.add('is-invalid');
        group.querySelector('.err-msg').textContent = message;
    }

    function clearFieldError(input) {
        const group = input.closest('[data-field]');
        group.classList.remove('is-invalid');
        group.querySelector('.err-msg').textContent = '';
    }

    // Shows the green or red box above the Send button
    function showMessageBox(box) {
        box.style.display = '';
        box.classList.remove('show');
        void box.offsetWidth; // restart the CSS animation
        box.classList.add('show');
    }

    function hideMessageBoxes() {
        successBox.classList.remove('show');
        errorBox.classList.remove('show');
        successBox.style.display = 'none';
        errorBox.style.display = 'none';
    }

    function showFormError(message) {
        errorText.textContent = message;
        showMessageBox(errorBox);
    }

    function updateMessageHint() {
        const hint = MESSAGE_HINTS[subjectSelect.value];
        messageInput.setAttribute('placeholder', hint || defaultHint);
    }

    // Checks every input. Returns true when the form can be sent.
    function validateForm() {
        let isValid = true;

        if (fullNameInput.value.trim() === '') {
            showFieldError(fullNameInput, 'Please enter your full name.');
            isValid = false;
        }

        const email = emailInput.value.trim();
        if (email === '') {
            showFieldError(emailInput, 'Please enter your email address.');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFieldError(emailInput, 'Please enter a valid email address.');
            isValid = false;
        }

        // Philippine mobile number, written as "+63 9171234567"
        const phone = phoneInput.value.trim();
        if (phone === '') {
            showFieldError(phoneInput, 'Please enter your phone number.');
            isValid = false;
        } else if (!/^\+63 \d{10}$/.test(phone)) {
            showFieldError(phoneInput, 'Please enter a valid PH number.');
            isValid = false;
        }

        if (subjectSelect.value === '') {
            showFieldError(subjectSelect, 'Please select a subject.');
            isValid = false;
        }

        if (messageInput.value.trim() === '') {
            showFieldError(messageInput, 'Please enter a message.');
            isValid = false;
        }

        return isValid;
    }

    // Sends the form to the server and returns its JSON reply
    async function sendMessage() {
        const formData = new URLSearchParams();
        formData.append('source', 'contact');
        // The security token is printed by contact.php in a <meta> tag
        formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('full_name', fullNameInput.value.trim());
        formData.append('email', emailInput.value.trim());
        formData.append('phone', phoneInput.value.trim());
        formData.append('subject', subjectSelect.value);
        formData.append('message', messageInput.value.trim());

        const response = await fetch('../back-end/contact_submit.php', { method: 'POST', body: formData });

        let result;
        try {
            result = await response.json();
        } catch (error) {
            throw new Error('The server returned an unreadable response. Please refresh and try again.');
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'We could not send your message. Please try again.');
        }
        return result;
    }

    async function handleSubmit(event) {
        event.preventDefault(); // we send the form with fetch() instead
        hideMessageBoxes();

        if (!validateForm()) {
            showFormError('Please fix the highlighted fields.');
            return;
        }

        submitButton.disabled = true;
        submitButton.classList.add('sending');

        try {
            await sendMessage();
            showMessageBox(successBox);
            contactForm.reset();
            updateMessageHint();

            // Hide the "message sent" box after 6 seconds
            setTimeout(function () {
                successBox.classList.remove('show');
            }, 6000);
        } catch (error) {
            // A TypeError means fetch() could not reach the server at all
            if (error instanceof TypeError) {
                showFormError('We could not send your message. Check your internet connection and try again, or call us on +63 942 269 9852.');
            } else {
                showFormError(error.message);
            }
        }

        submitButton.disabled = false;
        submitButton.classList.remove('sending');
    }

    // ========== EVENT LISTENERS ==========

    contactForm.addEventListener('submit', handleSubmit);

    // Remove the red message as soon as the visitor fixes an input
    const inputs = contactForm.querySelectorAll('input, select, textarea');
    for (let i = 0; i < inputs.length; i++) {
        inputs[i].addEventListener('input', function () {
            clearFieldError(this);
        });
        inputs[i].addEventListener('change', function () {
            clearFieldError(this);
        });
    }

    // Name: only letters (including ñ, é ...), spaces, dots, dashes and apostrophes
    fullNameInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^\p{L}\p{M}\s.'-]/gu, '');
    });

    // Phone: always written as "+63 " followed by up to 10 digits
    phoneInput.addEventListener('input', function () {
        let digits = this.value.replace(/\D/g, '');
        if (digits.startsWith('63')) {
            digits = digits.slice(2);
        }
        if (digits.startsWith('0')) {
            digits = digits.slice(1);
        }
        digits = digits.slice(0, 10);

        if (digits.length > 0) {
            this.value = '+63 ' + digits;
        } else {
            this.value = '';
        }
    });

    subjectSelect.addEventListener('change', updateMessageHint);

    // The "Book Now" button at the bottom scrolls up to the form and picks "Booking"
    document.getElementById('bookNowBtn').addEventListener('click', function () {
        subjectSelect.value = 'Booking';
        clearFieldError(subjectSelect);
        updateMessageHint();
    });

    // FAQ: open the clicked answer and close the others
    const faqItems = document.querySelectorAll('.faq-item');
    for (let i = 0; i < faqItems.length; i++) {
        const question = faqItems[i].querySelector('.faq-question');
        const answer = faqItems[i].querySelector('.faq-answer');

        question.addEventListener('click', function () {
            const wasOpen = question.getAttribute('aria-expanded') === 'true';

            for (let j = 0; j < faqItems.length; j++) {
                faqItems[j].querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                faqItems[j].querySelector('.faq-answer').style.maxHeight = null;
            }

            if (!wasOpen) {
                question.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px'; // grow to the answer's height
            }
        });
    }

    // Fade-in when a section scrolls into view
    const revealObserver = new IntersectionObserver(function (entries) {
        for (let i = 0; i < entries.length; i++) {
            if (entries[i].isIntersecting) {
                entries[i].target.classList.add('visible');
                revealObserver.unobserve(entries[i].target);
            }
        }
    }, { threshold: 0.12 });

    const revealItems = document.querySelectorAll('.reveal');
    for (let i = 0; i < revealItems.length; i++) {
        revealObserver.observe(revealItems[i]);
    }

    // Links to a section on this page (#faq, #hero) scroll smoothly,
    // stopping 80px early so the sticky menu does not cover the heading
    const pageLinks = document.querySelectorAll('a[href^="#"]');
    for (let i = 0; i < pageLinks.length; i++) {
        pageLinks[i].addEventListener('click', function (event) {
            const targetId = this.getAttribute('href');
            if (targetId.length < 2) {
                return;
            }

            const target = document.querySelector(targetId);
            if (target) {
                event.preventDefault();
                const top = target.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    }

    // ========== START ==========
    hideMessageBoxes();

    // Links like contact.php?concern=booking pick the subject for the visitor
    const urlParams = new URLSearchParams(window.location.search);
    const concern = urlParams.get('concern');
    if (concern === 'booking' || (urlParams.get('subject') === 'Booking' && urlParams.get('destination'))) {
        subjectSelect.value = 'Booking';
    } else if (concern === 'custom') {
        subjectSelect.value = 'Custom Itinerary';
    }
    updateMessageHint();
});
