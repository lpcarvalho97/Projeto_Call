<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
                <a href="{{ route('consultas.consultas_aghu_copy') }}" class="nav-link text-white active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('consultas.consultas_aghu.blade.php') }}" class="nav-link text-white">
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
            <h1 class="mb-4 text-center">Dashboard</h1>
        </div>

	    <div class="container-fluid">
            <a href="#" class="navbar-brand"><img src="../images/pegasus.png" alt="Pegasus" width="300" height="300"></a>
        </div>
    </main>

    <!-- Bootstrap + Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    
</body>
</html>
