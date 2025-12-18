<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliação Trimestral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f5f5f7; font-family: 'Inter', sans-serif; color: #1d1d1f; }
        .apple-card { background: white; border-radius: 20px; border: 1px solid rgba(0,0,0,0.1); padding: 25px; margin-bottom: 20px; }
        .progress { height: 8px; border-radius: 10px; background-color: #e5e5e7; margin: 20px 0; }
        .progress-bar { background-color: #0071e3; border-radius: 10px; transition: 0.4s; }
        .secao-aval { display: none; }
        .secao-aval.ativa { display: block !important; }
        .btn-apple { background-color: #0071e3; color: white; border-radius: 12px; padding: 12px; border: none; font-weight: 600; width: 100%; transition: 0.2s; }
        .btn-apple:active { transform: scale(0.98); opacity: 0.9; }
        .btn-voltar { background-color: #f5f5f7; color: #1d1d1f; border-radius: 12px; padding: 12px; border: 1px solid #d2d2d7; font-weight: 600; width: 100%; }
        .question-text { font-size: 0.95rem; font-weight: 500; margin-bottom: 12px; display: block; line-height: 1.4; }
        .btn-group-apple { display: flex; gap: 8px; margin-bottom: 25px; }
        .btn-group-apple .btn-check + .btn { border-radius: 10px; border: 1px solid #d2d2d7; flex: 1; padding: 10px; font-size: 0.9rem; }
        .btn-group-apple .btn-check:checked + .btn { background-color: #1d1d1f; color: white; border-color: #1d1d1f; }
        
        #telaSucesso { display: none; text-align: center; padding: 40px 20px; }
        .success-icon { font-size: 60px; color: #0071e3; margin-bottom: 20px; }
        
        .info-badge { background-color: #fbfbfd; border: 1px solid #d2d2d7; border-radius: 10px; padding: 10px; font-size: 0.8rem; margin-top: 5px; color: #86868b; }
        .info-badge b { color: #1d1d1f; }
    </style>
</head>
<body>

<div class="container mt-3 mb-5" id="conteudoPrincipal">
    <div id="cabecalhoProgresso">
        <div class="d-flex justify-content-between mb-1">
            <span class="small fw-bold text-muted" id="textoProgresso">0%</span>
            <span class="small fw-bold text-muted" id="numPagina">Início</span>
        </div>
        <div class="progress"><div id="barraProgresso" class="progress-bar" style="width: 0%"></div></div>
    </div>

    <form id="formAvaliacao">
        <div class="secao-aval ativa" id="secao0">
            <div class="apple-card shadow-sm">
                <h4 class="fw-bold mb-4 text-center">Nova Avaliação</h4>
                
                <div class="mb-3">
                    <label class="small fw-bold text-muted">AVALIADOR</label>
                    <select id="selectAvaliador" class="form-select" required onchange="mostrarDados('Avaliador')">
                        <option value="">Carregando...</option>
                    </select>
                    <div id="infoAvaliador" class="info-badge d-none"></div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted">COLABORADOR AVALIADO</label>
                    <select id="selectAvaliado" class="form-select" required onchange="mostrarDados('Avaliado')">
                        <option value="">Carregando...</option>
                    </select>
                    <div id="infoAvaliado" class="info-badge d-none"></div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted">TRIMESTRE</label>
                    <select id="trimestre" class="form-select" required>
                        <option value="">Selecione o trimestre...</option>
                        <option>1º Trimestre</option><option>2º Trimestre</option>
                        <option>3º Trimestre</option><option>4º Trimestre</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted">CLÍNICA ATUAL</label>
                    <select id="selectClinica" class="form-select" required>
                        <option value="">Carregando clínicas...</option>
                    </select>
                </div>

                <button type="button" class="btn-apple" onclick="iniciarAvaliacao()">Começar</button>
            </div>
        </div>

        <div id="containerPerguntas"></div>

        <div class="secao-aval" id="secao7">
            <div class="apple-card shadow-sm text-center">
                <h4 class="fw-bold mb-3">Revisão Final</h4>
                <p class="text-muted small">Tudo preenchido! Clique em enviar para salvar.</p>
                <button type="submit" id="btnEnviar" class="btn-apple mb-2">Enviar Avaliação</button>
                <button type="button" class="btn-voltar" onclick="irPara(6)">Voltar e Revisar</button>
            </div>
        </div>
    </form>
</div>

<div class="container mt-5" id="telaSucesso">
    <div class="apple-card shadow-sm">
        <div class="success-icon">✓</div>
        <h3 class="fw-bold">Enviado com Sucesso!</h3>
        <p class="text-muted">A avaliação foi registrada no sistema.</p>
        <button class="btn-apple mt-3" onclick="location.reload()">Fazer Nova Avaliação</button>
        <button class="btn-voltar mt-2" onclick="location.href='avaliacao.php'">Voltar ao Início</button>
    </div>
</div>

<script>
    const SUPABASE_URL = 'https://gyfbsucpgqvsfvencxdo.supabase.co';
    const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imd5ZmJzdWNwZ3F2c2Z2ZW5jeGRvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjYwMTgzNzIsImV4cCI6MjA4MTU5NDM3Mn0.gfkQwFWAM5wxaB8D8XQ_a0No0dGQ7zapjwr1jvVrOlM';

    const secoes = [
        { t: "1. Frequência", p: [{id:"q1_1", txt:"1.1 O funcionário não faltou no trimestre (exceto com justificativa)?"}, {id:"q1_2", txt:"1.2 Funcionário cumpre o horário de trabalho?"}]},
        { t: "2. Respeito", p: [{id:"q2_1", txt:"2.1 Respeito aos níveis hierárquicos: acata ordens sem reclamações?"}, {id:"q2_2", txt:"2.2 Cumprimento de normas: O avaliado cumpre as normas, instruções e/ou regulamentos da clínica?"}, {id:"q2_3", txt:"2.3 Segue os processos internos (Voip, exames, limpeza, documentação)?"}]},
        { t: "3. Cuidado", p: [{id:"q3_1", txt:"3.1 Zela pelo seu setor e equipamentos?"}, {id:"q3_2", txt:"3.2 Cumpre suas tarefas no prazo?"}, {id:"q3_3", txt:"3.3 Prioriza as tarefas mais urgentes?"}, {id:"q3_4", txt:"3.4 Evita o uso excessivo de celular em horário de trabalho?"}]},
        { t: "4. Aprendizado", p: [{id:"q4_1", txt:"4.1 O avaliado interessa-se por conhecer a rotina dos demais setores?"}]},
        { t: "5. Convivência", p: [{id:"q5_1", txt:"5.1 Atende aos colegas e pacientes com cortesia?"}, {id:"q5_2", txt:"5.2 Sabe se expressar de maneira clara e adequada?"}, {id:"q5_3", txt:"5.3 Contribui com ideias para a equipe?"}]},
        { t: "6. Qualidade", p: [{id:"q6_1", txt:"6.1 Domina as técnicas de sua tarefa?"}, {id:"q6_2", txt:"6.2 Produz volume compatível com a carga horária?"}, {id:"q6_3", txt:"6.3 Evita erros e desperdício de materiais?"}, {id:"q6_4", txt:"6.4 Organiza o material para melhor execução?"}]}
    ];

    let todasPessoas = [];

    async function carregar() {
        try {
            // Busca Pessoas e Clínicas ao mesmo tempo
            const [resPessoas, resClinicas] = await Promise.all([
                fetch(`${SUPABASE_URL}/rest/v1/pessoas?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } }),
                fetch(`${SUPABASE_URL}/rest/v1/clinicas?select=*&order=nome.asc`, { headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}` } })
            ]);

            todasPessoas = await resPessoas.json();
            const clinicas = await resClinicas.json();
            
            // Preenche Avaliadores e Avaliados
            const listaAvaliadores = todasPessoas.filter(p => p.tipo.includes('Avaliador'));
            const listaAvaliados = todasPessoas.filter(p => p.tipo.includes('Avaliado'));

            document.getElementById('selectAvaliador').innerHTML = '<option value="">Selecione o Avaliador...</option>' + 
                listaAvaliadores.map(p => `<option value="${p.nome}">${p.nome}</option>`).join('');
            
            document.getElementById('selectAvaliado').innerHTML = '<option value="">Selecione o Colaborador...</option>' + 
                listaAvaliados.map(p => `<option value="${p.nome}">${p.nome}</option>`).join('');

            // Preenche o novo select de Clínicas
            document.getElementById('selectClinica').innerHTML = '<option value="">Selecione a Clínica...</option>' + 
                clinicas.map(c => `<option value="${c.nome}">${c.nome}</option>`).join('');

            montarPerguntas();
        } catch (e) { alert("Erro ao carregar dados."); }
    }

    function mostrarDados(quem) {
        const nomeSelecionado = document.getElementById('select' + quem).value;
        const box = document.getElementById('info' + quem);
        const pessoa = todasPessoas.find(x => x.nome === nomeSelecionado);

        if(pessoa) {
            box.innerHTML = `Setor: <b>${pessoa.setor}</b> | Função: <b>${pessoa.funcao}</b>`;
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    }

    function montarPerguntas() {
        const container = document.getElementById('containerPerguntas');
        container.innerHTML = "";
        secoes.forEach((sec, i) => {
            let html = `<div class="secao-aval" id="secao${i+1}">
                <div class="apple-card shadow-sm">
                    <h5 class="fw-bold mb-4 text-primary">${sec.t}</h5>`;
            sec.p.forEach(pergunta => {
                html += `<div class="mb-3"><span class="question-text">${pergunta.txt}</span>
                    <div class="btn-group-apple">
                        <input type="radio" class="btn-check" name="${pergunta.id}" id="${pergunta.id}_2" value="2" required>
                        <label class="btn btn-outline-secondary" for="${pergunta.id}_2">Sim</label>
                        <input type="radio" class="btn-check" name="${pergunta.id}" id="${pergunta.id}_1" value="1">
                        <label class="btn btn-outline-secondary" for="${pergunta.id}_1">Às vezes</label>
                        <input type="radio" class="btn-check" name="${pergunta.id}" id="${pergunta.id}_0" value="0">
                        <label class="btn btn-outline-secondary" for="${pergunta.id}_0">Não</label>
                    </div></div>`;
            });
            html += `<div class="row g-2 mt-2">
                <div class="col-6"><button type="button" class="btn-voltar" onclick="irPara(${i})">Voltar</button></div>
                <div class="col-6"><button type="button" class="btn-apple" onclick="validarEIr(${i+1}, ${i+2})">Próximo</button></div>
            </div></div></div>`;
            container.innerHTML += html;
        });
    }

    function irPara(n) {
        document.querySelectorAll('.secao-aval').forEach(s => s.classList.remove('ativa'));
        const proxima = document.getElementById('secao' + n);
        if(proxima) proxima.classList.add('ativa');
        
        let perc = Math.round((n / 7) * 100);
        document.getElementById('barraProgresso').style.width = perc + '%';
        document.getElementById('textoProgresso').innerText = perc + '%';
        window.scrollTo(0,0);
    }

    function validarEIr(atual, proxima) {
        const inputs = document.getElementById('secao' + atual).querySelectorAll('input[type="radio"]');
        const nomes = [...new Set(Array.from(inputs).map(i => i.name))];
        let ok = true;
        nomes.forEach(n => { if(!document.querySelector(`input[name="${n}"]:checked`)) ok = false; });

        if(ok) irPara(proxima);
        else alert("Por favor, responda todas as perguntas desta tela.");
    }

    function iniciarAvaliacao() {
        if(!document.getElementById('selectAvaliador').value || 
           !document.getElementById('selectAvaliado').value || 
           !document.getElementById('trimestre').value ||
           !document.getElementById('selectClinica').value) {
            alert("⚠️ Preencha todos os campos, incluindo a clínica, antes de começar.");
            return;
        }
        irPara(1);
    }

    document.getElementById('formAvaliacao').onsubmit = async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnEnviar');
        btn.disabled = true;
        btn.innerText = "Enviando...";

        let total = 0; let resps = {};
        new FormData(e.target).forEach((v, k) => { if(k.startsWith('q')) { resps[k] = parseInt(v); total += parseInt(v); }});

        try {
            const res = await fetch(`${SUPABASE_URL}/rest/v1/avaliacoes`, {
                method: 'POST',
                headers: { 'apikey': SUPABASE_KEY, 'Authorization': `Bearer ${SUPABASE_KEY}`, 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    avaliador: document.getElementById('selectAvaliador').value,
                    avaliado: document.getElementById('selectAvaliado').value,
                    trimestre: document.getElementById('trimestre').value,
                    clinica: document.getElementById('selectClinica').value, // SALVANDO A CLÍNICA
                    respostas: resps,
                    nota_total: total
                })
            });

            if(res.ok) {
                document.getElementById('conteudoPrincipal').style.display = 'none';
                document.getElementById('telaSucesso').style.display = 'block';
                window.scrollTo(0,0);
            } else {
                alert("Erro ao salvar.");
                btn.disabled = false;
            }
        } catch (err) { alert("Erro de comunicação."); btn.disabled = false; }
    };

    carregar();
</script>
</body>
</html>