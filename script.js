$(document).ready(function () {
    const $form = $('#registrationForm');
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const phonePattern = /^\d{10}$/;

    function showError($input, errorSelector, message) {
        if ($input && $input.length) {
            $input.addClass('is-invalid');
        }
        $(errorSelector).text(message).stop(true, true).slideDown(200);
    }

    function clearError($input, errorSelector) {
        if ($input && $input.length) {
            $input.removeClass('is-invalid');
        }
        $(errorSelector).stop(true, true).slideUp(180, function () {
            $(this).text('');
        });
    }

    function validateFullName() {
        const $el = $('#fullName');
        if ($.trim($el.val()) === '') {
            showError($el, '#err-fullName', 'Please enter your full name.');
            return false;
        }
        clearError($el, '#err-fullName');
        return true;
    }

    function validateUsn() {
        const $el = $('#usn');
        if ($.trim($el.val()) === '') {
            showError($el, '#err-usn', 'Please enter your USN or Student ID.');
            return false;
        }
        clearError($el, '#err-usn');
        return true;
    }

    function validateEmail() {
        const $el = $('#email');
        const val = $.trim($el.val());
        if (val === '') {
            showError($el, '#err-email', 'Please enter your email address.');
            return false;
        }
        if (!emailPattern.test(val)) {
            showError($el, '#err-email', 'Please enter a valid email address (e.g., name@domain.com).');
            return false;
        }
        clearError($el, '#err-email');
        return true;
    }

    function validatePhone() {
        const $el = $('#phone');
        const val = $.trim($el.val());
        if (val === '') {
            showError($el, '#err-phone', 'Please enter your 10-digit phone number.');
            return false;
        }
        if (!phonePattern.test(val)) {
            showError($el, '#err-phone', 'Phone number must be exactly 10 numeric digits.');
            return false;
        }
        clearError($el, '#err-phone');
        return true;
    }

    function validateDob() {
        const $el = $('#dob');
        if ($.trim($el.val()) === '') {
            showError($el, '#err-dob', 'Please select your date of birth.');
            return false;
        }
        clearError($el, '#err-dob');
        return true;
    }

    function validateDepartment() {
        const $el = $('#department');
        if ($el.val() === '') {
            showError($el, '#err-department', 'Please select your department or track.');
            return false;
        }
        clearError($el, '#err-department');
        return true;
    }

    function validateGender() {
        if ($('input[name="gender"]:checked').length === 0) {
            showError(null, '#err-gender', 'Please select a gender option.');
            return false;
        }
        clearError(null, '#err-gender');
        return true;
    }

    function validateInterests() {
        if ($('input[name="interests[]"]:checked').length === 0) {
            showError(null, '#err-interests', 'Please select at least one event interest.');
            return false;
        }
        clearError(null, '#err-interests');
        return true;
    }

    function validateAddress() {
        const $el = $('#address');
        if ($.trim($el.val()) === '') {
            showError($el, '#err-address', 'Please enter your address and city.');
            return false;
        }
        clearError($el, '#err-address');
        return true;
    }

    function validateTerms() {
        const $el = $('#terms');
        if (!$el.is(':checked')) {
            showError(null, '#err-terms', 'You must accept the Terms & Conditions to register.');
            return false;
        }
        clearError(null, '#err-terms');
        return true;
    }

    // Live error clearing / re-validation on input/change
    $('#fullName').on('input blur', validateFullName);
    $('#usn').on('input blur', validateUsn);
    $('#email').on('input blur', validateEmail);
    $('#phone').on('input blur', validatePhone);
    $('#dob').on('change blur', validateDob);
    $('#department').on('change blur', validateDepartment);
    $('input[name="gender"]').on('change', validateGender);
    $('input[name="interests[]"]').on('change', validateInterests);
    $('#address').on('input blur', validateAddress);
    $('#terms').on('change', validateTerms);

    // Form submit validation
    $form.on('submit', function (e) {
        const checks = [
            validateFullName(),
            validateUsn(),
            validateEmail(),
            validatePhone(),
            validateDob(),
            validateDepartment(),
            validateGender(),
            validateInterests(),
            validateAddress(),
            validateTerms()
        ];

        const isValid = checks.every(Boolean);

        if (!isValid) {
            e.preventDefault();
            const $firstVisibleError = $('.error-msg').filter(function () {
                return $(this).text().trim() !== '';
            }).first();

            if ($firstVisibleError.length) {
                $('html, body').animate(
                    { scrollTop: $firstVisibleError.closest('.form-group').offset().top - 24 },
                    250
                );
            }
        }
    });

    // Reset button clears both inputs and inline errors
    $form.on('reset', function () {
        $('.is-invalid').removeClass('is-invalid');
        $('.error-msg').stop(true, true).slideUp(180, function () {
            $(this).text('');
        });
    });
});
