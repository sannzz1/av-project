<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Apple Style</title>
    
    <script>
        if (sessionStorage.getItem('admin_token') !== 'autorizado_2025') {
            window.location.href = 'admin_login.php';
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f5f5f7; font-family: 'Inter', sans-serif; color: #1d1d1f; }
        .apple-card { background: white; border-radius: 24px; border: none; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-apple { background-color: #0071e3; color: white; border-radius: 12px; padding: 14px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-apple:hover { background-color: #0077ed; transform: translateY(-2px); }
        .btn-nav { background-color: white; color: #1d1d1f; border-radius: 10px; padding: 8px 16px; font-weight: 600; border: 1px solid #d2d2d7; text-decoration: none; font-size: 0.85rem; transition: 0.2s; display: inline-flex; align-items: center; gap: 5px; }
        .form-control, .form-select { border-radius: 12px; border: 1px solid #d2d2d7; padding: 12px; font-size: 16px; background-color: #fbfbfd; }
        label { font-size: 0.75rem; font-weight: 700; color: #86868b; letter-spacing: 0.5px; margin-bottom: 8px; text-transform: uppercase; }
        .form-check-input:checked { background-color: #0071e3; border-color: #0071e3; }
        .checkbox-group { background: #fbfbfd; border: 1px solid #d2d2d7; border-radius: 12px; padding: 15px; }
    </style>
</head>
<body>

<div class="container mt-4 mt-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 px-1">
                <h2 class="fw-bold m-0">Cadastro</h2>
                <div class="d-flex gap-2">
                    <a href="admin_painel.php" class="btn-nav">🏠 Painel</a>
                    <a href="lista.php" class="btn-nav">📋 Listar</a>
                </div>
            </div>

            <div class="apple-card">
                <p class="text-muted small mb-4">Os dados de Setor e Função agora são carregados automaticamente do banco.</p>
                
                <form id="meuFormulario">
                    <div class="mb-3">
                        <label>Nome Completo</label>
                        <input type="text" id="nome" class="form-control" placeholder="Ex: Maria Souza" required>
                    </div>

                    <div class="mb-4">
                        <label>Papéis no Sistema (Tipo)</label>
                        <div class="checkbox-group">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="Avaliador" id="checkAvaliador">
                                <label class="form-check-label text-dark mt-1" for="checkAvaliador" style="text-transform: none; font-weight: 500;">Pode Avaliar pessoas</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Avaliado" id="checkAvaliado">
                                <label class="form-check-label text-dark mt-1" for="checkAvaliado" style="text-transform: none; font-weight: 500;">Será Avaliado por alguém</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Setor</label>
                        <select id="setor" class="form-select" required>
                            <option value="">Carregando setores...</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Função Principal</label>
                        <select id="funcao" class="form-select" required>
                            <option value="">Carregando funções...</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-apple w-100 mt-3">Finalizar Cadastro</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    // FUNÇÃO QUE BUSCA OS DADOS DAS NOVAS TABELAS
    async function carregarDadosIniciais() {
        try {
            // Buscando Setores e Funções (usando Promise.all para ser mais rápido)
            const [setoresRes, funcoesRes] = await Promise.all([
                fetch(`${SUPABASE_URL}/rest/v1/setores?select=nome&order=nome.asc`, {
                    headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
                }),
                fetch(`${SUPABASE_URL}/rest/v1/funcoes?select=nome&order=nome.asc`, {
                    headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
                })
            ]);

            const setores = await setoresRes.json();
            const funcoes = await funcoesRes.json();

            // Preenchendo o Select de Setores
            const selectSetor = document.getElementById('setor');
            selectSetor.innerHTML = '<option value="">Selecione o Setor</option>';
            setores.forEach(s => {
                selectSetor.innerHTML += `<option value="${s.nome}">${s.nome}</option>`;
            });

            // Preenchendo o Select de Funções
            const selectFuncao = document.getElementById('funcao');
            selectFuncao.innerHTML = '<option value="">Selecione a Função</option>';
            funcoes.forEach(f => {
                selectFuncao.innerHTML += `<option value="${f.nome}">${f.nome}</option>`;
            });

        } catch (error) {
            console.error("Erro ao buscar dados do banco:", error);
            alert("Erro ao carregar listas de setores/funções.");
        }
    }

    // Chama a função assim que a página abre
    carregarDadosIniciais();

    document.getElementById('meuFormulario').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        let tiposSelecionados = [];
        if (document.getElementById('checkAvaliador').checked) tiposSelecionados.push("Avaliador");
        if (document.getElementById('checkAvaliado').checked) tiposSelecionados.push("Avaliado");

        if (tiposSelecionados.length === 0) {
            alert("Por favor, selecione pelo menos um papel.");
            return;
        }

        const btn = e.target.querySelector('button');
        btn.innerText = "Enviando...";
        btn.disabled = true;

        const dados = {
            nome: document.getElementById('nome').value,
            tipo: tiposSelecionados.join(', '),
            setor: document.getElementById('setor').value,
            funcao: document.getElementById('funcao').value
        };

        const response = await fetch(`${SUPABASE_URL}/rest/v1/pessoas`, {
            method: 'POST',
            headers: {
                'apikey': SUPABASE_KEY,
                'Authorization': `Bearer ${SUPABASE_KEY}`,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dados)
        });

        if (response.ok) {
            alert('Colaborador Cadastrado com sucesso!');
            location.reload();
        } else {
            alert('Erro ao cadastrar.');
            btn.innerText = "Finalizar Cadastro";
            btn.disabled = false;
        }
    });
</script>
</body>
</html>