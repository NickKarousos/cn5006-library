/**
 * Client-side έλεγχος φορμών Εγγραφής και Σύνδεσης στον browser.
 * Λειτουργεί συμπληρωματικά με τον server-side έλεγχο της κλάσης Validator.
 */
document.addEventListener('DOMContentLoaded', function () {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /**
     * Εμφανίζει/καθαρίζει μηνύματα σφάλματος μέσα σε ένα Bootstrap alert box.
     *
     * @param {HTMLElement|null} box    Το div εμφάνισης σφαλμάτων.
     * @param {string[]}         errors Πίνακας με τα μηνύματα σφάλματος.
     */
    function showErrors(box, errors) {
        if (!box) {
            return;
        }
        box.innerHTML = '';

        if (errors.length === 0) {
            box.classList.add('d-none');
            return;
        }

        const list = document.createElement('ul');
        list.className = 'mb-0 ps-3';

        errors.forEach(function (msg) {
            const li = document.createElement('li');
            li.textContent = msg; // Αποφεύγουμε HTML injection
            list.appendChild(li);
        });

        box.appendChild(list);
        box.classList.remove('d-none');
    }

    // Έλεγχος φόρμας Εγγραφής
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            const errors   = [];
            const username = registerForm.username.value.trim();
            const email    = registerForm.email.value.trim();
            const password = registerForm.password.value;
            const roleId   = registerForm.role_id.value;
            const regCode  = registerForm.reg_code.value.trim();

            if (username.length < 3 || username.length > 50) {
                errors.push('Το username πρέπει να έχει από 3 έως 50 χαρακτήρες.');
            }
            if (!emailPattern.test(email)) {
                errors.push('Παρακαλώ εισάγετε ένα έγκυρο email.');
            }
            if (password.length < 6) {
                errors.push('Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.');
            }
            if (roleId !== '1' && roleId !== '2') {
                errors.push('Επιλέξτε έγκυρο ρόλο χρήστη.');
            }
            if (regCode === '') {
                errors.push('Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.');
            }

            if (errors.length > 0) {
                event.preventDefault(); // Σταματά την υποβολή αν υπάρχουν λάθη
                showErrors(document.getElementById('js-register-errors'), errors);
            }
        });
    }

    // Έλεγχος φόρμας Σύνδεσης
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            const errors   = [];
            const email    = loginForm.email.value.trim();
            const password = loginForm.password.value;

            if (!emailPattern.test(email)) {
                errors.push('Παρακαλώ εισάγετε ένα έγκυρο email.');
            }
            if (password === '') {
                errors.push('Ο κωδικός πρόσβασης είναι υποχρεωτικός.');
            }

            if (errors.length > 0) {
                event.preventDefault();
                showErrors(document.getElementById('js-login-errors'), errors);
            }
        });
    }
});