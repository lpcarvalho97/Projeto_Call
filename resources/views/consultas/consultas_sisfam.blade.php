<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consultas SISFAM</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
        body {
            font-size: .875rem;
        }
        .sidebar {
            position: fixed;
            top: 56px; /* altura da navbar */
            bottom: 0;
            left: 0;
            width: 220px;
            padding: 1rem;
            background-color: #2f3542;
            color: #fff;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: bold;
        }
        .content {
            margin-left: 240px; /* espaço para a sidebar */
            padding: 2rem;
       }
	.btn-custom{
            background-color: #4CAF50;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: #45a049;
        }

    .meu-svg-icon {
        width: 50px;
        height: 50px;
        fill: #3490dc; /* Cor azul */
        transition:fill 0.3s ease;
    }

    .meu-svg-icon:hover {
        fill:#e3342f; /* Muda para vermelho no hover */
    }        

    </style>

</head>
<body class="bg-light">

    <!-- Navbar superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="#" class="navbar-brand"><img src="../images/pegasus_gold_transparent.png" alt="Pegasus" width="30" height="30"> Pegasus</a>
        </div>
    </nav>

    <!-- Menu Lateral -->
    <div class="sidebar d-flex flex-column">
        <h5 class="text-white">Menu</h5>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('consultas.consultas_aghu.blade.php') }}" class="nav-link text-white">
                    <i class="bi bi-hospital"></i> Consultas AGHU
                </a>
            </li>
            <li>
                <a href="{{ route('consultas.index') }}" class="nav-link text-white active">
                    <i class="bi bi-person-vcard"></i> Consultas SISFAM
                </a>
            <li>
        </ul>
    </div>

    <!-- Conteúdo principal -->

    <main class="content">
        <div class="container-fluid">
            <h1 class="mb-4 text-center">Consultas SISFAM</h1>

            <!-- Filtros -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="filtroSisfamCol" class="form-label">Filtrar por:</label>
                    <select id="filtroSisfamCol" class="form-select">
                        <option value="0">APAC</option>
                        <option value="1">Status Financeiro</option>
                        <option value="2">Autorizado</option>
                        <option value="3">Profissional Solicitante</option>
                        <option value="4">Prontuário</option>
                        <option value="5">Paciente</option>
                        <option value="6">CID</option>
                        <option value="7">Descrição do Procedimento</option>
                        <option value="8">Código do Procedimento</option>
                        <option value="9">Nome do Procedimento</option>
                        <option value="10">Tipo APAC</option>
                        <option value="11">Situação</option>
                        <option value="12">Motivo Perm Saída</option>
                        <option value="13">Solicitação</option>
                        <option value="14">Criação</option>
                        <option value="15">Atualização</option>
                        <option value="16">Validade</option>
                        <option value="17">Motivo Saída</option>
                        <option value="18">Localidade</option>
                        <option value="19">Sol Aut</option>
                        <option value="20">Situação APAC</option>
                        <option value="21">Cod Tabela string</option>
                        <option value="22">Descrição do Grupo</option>
                        <option value="23">Meta Mensal</option>
                        <option value="24">Multiplicador</option>
                        <option value="25">Área Especialidade</option>
                        <option value="26">Data Cirurgia</option>
                        <option value="27">Cirurgia < 18 meses</option>
                        <option value="28">Atendido por Dr. Marcelo</option>
                        <option value="29">Processo Associado</option>
                        <option value="30">APAC Emitida + 3 meses</option>
                        <option value="31">Total de registros</option>
                        <option value="32">Passível de Nova APAC</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="filtroSisfam" class="form-label">Pesquisar:</label>
                    <input type="text" id="filtroSisfam" class="form-control" placeholder="Digite para filtrar...">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="btnFiltrar" class="btn btn-custom w-100">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </div>

            <!-- Tabela -->
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle" id="tabelaSisfam">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>APAC</th>
                            <th>Status Financeiro</th>
                            <th>Autorizado</th>
                            <th>Profissional Solicitante</th>
                            <th>Prontuário</th>
                            <th>Paciente</th>
                            <th>CID</th>
                            <th>Descrição do Procedimento</th>
                            <th>Código do Procedimento</th>
                            <th>Nome do Procedimento</th>
                            <th>Tipo APAC</th>
                            <th>Situação</th>
                            <th>Motivo Perm Saída</th>
                            <th>Solicitação</th>
                            <th>Criação</th>
                            <th>Atualização</th>
                            <th>Validade</th>
                            <th>Motivo Saída</th>
                            <th>Localidade</th>
                            <th>Sol Aut</th>
                            <th>Situação APAC</th>
                            <th>Cod Tabela string</th>
                            <th>Descrição do Grupo</th>
                            <th>Meta Mensal</th>
                            <th>Multiplicador</th>
                            <th>Área Especialidade</th>
                            <th>Data Cirurgia</th>
                            <th>Cirurgia < 18 meses</th>
                            <th>Atendido por Dr. Marcelo</th>
                            <th>Processo Associado</th>
                            <th>APAC Emitida + 3 meses</th>
                            <th>Total de registros</th>
                            <th>Passível de Nova APAC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($consultasSisfam as $consulta)
                        <tr>
                            <td>{{ $consulta->id_apac }}</td>
                            <td>{{ $consulta->status_financeiro }}</td>
                            <td>{{ $consulta->autorizado }}</td>
                            <td>{{ $consulta->profissional_solicitante }}</td>
                            <td>{{ $consulta->prontuario }}</td>
                            <td>{{ $consulta->paciente }}</td>
                            <td>{{ $consulta->cid }}</td>
                            <td>{{ $consulta->procedimento_descricao }}</td>
                            <td>{{ $consulta->codigo_procedimento }}</td>
                            <td>{{ $consulta->nome_procedimento }}</td>
                            <td>{{ $consulta->tipo_apac }}</td>
                            <td>{{ $consulta->situacao }}</td>
                            <td>{{ $consulta->motivo_perm_saida }}</td>
                            <td>{{ $consulta->solicitacao }}</td>
                            <td>{{ $consulta->criacao }}</td>
                            <td>{{ $consulta->atualizacao }}</td>
                            <td>{{ $consulta->validade }}</td>
                            <td>{{ $consulta->motivo_saida }}</td>
                            <td>{{ $consulta->localidade }}</td>
                            <td>{{ $consulta->sol_aut }}</td>
                            <td>{{ $consulta->situacao_apac }}</td>
                            <td>{{ $consulta->cod_tabela_string }}</td>
                            <td>{{ $consulta->descricao_grupo }}</td>
                            <td>{{ $consulta->meta_mensal }}</td>
                            <td>{{ $consulta->multiplicador }}</td>
                            <td>{{ $consulta->area_especialidade }}</td>
                            <td>{{ $consulta->data_cirurgia }}</td>
                            <td>{{ $consulta->cirurgia_menor_18_meses }}</td>
                            <td>{{ $consulta->atendido_dr_marcelo }}</td>
                            <td>{{ $consulta->proc_associado }}</td>
                            <td>{{ $consulta->apac_emitida_mais_3_meses }}</td>
                            <td>{{ $consulta->total_registros }}</td>

                            <td>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="campo_total_registros flex-grow-1" data-id="{{ $consulta->id }}">
                                        {{ $consulta->total_registros }}
                                    </span>
                                    <div class="ms-2">
                                        <button class="btn btn-sm btn-outline-primary editar" data-campo="total_registros">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success salvar d-none" data-campo="total_registros">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const tabela = document.getElementById('tabelaSisfam');
    const filtroInput = document.getElementById('filtroSisfam');
    const btnFiltro = document.getElementById('btnFiltroSisfam');
    const filtroCol = document.getElementById('filtroSisfamCol');

    function aplicarFiltro() {
        const filtro = filtroInput.value.toLowerCase();
        const colIndex = parseInt(filtroCol.value, 10);

        Array.from(tabela.tBodies[0].rows).forEach(row => {
            const cell = row.cells[colIndex];
            row.style.display = cell && cell.textContent.toLowerCase().includes(filtro) ? '' : 'none';
        });
    }

    filtroInput.addEventListener('keyup', (e) => { if(e.key === 'Enter') aplicarFiltro(); });
    btnFiltro.addEventListener('click', aplicarFiltro);

    // Editar/Salvar
    tabela.querySelectorAll('.editar').forEach(botao => {
        botao.addEventListener('click', function () {
            const campo = this.dataset.campo;
            const row = this.closest('tr');
            const span = row.querySelector(`.campo_${campo}`);
            const salvarBtn = row.querySelector(`.salvar[data-campo="${campo}"]`);
            const editarBtn = this;

            if (!span) return;

            const valorAtual = (span.textContent || "").trim();
            const input = document.createElement("input");
            input.type = "text";
            input.value = valorAtual;
            input.dataset.id = span.dataset.id;
            input.dataset.campo = campo;
            input.className = "form-control form-control-sm input_editavel";

            span.replaceWith(input);
            editarBtn.classList.add("d-none");
            salvarBtn.classList.remove("d-none");
        });
    });

    tabela.querySelectorAll('.salvar').forEach(botao => {
        botao.addEventListener('click', function () {
            const campo = this.dataset.campo;
            const row = this.closest('tr');
            const input = row.querySelector(`input[data-campo="${campo}"]`);
            const editarBtn = row.querySelector(`.editar[data-campo="${campo}"]`);
            const salvarBtn = this;

            if (!input) return alert("Nada para salvar!");

            const id = input.dataset.id;
            const valor = input.value;

            fetch("{{ route('consultas.updateCampo') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({ id, campo, valor })
            })
            .then(res => res.json())
            .then(data => {
                if (data && data.success) {
                    const span = document.createElement('span');
                    span.className = `campo_${campo} d-block`;
                    span.dataset.id = id;
                    span.textContent = data.valor ?? '';
                    input.replaceWith(span);

                    salvarBtn.classList.add("d-none");
                    editarBtn.classList.remove("d-none");
                } else {
                    alert("Erro ao salvar!");
                }
            })
            .catch(err => { console.error(err); alert("Erro na requisição!"); });
        });
    });
});

</script>
</body>
</html>
