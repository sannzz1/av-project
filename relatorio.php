<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios | Apple Style</title>
    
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
        
        .btn-dropdown-apple { border-radius: 10px; border: 1px solid #d2d2d7; padding: 10px; font-size: 0.85rem; background-color: #fbfbfd; width: 100%; text-align: left; color: #1d1d1f; position: relative; }
        .dropdown-menu-apple { width: 100%; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; max-height: 250px; overflow-y: auto; }
        .form-check-label { font-size: 0.82rem; cursor: pointer; color: #424245; }

        /* Tabela Estilo Clean */
        .table { border-collapse: separate; border-spacing: 0 10px; }
        .table thead th { border: none; color: #86868b; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; padding: 10px 15px; }
        .table tbody tr { background: white; transition: 0.2s; }
        .table tbody td { padding: 15px; border: none; vertical-align: middle; font-size: 0.9rem; }
        .table tbody tr td:first-child { border-radius: 12px 0 0 12px; }
        .table tbody tr td:last-child { border-radius: 0 12px 12px 0; }
        
        .badge-nota { background: #f5f5f7; color: #1d1d1f; padding: 6px 12px; border-radius: 8px; font-weight: 600; }
        .badge-clinica { background: #e1f0ff; color: #0071e3; padding: 4px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; }
        .badge-trimestre { background: #f2f2f2; color: #6e6e73; padding: 4px 8px; border-radius: 6px; font-size: 0.7rem; }
        .perc-bom { color: #34c759; font-weight: 700; } 
        .perc-medio { color: #ff9500; font-weight: 700; } 
        .perc-baixo { color: #ff3b30; font-weight: 700; } 

        /* Paginação Reestilizada */
        .pagination-container { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding: 15px; background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-pagination { background: white; border: 1px solid #d2d2d7; border-radius: 8px; padding: 6px 16px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; color: #1d1d1f; }
        .btn-pagination:hover:not(:disabled) { background: #f5f5f7; border-color: #86868b; }
        .btn-pagination:disabled { opacity: 0.4; cursor: not-allowed; }
        .page-info { font-size: 0.85rem; color: #86868b; font-weight: 500; }
        
        /* Seletor de Limite na Paginação - CORREÇÃO AQUI */
        .select-limit-pag { 
            width: auto; 
            font-size: 0.85rem; 
            border-radius: 8px; 
            border: 1px solid #d2d2d7; 
            padding: 5px 8px; 
            color: #1d1d1f; 
            cursor: pointer;
            text-align: center;
            appearance: none; /* Remove a seta/check padrão do navegador */
            -webkit-appearance: none; /* Para Safari/Chrome antigo */
            -moz-appearance: none; /* Para Firefox antigo */
            background-image: none !important; /* Garante que não haja ícone de fundo */
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">📊 Relatórios</h2>
        <a href="admin_painel.php" class="btn-nav">🏠 Painel</a>
    </div>

    <div class="apple-card">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="small fw-bold text-muted mb-1">TRIMESTRE</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple">
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-trim" type="checkbox" value="1º Trimestre" id="t1" onchange="filtrar()"><label class="form-check-label" for="t1">1º Trimestre</label></div>
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-trim" type="checkbox" value="2º Trimestre" id="t2" onchange="filtrar()"><label class="form-check-label" for="t2">2º Trimestre</label></div>
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-trim" type="checkbox" value="3º Trimestre" id="t3" onchange="filtrar()"><label class="form-check-label" for="t3">3º Trimestre</label></div>
                        <div class="form-check" onclick="event.stopPropagation()"><input class="form-check-input check-trim" type="checkbox" value="4º Trimestre" id="t4" onchange="filtrar()"><label class="form-check-label" for="t4">4º Trimestre</label></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3"><label class="small fw-bold text-muted mb-1">SETOR</label><div class="dropdown"><button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button><div class="dropdown-menu dropdown-menu-apple" id="containerSetores"></div></div></div>
            <div class="col-md-3"><label class="small fw-bold text-muted mb-1">FUNÇÃO</label><div class="dropdown"><button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button><div class="dropdown-menu dropdown-menu-apple" id="containerFuncoes"></div></div></div>
            <div class="col-md-3"><label class="small fw-bold text-muted mb-1">CLÍNICA</label><div class="dropdown"><button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button><div class="dropdown-menu dropdown-menu-apple" id="containerClinicas"></div></div></div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Avaliado</th>
                    <th>Clínica</th>
                    <th>Trimestre</th>
                    <th>Avaliador</th>
                    <th>Setor / Função</th>
                    <th>Pontos</th>
                    <th>Desempenho (%)</th>
                </tr>
            </thead>
            <tbody id="tabelaCorpo"></tbody>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    let listaAvaliacoes = [];
    let listaPessoas = [];
    let dadosFiltrados = [];
    
    let paginaAtual = 1;
    let registrosPorPagina = 10;

    async function carregarDados() {
        try {
            const [resAval, resPessoas, resSetores, resFuncoes, resClinicas] = await Promise.all([
                fetch(`${SUPABASE_URL}/rest/v1/avaliacoes?select=*`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/pessoas?select=*`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/setores?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/funcoes?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/clinicas?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } })
            ]);

            listaAvaliacoes = await resAval.json();
            listaPessoas = await resPessoas.json();
            dadosFiltrados = [...listaAvaliacoes];
            
            preencherDropdown('containerSetores', await resSetores.json(), 'check-setor');
            preencherDropdown('containerFuncoes', await resFuncoes.json(), 'check-func');
            preencherDropdown('containerClinicas', await resClinicas.json(), 'check-clin');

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
        const selTrim = Array.from(document.querySelectorAll('.check-trim:checked')).map(c => c.value);
        const selSetor = Array.from(document.querySelectorAll('.check-setor:checked')).map(c => c.value);
        const selFunc = Array.from(document.querySelectorAll('.check-func:checked')).map(c => c.value);
        const selClin = Array.from(document.querySelectorAll('.check-clin:checked')).map(c => c.value);

        dadosFiltrados = listaAvaliacoes.filter(av => {
            const p = listaPessoas.find(per => per.nome === av.avaliado) || {};
            return (selTrim.length === 0 || selTrim.includes(av.trimestre)) &&
                   (selSetor.length === 0 || selSetor.includes(p.setor)) &&
                   (selFunc.length === 0 || selFunc.includes(p.funcao)) &&
                   (selClin.length === 0 || selClin.includes(av.clinica));
        });

        paginaAtual = 1; 
        atualizarExibicao();
    }

    function atualizarExibicao() {
        const inicio = (paginaAtual - 1) * registrosPorPagina;
        const fim = inicio + registrosPorPagina;
        const dadosPaginados = dadosFiltrados.slice(inicio, fim);

        const corpo = document.getElementById('tabelaCorpo');
        corpo.innerHTML = "";

        dadosPaginados.forEach(av => {
            const p = listaPessoas.find(per => per.nome === av.avaliado) || { setor: '?', funcao: '?' };
            const perc = Math.round((av.nota_total / 34) * 100);
            const cor = perc < 50 ? "perc-baixo" : (perc < 80 ? "perc-medio" : "perc-bom");

            corpo.innerHTML += `
                <tr>
                    <td><span class="fw-bold">${av.avaliado}</span></td>
                    <td><span class="badge-clinica">${av.clinica || '---'}</span></td>
                    <td><span class="badge-trimestre">${av.trimestre}</span></td>
                    <td>${av.avaliador}</td>
                    <td><small>${p.setor}<br><b>${p.funcao}</b></small></td>
                    <td><span class="badge-nota">${av.nota_total} / 34</span></td>
                    <td><span class="${cor}">${perc}%</span></td>
                </tr>
            `;
        });

        const total = dadosFiltrados.length;
        document.getElementById('infoPagina').innerText = `Mostrando ${total === 0 ? 0 : inicio + 1} a ${Math.min(fim, total)} de ${total} registros`;
        document.getElementById('btnAnterior').disabled = paginaAtual === 1;
        document.getElementById('btnProximo').disabled = fim >= total;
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