<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin | Controle Total</title>
    
    <script>
        if (sessionStorage.getItem('admin_token') !== 'autorizado_2025') { 
            location.href = 'admin_login.php'; 
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f5f5f7; font-family: 'Inter', sans-serif; color: #1d1d1f; }
        
        .admin-card { 
            background: white; border-radius: 24px; padding: 40px 20px; border: none; 
            transition: all 0.3s ease; cursor: pointer; text-align: center; height: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        .admin-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 12px 24px rgba(0,0,0,0.08);
            background-color: #fafafa;
        }
        .icon-box { 
            font-size: 40px; margin-bottom: 15px; display: inline-block;
            background: #f5f5f7; width: 80px; height: 80px; line-height: 80px;
            border-radius: 20px; transition: 0.3s;
        }
        .admin-card:hover .icon-box { background: #fff; transform: scale(1.1); }

        .btn-action { 
            border-radius: 12px; font-weight: 600; padding: 8px 20px; 
            transition: 0.2s; font-size: 0.9rem;
        }
        .btn-logout { background: #fff; border: 1px solid #ff3b30; color: #ff3b30; }
        .btn-logout:hover { background: #ff3b30; color: #fff; }
        .btn-edit-profile { background: #fff; border: 1px solid #0071e3; color: #0071e3; margin-right: 10px; }
        .btn-edit-profile:hover { background: #0071e3; color: #fff; }

        .modal-content { border-radius: 28px; border: none; padding: 15px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #d2d2d7; margin-bottom: 10px; }
        .btn-save-admin { background: #0071e3; color: white; border-radius: 12px; padding: 12px; width: 100%; border: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h2 class="fw-bold m-0">Painel de Controle</h2>
        <div class="d-flex">
            <button class="btn btn-action btn-edit-profile" onclick="abrirModalAdmin()">⚙️ Editar Conta</button>
            <button class="btn btn-action btn-logout" onclick="sair()">Sair</button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3" onclick="location.href='index.php'">
            <div class="admin-card">
                <div class="icon-box text-primary">➕</div>
                <h5 class="fw-bold">Cadastrar</h5>
                <p class="text-muted small">Adicionar novas pessoas ao sistema</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3" onclick="location.href='lista.php'">
            <div class="admin-card">
                <div class="icon-box text-success">📋</div>
                <h5 class="fw-bold">Listar Pessoas</h5>
                <p class="text-muted small">Gerenciar e editar nomes cadastrados</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3" onclick="location.href='configuracoes.php'">
            <div class="admin-card">
                <div class="icon-box" style="color: #8e8e93;">⚙️</div>
                <h5 class="fw-bold">Estrutura</h5>
                <p class="text-muted small">Gerenciar Setores e Funções</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3" onclick="location.href='relatorio.php'">
            <div class="admin-card">
                <div class="icon-box text-info">📊</div>
                <h5 class="fw-bold">Relatórios</h5>
                <p class="text-muted small">Ver notas e médias das avaliações</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-body">
                <h4 class="fw-bold mb-4 text-center">Editar Minha Conta</h4>
                <div class="mb-3">
                    <label class="small fw-bold text-muted">USUÁRIO ADMIN</label>
                    <input type="text" id="adminUser" class="form-control" placeholder="Novo usuário">
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted">NOVA SENHA</label>
                    <input type="password" id="adminPass" class="form-control" placeholder="Digite a nova senha">
                    <p class="text-muted" style="font-size: 0.7rem;">*A senha será protegida automaticamente.</p>
                </div>
                <button class="btn-save-admin mt-2" onclick="salvarNovoAdmin()">Salvar Alterações</button>
                <button class="btn btn-link w-100 mt-2 text-muted text-decoration-none small" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    function sair() {
        sessionStorage.clear();
        location.href = 'admin_login.php';
    }

    async function abrirModalAdmin() {
        const res = await fetch(`${SUPABASE_URL}/rest/v1/usuarios_admin?id=eq.1`, {
            headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
        });
        const data = await res.json();
        if(data.length > 0) {
            document.getElementById('adminUser').value = data[0].usuario;
        }
        new bootstrap.Modal(document.getElementById('modalAdmin')).show();
    }

    async function salvarNovoAdmin() {
        const novoUser = document.getElementById('adminUser').value;
        const novaSenhaRaw = document.getElementById('adminPass').value;

        if(!novoUser || !novaSenhaRaw) {
            alert("Preencha o usuário e a nova senha!");
            return;
        }

        const novaSenhaHash = btoa(novaSenhaRaw);

        const res = await fetch(`${SUPABASE_URL}/rest/v1/usuarios_admin?id=eq.1`, {
            method: 'PATCH',
            headers: { 
                'apikey': SUPABASE_KEY, 
                'Authorization': `Bearer ${SUPABASE_KEY}`,
                'Content-Type': 'application/json' 
            },
            body: JSON.stringify({
                usuario: novoUser,
                senha: novaSenhaHash
            })
        });

        if(res.ok) {
            alert("Dados atualizados! Você precisará logar novamente.");
            sair();
        } else {
            alert("Erro ao salvar.");
        }
    }
</script>
</body>
</html>