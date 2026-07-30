document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await fetch('api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Connexion reussie',
                text: `Bienvenue : ${data.organisme || 'Administration'}`,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                if (data.role === 'admin') {
                    window.location.href = 'admin/dashboard.php';
                } else {
                    window.location.href = 'user/dashboard.php';
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Echec',
                text: data.message || 'Identifiants incorrects'
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Erreur systeme',
            text: 'Impossible de contacter le serveur.'
        });
    }
});