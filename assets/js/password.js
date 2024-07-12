document.getElementById('toggleChangePassword').addEventListener('click', function() {
    var form = document.getElementById('changePasswordForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
});