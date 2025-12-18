<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Restrito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f7; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Inter', sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 380px; }
        .btn-apple { background-color: #0071e3; color: white; border-radius: 12px; padding: 12px; border: none; width: 100%; font-weight: 600; margin-top: 15px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #d2d2d7; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="fw-bold mb-4 text-center">Administração</h3>
    <div id="alerta" class="alert alert-danger d-none small"></div>
    <input type="text" id="userAdmin" class="form-control" placeholder="Usuário">
    <input type="password" id="senhaAdmin" class="form-control" placeholder="Senha">
    <button onclick="tentarLogar()" class="btn-apple">Entrar</button>
</div>

<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    async function tentarLogar() {
        const user = document.getElementById('userAdmin').value;
        const pass = document.getElementById('senhaAdmin').value;
        const hash = btoa(pass); // Esconde a senha

        const url = `${SUPABASE_URL}/rest/v1/usuarios_admin?usuario=eq.${user}&senha=eq.${hash}&select=*`;
        const res = await fetch(url, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } });
        const data = await res.json();

        if (data.length > 0) {
            sessionStorage.setItem('admin_token', 'autorizado_2025');
            location.href = 'admin_painel.php';
        } else {
            const a = document.getElementById('alerta');
            a.innerText = "Acesso Negado!";
            a.classList.remove('d-none');
        }
    }
</script>
</body>
</html>