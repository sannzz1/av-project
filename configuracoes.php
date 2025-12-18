<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações | Apple Style</title>
    
    <script>
        if (sessionStorage.getItem('admin_token') !== 'autorizado_2025') {
            window.location.href = 'admin_login.php';
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f5f5f7; font-family: 'Inter', sans-serif; color: #1d1d1f; }
        .apple-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); border: none; margin-bottom: 20px; }
        .btn-apple { background-color: #0071e3; color: white; border-radius: 10px; padding: 10px 20px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-apple:hover { background-color: #0077ed; }
        .btn-nav { background-color: white; color: #1d1d1f; border-radius: 10px; padding: 8px 16px; font-weight: 600; border: 1px solid #d2d2d7; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 5px; }
        .form-control { border-radius: 10px; border: 1px solid #d2d2d7; padding: 10px; background-color: #fbfbfd; }
        .nav-pills .nav-link { color: #86868b; border-radius: 10px; font-weight: 600; }
        .nav-pills .nav-link.active { background-color: #0071e3; }
        .list-group-item { border: none; border-bottom: 1px solid #f2f2f2; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .btn-action { padding: 5px 10px; font-size: 0.8rem; border-radius: 8px; border: 1px solid #d2d2d7; background: white; transition: 0.2s; }
        .btn-delete:hover { background: #ff3b30; color: white; border-color: #ff3b30; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0">⚙️ Configurações</h2>
                <div class="d-flex gap-2">
                    <a href="admin_painel.php" class="btn-nav">🏠 Painel</a>
                    <a href="index.php" class="btn-nav">👤 Novo Cadastro</a>
                </div>
            </div>

            <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-setores">Setores</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-funcoes">Funções</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-clinicas">Clínicas</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-setores">
                    <div class="apple-card">
                        <label class="fw-bold mb-2">Novo Setor</label>
                        <div class="d-flex gap-2 mb-4">
                            <input type="text" id="inputSetor" class="form-control" placeholder="Ex: Logística">
                            <button onclick="salvar('setores', 'inputSetor')" class="btn-apple">Adicionar</button>
                        </div>
                        <div id="listaSetores" class="list-group"></div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-funcoes">
                    <div class="apple-card">
                        <label class="fw-bold mb-2">Nova Função</label>
                        <div class="d-flex gap-2 mb-4">
                            <input type="text" id="inputFuncao" class="form-control" placeholder="Ex: Gerente">
                            <button onclick="salvar('funcoes', 'inputFuncao')" class="btn-apple">Adicionar</button>
                        </div>
                        <div id="listaFuncoes" class="list-group"></div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-clinicas">
                    <div class="apple-card">
                        <label class="fw-bold mb-2">Nova Clínica</label>
                        <div class="d-flex gap-2 mb-4">
                            <input type="text" id="inputClinica" class="form-control" placeholder="Ex: Unidade Matriz">
                            <button onclick="salvar('clinicas', 'inputClinica')" class="btn-apple">Adicionar</button>
                        </div>
                        <div id="listaClinicas" class="list-group"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    async function carregar(tabela, elementoId) {
        const res = await fetch(`${SUPABASE_URL}/rest/v1/${tabela}?select=*&order=nome.asc`, {
            headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
        });
        const dados = await res.json();
        const lista = document.getElementById(elementoId);
        lista.innerHTML = "";

        dados.forEach(item => {
            lista.innerHTML += `
                <div class="list-group-item">
                    <span>${item.nome}</span>
                    <div class="d-flex gap-2">
                        <button onclick="editar('${tabela}', '${item.id}', '${item.nome}')" class="btn-action">✏️</button>
                        <button onclick="excluir('${tabela}', '${item.id}')" class="btn-action btn-delete">🗑️</button>
                    </div>
                </div>
            `;
        });
    }

    async function salvar(tabela, inputId) {
        const nome = document.getElementById(inputId).value;
        if (!nome) return alert("Digite um nome!");

        const res = await fetch(`${SUPABASE_URL}/rest/v1/${tabela}`, {
            method: 'POST',
            headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}`, 'Content-Type': 'application/json' },
            body: JSON.stringify({ nome: nome })
        });

        if (res.ok) {
            document.getElementById(inputId).value = "";
            atualizarListas();
        }
    }

    async function editar(tabela, id, nomeAtual) {
        const novoNome = prompt("Editar nome:", nomeAtual);
        if (novoNome && novoNome !== nomeAtual) {
            const res = await fetch(`${SUPABASE_URL}/rest/v1/${tabela}?id=eq.${id}`, {
                method: 'PATCH',
                headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}`, 'Content-Type': 'application/json' },
                body: JSON.stringify({ nome: novoNome })
            });
            if (res.ok) atualizarListas();
        }
    }

    async function excluir(tabela, id) {
        if (confirm("Tem certeza que deseja excluir?")) {
            const res = await fetch(`${SUPABASE_URL}/rest/v1/${tabela}?id=eq.${id}`, {
                method: 'DELETE',
                headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
            });
            if (res.ok) atualizarListas();
        }
    }

    function atualizarListas() {
        carregar('setores', 'listaSetores');
        carregar('funcoes', 'listaFuncoes');
        carregar('clinicas', 'listaClinicas'); // Agora ele carrega a lista de clínicas também!
    }

    atualizarListas();
</script>
</body>
</html>