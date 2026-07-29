/* =====================================================
   University Teacher-Student Management System
   Minimal client-side JavaScript
   - Password confirmation check
   - Toggle login fields based on selected role
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // ---- Password / Confirm Password match check (registration forms) ----
    const form = document.querySelector('form[data-password-check="true"]');
    if (form) {
        form.addEventListener('submit', function (e) {
            const pass = form.querySelector('#password');
            const confirm = form.querySelector('#confirm_password');
            if (pass && confirm && pass.value !== confirm.value) {
                e.preventDefault();
                alert('Password and Confirm Password do not match.');
                confirm.focus();
            }
        });
    }

    // ---- Login page: label text changes based on role (Teacher/Student) ----
    const roleRadios = document.querySelectorAll('input[name="role"]');
    const idLabel = document.getElementById('id_label');
    if (roleRadios.length && idLabel) {
        roleRadios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                idLabel.textContent = (this.value === 'teacher') ? 'Teacher ID' : 'Student ID';
            });
        });
    }
});
