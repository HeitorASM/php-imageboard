const registerForm = document.getElementById('register-form') as HTMLFormElement;
if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(registerForm);
        const response = await fetch('api/register.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            window.location.href = 'login.php';
        } else {
            alert('Erro: ' + result.error);
        }
    });
}