window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        var passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.value = '';
        }
    }
});