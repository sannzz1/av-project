<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráficos de Evolução | Apple Style</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f5f5f7; font-family: 'Inter', sans-serif; color: #1d1d1f; }
        .apple-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); border: none; margin-bottom: 20px; height: 100%; }
        .chart-container { position: relative; height: 350px; width: 100%; }
        .btn-nav { background-color: white; color: #1d1d1f; border-radius: 10px; padding: 8px 16px; font-weight: 600; border: 1px solid #d2d2d7; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 5px; }
        
        .btn-dropdown-apple { border-radius: 10px; border: 1px solid #d2d2d7; padding: 10px; font-size: 0.85rem; background-color: #fbfbfd; width: 100%; text-align: left; color: #1d1d1f; }
        .dropdown-menu-apple { width: 100%; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; max-height: 250px; overflow-y: auto; }
        .form-check-label { font-size: 0.82rem; cursor: pointer; }
        label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; display: block; color: #86868b; font-weight: 600; }
        
        /* Estilo para os mini-checks ao lado do gráfico */
        .filtro-local-clinica { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #f2f2f2; }
        .mini-check { font-size: 0.75rem; display: flex; align-items: center; gap: 4px; background: #f9f9fb; padding: 4px 8px; border-radius: 6px; border: 1px solid #e5e5e7; cursor: pointer; }
        .mini-check input { cursor: pointer; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">📈 Dashboard de Evolução</h2>
            <p class="text-muted small">Análise de desempenho baseada em 34 pontos</p>
        </div>
        <a href="admin_painel.php" class="btn-nav">🏠 Painel</a>
    </div>

    <div class="apple-card" style="height: auto;">
        <div class="row g-3">
            <div class="col-md-3">
                <label>Avaliado (Filtra Linha)</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="contPessoas"></div>
                </div>
            </div>
            <div class="col-md-3">
                <label>Setor</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="contSetores"></div>
                </div>
            </div>
            <div class="col-md-3">
                <label>Função</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="contFuncoes"></div>
                </div>
            </div>
            <div class="col-md-3">
                <label>Clínica</label>
                <div class="dropdown">
                    <button class="btn btn-dropdown-apple dropdown-toggle" type="button" data-bs-toggle="dropdown">Selecionar...</button>
                    <div class="dropdown-menu dropdown-menu-apple" id="contClinicas"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="apple-card">
                <h6 class="fw-bold mb-4">Evolução Filtrada por Trimestre (%)</h6>
                <div class="chart-container">
                    <canvas id="graficoLinha"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="apple-card">
                <h6 class="fw-bold mb-3">Média por Clínica vs Trimestre (%)</h6>
                
                <div class="filtro-local-clinica" id="filtroLocalClinica">
                    </div>

                <div class="chart-container">
                    <canvas id="graficoBarraClinica"></canvas>
                </div>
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
    let listaClinicasNomes = [];
    let chartLinha = null;
    let chartBarra = null;

    async function carregarDados() {
        try {
            const [resAval, resPess, resSet, resFun, resClin] = await Promise.all([
                fetch(`${SUPABASE_URL}/rest/v1/avaliacoes?select=*`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/pessoas?select=*`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/setores?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/funcoes?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/clinicas?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } })
            ]);

            listaAvaliacoes = await resAval.json();
            listaPessoas = await resPess.json();
            const clinicas = await resClin.json();
            listaClinicasNomes = clinicas.map(c => c.nome);

            // Preenche os filtros globais
            preencherDropdown('contPessoas', listaPessoas, 'check-pessoa');
            preencherDropdown('contSetores', await resSet.json(), 'check-setor');
            preencherDropdown('contFuncoes', await resFun.json(), 'check-func');
            preencherDropdown('contClinicas', clinicas, 'check-clinica');

            // Preenche o filtro LOCAL do gráfico de barras
            preencherFiltroLocalClinicas(listaClinicasNomes);

            // Inicia os gráficos
            atualizarBarraClinicas(); 
            atualizarDashboard(); 
        } catch (e) { console.error("Erro ao carregar:", e); }
    }

    function preencherDropdown(id, dados, classe) {
        document.getElementById(id).innerHTML = dados.map((item, i) => `
            <div class="form-check" onclick="event.stopPropagation()">
                <input class="form-check-input ${classe}" type="checkbox" value="${item.nome}" id="${classe}_${i}" onchange="atualizarDashboard()">
                <label class="form-check-label" for="${classe}_${i}">${item.nome}</label>
            </div>
        `).join('');
    }

    // Função que cria os botões de check ao lado do gráfico
    function preencherFiltroLocalClinicas(nomes) {
        document.getElementById('filtroLocalClinica').innerHTML = nomes.map((nome, i) => `
            <label class="mini-check" for="local_clin_${i}">
                <input type="checkbox" value="${nome}" id="local_clin_${i}" checked onchange="atualizarBarraClinicas()">
                ${nome}
            </label>
        `).join('');
    }

    function atualizarDashboard() {
        const selPessoas = Array.from(document.querySelectorAll('.check-pessoa:checked')).map(c => c.value);
        const selSetores = Array.from(document.querySelectorAll('.check-setor:checked')).map(c => c.value);
        const selFuncoes = Array.from(document.querySelectorAll('.check-func:checked')).map(c => c.value);
        const selClinicas = Array.from(document.querySelectorAll('.check-clinica:checked')).map(c => c.value);

        const filtrados = listaAvaliacoes.filter(av => {
            const p = listaPessoas.find(per => per.nome === av.avaliado) || {};
            return (selPessoas.length === 0 || selPessoas.includes(av.avaliado)) &&
                   (selSetores.length === 0 || selSetores.includes(p.setor)) &&
                   (selFuncoes.length === 0 || selFuncoes.includes(p.funcao)) &&
                   (selClinicas.length === 0 || selClinicas.includes(av.clinica));
        });

        const trimLabels = ["1º Trimestre", "2º Trimestre", "3º Trimestre", "4º Trimestre"];
        const dadosLinha = trimLabels.map(t => {
            const notas = filtrados.filter(av => av.trimestre === t).map(av => (av.nota_total / 34) * 100);
            return notas.length ? (notas.reduce((a, b) => a + b, 0) / notas.length).toFixed(1) : null;
        });

        renderizarLinha(trimLabels, dadosLinha);
    }

    function renderizarLinha(labels, dados) {
        const ctx = document.getElementById('graficoLinha').getContext('2d');
        if (chartLinha) chartLinha.destroy();
        chartLinha = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Média do Filtro %',
                    data: dados,
                    borderColor: '#0071e3',
                    backgroundColor: 'rgba(0, 113, 227, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }

    // ESSA FUNÇÃO ATUALIZA APENAS O GRÁFICO DE BARRAS
    function atualizarBarraClinicas() {
        // Pega apenas as clínicas que estão marcadas no mini-filtro local
        const clinicasSelecionadasLocal = Array.from(document.querySelectorAll('#filtroLocalClinica input:checked')).map(c => c.value);
        
        const ctx = document.getElementById('graficoBarraClinica').getContext('2d');
        const trimestres = ["1º Trimestre", "2º Trimestre", "3º Trimestre", "4º Trimestre"];
        const cores = ['#ff9500', '#34c759', '#0071e3', '#af52de'];

        const datasets = trimestres.map((t, index) => {
            return {
                label: t,
                backgroundColor: cores[index],
                borderRadius: 5,
                data: clinicasSelecionadasLocal.map(clin => {
                    const notas = listaAvaliacoes
                        .filter(av => av.clinica === clin && av.trimestre === t)
                        .map(av => (av.nota_total / 34) * 100);
                    return notas.length ? (notas.reduce((a, b) => a + b, 0) / notas.length).toFixed(1) : 0;
                })
            };
        });

        if (chartBarra) chartBarra.destroy();
        chartBarra = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: clinicasSelecionadasLocal,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    carregarDados();
</script>

</body>
</html>