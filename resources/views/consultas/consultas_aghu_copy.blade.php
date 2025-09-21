<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consultas AGHU</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Pegasus ICON -->
    <!-- <link rel="icon" type="image/svg+xml" href="../../images/pegasus_icon.svg"> -->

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
            <a href="#" class="navbar-brand"><img src="..images/pegasus_icon.svg" alt="Pegasus" width="30" height="30"> Pegasus</a>
        </div>
        <div class="meu-svg-icon">
            {!! file_get_contents(resource_path('images/pegasus_icon.svg')) !!}
        </div>
    </nav>

    <!-- Menu Lateral -->
    <div class="sidebar d-flex flex-column">
        <h5 class="text-white">Menu</h5>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('consultas.consultas_aghu_copy') }}" class="nav-link text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('consultas.consultas_aghu.blade.php') }}" class="nav-link text-white active">
                    <i class="bi bi-hospital"></i> Consultas AGHU
                </a>
            </li>
            <li>
                <a href="{{ route('consultas.index') }}" class="nav-link text-white">
                    <i class="bi bi-person-vcard"></i> Consultas SISFAM
                </a>
            <li>
        </ul>
    </div>


    <!-- Conteúdo principal -->

    <main class="content">
        <div class="container-fluid">
            <h1 class="mb-4 text-center">Consultas AGHU</h1>

            <!-- Filtros -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="filtroAghu_2" class="form-label">Filtrar por:</label>
                    <select id="filtroAghu_2" class="form-select">
                        <option value="0">Número da Consulta</option>
                        <option value="1">Data Marcação</option>
                        <option value="2">Data Consulta</option>
                        <option value="3">Dia da Semana</option>
                        <option value="4">Número do Prontuário</option>
                        <option value="5">Grade</option>
                        <option value="6">Nome Paciente</option>
                        <option value="7">Unidade Funcional</option>
                        <option value="8">Especialidade</option>
                        <option value="9">Equipe</option>
                        <option value="10">Nome do Profissional</option>
                        <option value="11">Telefone para Recado</option>
                        <option value="12">Telefone para Contato</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="filtroAghu" class="form-label">Pesquisar:</label>
                    <input type="text" id="filtroAghu" class="form-control" placeholder="Digite para filtrar...">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="btnFiltrar" class="btn btn-custom w-100">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </div>

            <!-- Tabela -->
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle" id="tabelaAghu">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Número da Consulta</th>
                            <th>Data Marcação</th>
                            <th>Data Consulta</th>
                            <th>Dia da Semana</th>
                            <th>Número do Prontuário</th>
                            <th>Grade</th>
                            <th>Nome Paciente</th>
                            <th>Unidade Funcional</th>
                            <th>Especialidade</th>
                            <th>Equipe</th>
                            <th>Nome do Profissional</th>
                            <th>Telefone para Recado</th>
                            <th>Telefone para Contato</th>
                            <th>Observação</th>
                            <th>Complemento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($consultasAghu as $consulta)
                        <tr>
                            <td>{{ $consulta->nr_consulta }}</td>
                            <td>{{ $consulta->data_marcacao }}</td>
                            <td>{{ $consulta->data_consulta }}</td>
                            <td>{{ $consulta->dia_semana }}</td>
                            <td>{{ $consulta->nr_prontuario }}</td>
                            <td>{{ $consulta->grade }}</td>
                            <td>{{ $consulta->nome_paciente }}</td>
                            <td>{{ $consulta->unidade_funcional }}</td>
                            <td>{{ $consulta->especialidade }}</td>
                            <td>{{ $consulta->equipe }}</td>
                            <td>{{ $consulta->nome_profissional }}</td>
                            <td>{{ $consulta->fone_recado }}</td>
                            <td>{{ $consulta->fone_contato }}</td>

                            <!-- Observação -->
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="campo_observacao flex-grow-1" data-id="{{ $consulta->id }}">{{ $consulta->observacao }}</span>
                                    <div class="ms-2 text-nowrap">
                                        <button class="btn btn-sm btn-outline-primary editar" data-campo="observacao">
                                            <i class="bi bi-pencil"></i>
                                        </button>
					<button class="btn btn-sm btn-outline-secondary apagar" type="button" data-campo="observacao">
						<i class="bi bi-eraser"></i>
					</button>
                                        <button class="btn btn-sm btn-outline-success salvar d-none" data-campo="observacao">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <!-- Complemento -->
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="campo_complemento flex-grow-1" data-id="{{ $consulta->id }}">{{ $consulta->complemento }}</span>
                                    <div class="ms-2 text-nowrap">
                                        <button class="btn btn-sm btn-outline-primary editar" data-campo="complemento">
                                            <i class="bi bi-pencil"></i>
                                        </button>

					<button class="btn btn-sm btn-outline-secondary apagar" type="button" data-campo="complemento">
						<i class="bi bi-eraser"></i>
					</button>

                                        <button class="btn btn-sm btn-outline-success salvar d-none" data-campo="complemento">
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

    <!-- Bootstrap + Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Script JS -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // --- FILTRO ---
            const filtroSelect = document.getElementById("filtroAghu_2");
            const filtroInput = document.getElementById("filtroAghu");
            const btnFiltrar = document.getElementById("btnFiltrar");
            const tabela = document.getElementById("tabelaAghu").getElementsByTagName("tbody")[0];

            function filtrarTabela() {
                const coluna = parseInt(filtroSelect.value, 10);
                const filtro = filtroInput.value.toLowerCase();

                for (let row of tabela.rows) {
                    const cell = row.cells[coluna];
                    if (!cell) continue;

                    const texto = cell.textContent.toLowerCase();
                    row.style.display = texto.includes(filtro) ? "" : "none";
                }
            }

            btnFiltrar.addEventListener("click", filtrarTabela);

            // Executa filtro ao pressionar Enter
            filtroInput.addEventListener("keypress", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault(); // evita submit de formulário
                    filtrarTabela();
                }
            });

            // --- EDIÇÃO E SALVAR ---
            document.querySelectorAll(".editar").forEach(botao => {
                botao.addEventListener("click", function () {
                    const campo = this.dataset.campo;
                    const row = this.closest("tr");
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
                    input.className = "form-control form-control-sm";

                    span.replaceWith(input);

                    editarBtn.classList.add("d-none");
                    salvarBtn.classList.remove("d-none");
                });
            });

            document.querySelectorAll(".salvar").forEach(botao => {
                botao.addEventListener("click", function () {
                    const campo = this.dataset.campo;
                    const row = this.closest("tr");
                    const input = row.querySelector(`input[data-campo="${campo}"]`);
                    const editarBtn = row.querySelector(`.editar[data-campo="${campo}"]`);
                    const salvarBtn = this;

                    if (!input) {
                        alert("Nada para salvar!");
                        return;
                    }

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
                            const span = document.createElement("span");
                            span.className = `campo_${campo}`;
                            span.dataset.id = id;
                            span.textContent = data.valor ?? "";
                            input.replaceWith(span);

                            salvarBtn.classList.add("d-none");
                            editarBtn.classList.remove("d-none");
                        } else {
                            alert("Erro ao salvar!");
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("Erro na requisição!");
                    });
                });
            });
        });
	// --- APAGAR ---

	document.querySelectorAll(".apagar").forEach(botao => {
		botao.addEventListener("click", function (){
			const campo = this.dataset.campo;
			const row = this.closest("tr");
			const span = row.querySelector(`.campo_${campo}`);

			if (!span) return;

			const id = span.dataset.id;

			if (confirm("Tem certeza que deseja apagar este campo?")) {
				fetch("{{ route('consultas.updateCampo') }}", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"Accept": "application/json",
						"X-CSRF-TOKEN": crsfToken
					},
					body: JSON.stringify({ id, campo, valor: "" }) //envia o campo vazio
				})
				.then(res => res.json())
				.then(data => {
					if (data && data.success) {
						span.textContent = ""; //limpa na tela
					} else {
						alert("Erro ao apagar!");
					}
				})
				.catch(err => {
					console.error(err);
					alert("Erro na requisição!");
				});
			}
		});
	});

    </script>
</body>
</html>
