<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipe | Apple Style</title>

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
        .btn-nav { background-color: white; color: #1d1d1f; border-radius: 10px; padding: 8px 16px; font-weight: 600; border: 1px solid #d2d2d7; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 5px; }
        
        /* Estilo Dropdowns */
        .btn-dropdown-apple { border-radius: 10px; border: 1px solid #d2d2d7; padding: 10px; font-size: 0.85rem; background-color: #fbfbfd; width: 100%; text-align: left; color: #1d1d1f; position: relative; }
        .dropdown-menu-apple { width: 100%; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; max-height: 250px; overflow-y: auto; }
        .form-check-label { font-size: 0.82rem; cursor: pointer; color: #424245; }

        /* Tabela */
        .table { border-collapse: separate; border-spacing: 0 8px; }
        .table thead th { border: none; color: #86868b; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; padding: 10px 15px; }
        .table tbody tr { background: white; transition: 0.2s; }
        .table tbody td { padding: 15px; border: none; vertical-align: middle; font-size: 0.9rem; }
        .table tbody tr td:first-child { border-radius: 12px 0 0 12px; }
        .table tbody tr td:last-child { border-radius: 0 12px 12px 0; }
        
        .badge-setor { background: #f5f5f7; color: #6e6e73; padding: 4px 8px; border-radius: 6px; font-size: 0.7rem; }

        /* Paginação */
        .pagination-container { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-pagination { background: white; border: 1px solid #d2d2d7; border-radius: 8px; padding: 6px 16px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; color: #1d1d1f; }
        .btn-pagination:hover:not(:disabled) { background: #f5f5f7; }
        .btn-pagination:disabled { opacity: 0.4; cursor: not-allowed; }
        
        .select-limit-pag { width: auto; font-size: 0.85rem; border-radius: 8px; border: 1px solid #d2d2d7; padding: 5px 8px; appearance: none; -webkit-appearance: none; text-align: center; cursor: pointer; }

        /* Modal */
        .modal-content { border-radius: 24px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .btn-save { background: #0071e3; color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; width: 100%; transition: 0.2s; }
        .btn-save:hover { background: #0077ed; opacity: 0.9; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">👥 Equipe</h2>
        <div class="d-flex gap-2">
            <a href="admin_painel.php" class="btn-nav">🏠 Painel</a>
            <a href="index.php" class="btn-nav" style="background-color: #0071e3; color: white; border: none;">➕ Novo Cadastro</a>
        </div>
    </div>

    <div class="apple-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="small fw-bold text-muted mb-1">BUSCAR POR NOME</label>
                <input type="text" id="inputPesquisa" class="form-control" style="border-radius: 10px; font-size: 0.85rem; padding: 9px;" placeholder="Digite um nome..." onkeyup="filtrar()">
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-muted mb-1">SETOR</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="containerSetores"></div>
                </div>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-muted mb-1">FUNÇÃO</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="containerFuncoes"></div>
                </div>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold text-muted mb-1">TIPO</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple">
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-tipo" type="checkbox" value="Avaliador" id="tp1" onchange="filtrar()"><label class="form-check-label" for="tp1">Avaliador</label></div>
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-tipo" type="checkbox" value="Avaliado" id="tp2" onchange="filtrar()"><label class="form-check-label" for="tp2">Avaliado</label></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome / Função</th>
                    <th>Tipo</th>
                    <th>Setor</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody id="corpoTabela"></tbody>
        </table>
    </div>

    <div class="pagination-container">
        <div class="page-info" id="infoPagina">Mostrando 0 de 0 registros</div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-bold text-muted">EXIBIR:</span>
                <select id="limiteRegistros" class="form-select-sm select-limit-pag" onchange="mudarLimite()">
                    <option value="10">10</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-pagination" id="btnAnterior" onclick="paginaAnterior()">Anterior</button>
                <button class="btn-pagination" id="btnProximo" onclick="proximaPagina()">Próximo</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4">
                <h4 class="fw-bold mb-4">Editar Cadastro</h4>
                <input type="hidden" id="editId">
                <div class="mb-3"><label class="small fw-bold text-muted">NOME COMPLETO</label><input type="text" id="editNome" class="form-control"></div>
                <div class="mb-3"><label class="small fw-bold text-muted">FUNÇÃO</label><select id="editFuncao" class="form-select"></select></div>
                <div class="mb-3"><label class="small fw-bold text-muted">SETOR</label><select id="editSetor" class="form-select"></select></div>
                
                <div class="mb-4">
                    <label class="small fw-bold text-muted">TIPO DE CADASTRO</label>
                    <div class="dropdown">
                        <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown" id="btnEditTipo">Selecionar...</button>
                        <div class="dropdown-menu dropdown-menu-apple">
                            <div class="form-check" onclick="event.stopPropagation()">
                                <input class="form-check-input edit-check-tipo" type="checkbox" value="Avaliador" id="editTp1">
                                <label class="form-check-label" for="editTp1">Avaliador</label>
                            </div>
                            <div class="form-check" onclick="event.stopPropagation()">
                                <input class="form-check-input edit-check-tipo" type="checkbox" value="Avaliado" id="editTp2">
                                <label class="form-check-label" for="editTp2">Avaliado</label>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn-save" onclick="salvarEdicao()">Salvar Alterações</button>
                <button class="btn btn-link w-100 mt-2 text-muted text-decoration-none small" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    let listaPessoas = [];
    let dadosFiltrados = [];
    let paginaAtual = 1;
    let registrosPorPagina = 10;

    async function carregarDados() {
        try {
            const [resPessoas, resSetores, resFuncoes] = await Promise.all([
                fetch(`${SUPABASE_URL}/rest/v1/pessoas?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/setores?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/funcoes?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } })
            ]);

            listaPessoas = await resPessoas.json();
            dadosFiltrados = [...listaPessoas];
            
            const setores = await resSetores.json();
            const funcoes = await resFuncoes.json();

            preencherDropdown('containerSetores', setores, 'check-setor');
            preencherDropdown('containerFuncoes', funcoes, 'check-func');

            document.getElementById('editSetor').innerHTML = setores.map(s => `<option value="${s.nome}">${s.nome}</option>`).join('');
            document.getElementById('editFuncao').innerHTML = funcoes.map(f => `<option value="${f.nome}">${f.nome}</option>`).join('');

            atualizarExibicao();
        } catch (e) { alert("Erro ao carregar dados."); }
    }

    function preencherDropdown(idContainer, dados, classe) {
        document.getElementById(idContainer).innerHTML = dados.map((item, i) => `
            <div class="form-check" onclick="event.stopPropagation()">
                <input class="form-check-input ${classe}" type="checkbox" value="${item.nome}" id="${classe}_${i}" onchange="filtrar()">
                <label class="form-check-label" for="${classe}_${i}">${item.nome}</label>
            </div>
        `).join('');
    }

    function filtrar() {
        const busca = document.getElementById('inputPesquisa').value.toLowerCase();
        const selSetor = Array.from(document.querySelectorAll('.check-setor:checked')).map(c => c.value);
        const selFunc = Array.from(document.querySelectorAll('.check-func:checked')).map(c => c.value);
        const selTipo = Array.from(document.querySelectorAll('.check-tipo:checked')).map(c => c.value.toLowerCase());

        dadosFiltrados = listaPessoas.filter(p => {
            const tipoPessoa = (p.tipo || "").toLowerCase();
            const atendeTipo = selTipo.length === 0 || selTipo.some(t => tipoPessoa.includes(t));

            return (p.nome.toLowerCase().includes(busca)) &&
                   (selSetor.length === 0 || selSetor.includes(p.setor)) &&
                   (selFunc.length === 0 || selFunc.includes(p.funcao)) &&
                   atendeTipo;
        });

        paginaAtual = 1;
        atualizarExibicao();
    }

    function atualizarExibicao() {
        const inicio = (paginaAtual - 1) * registrosPorPagina;
        const fim = inicio + registrosPorPagina;
        const dadosPaginados = dadosFiltrados.slice(inicio, fim);

        const corpo = document.getElementById('corpoTabela');
        corpo.innerHTML = "";

        dadosPaginados.forEach(p => {
            // Agora todas as badges são cinzas (bg-light) conforme solicitado
            corpo.innerHTML += `
                <tr>
                    <td><div class="fw-bold">${p.nome}</div><div class="text-muted small">${p.funcao}</div></td>
                    <td><span class="badge bg-light text-dark border">${p.tipo}</span></td>
                    <td><span class="badge-setor">${p.setor}</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light border" onclick='abrirModal(${JSON.stringify(p)})'>✏️ Editar</button>
                        <button class="btn btn-sm btn-outline-danger ms-1" onclick="excluir(${p.id})">🗑️</button>
                    </td>
                </tr>`;
        });

        const total = dadosFiltrados.length;
        document.getElementById('infoPagina').innerText = `Mostrando ${total === 0 ? 0 : inicio + 1} a ${Math.min(fim, total)} de ${total} registros`;
        document.getElementById('btnAnterior').disabled = paginaAtual === 1;
        document.getElementById('btnProximo').disabled = fim >= total;
    }

    function abrirModal(p) {
        document.getElementById('editId').value = p.id;
        document.getElementById('editNome').value = p.nome;
        document.getElementById('editFuncao').value = p.funcao;
        document.getElementById('editSetor').value = p.setor;
        
        // Limpar e marcar os checkboxes do tipo
        const checks = document.querySelectorAll('.edit-check-tipo');
        const tiposAtuais = (p.tipo || "").split(',').map(t => t.trim().toLowerCase());
        
        checks.forEach(c => {
            c.checked = tiposAtuais.includes(c.value.toLowerCase());
        });

        new bootstrap.Modal(document.getElementById('modalEditar')).show();
    }

    async function salvarEdicao() {
        const id = document.getElementById('editId').value;
        
        // Pegar todos os tipos selecionados e juntar com vírgula
        const tiposSelecionados = Array.from(document.querySelectorAll('.edit-check-tipo:checked'))
                                       .map(c => c.value)
                                       .join(', ');

        if (!tiposSelecionados) {
            alert("Selecione pelo menos um tipo!");
            return;
        }

        const dados = {
            nome: document.getElementById('editNome').value,
            funcao: document.getElementById('editFuncao').value,
            setor: document.getElementById('editSetor').value,
            tipo: tiposSelecionados
        };

        const res = await fetch(`${SUPABASE_URL}/rest/v1/pessoas?id=eq.${id}`, {
            method: 'PATCH',
            headers: { 
                'apikey': SUPABASE_KEY, 
                'Authorization': `Bearer ${SUPABASE_KEY}`,
                'Content-Type': 'application/json',
                'Prefer': 'return=minimal'
            },
            body: JSON.stringify(dados)
        });

        if(res.ok) {
            bootstrap.Modal.getInstance(document.getElementById('modalEditar')).hide();
            carregarDados();
        } else {
            alert("Erro ao salvar.");
        }
    }

    async function excluir(id) {
        if(confirm("Tem certeza que deseja excluir esta pessoa?")) {
            await fetch(`${SUPABASE_URL}/rest/v1/pessoas?id=eq.${id}`, {
                method: 'DELETE',
                headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` }
            });
            carregarDados();
        }
    }

    function mudarLimite() {
        registrosPorPagina = parseInt(document.getElementById('limiteRegistros').value);
        paginaAtual = 1;
        atualizarExibicao();
    }

    function proximaPagina() { paginaAtual++; atualizarExibicao(); }
    function paginaAnterior() { paginaAtual--; atualizarExibicao(); }

    carregarDados();
</script>
</body>
</html>