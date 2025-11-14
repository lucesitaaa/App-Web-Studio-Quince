
<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Studio Quince</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Navigation */
        header {
            background: linear-gradient( #6a1b9a 50%);
            padding: 1rem 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        nav ul li a:hover {
            opacity: 0.8;
        }

        .admin-info {
            background: white;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
            margin-left: auto;
        }

        

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info span {
            color: #666;
        }

        .logout-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #5568d3;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
        }

        .chart-card {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .chart-title {
            color: #666;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .chart-container {
            position: relative;
            width: 120px;
            height: 120px;
        }

        .circular-chart {
            transform: rotate(-90deg);
        }

        .circle-bg {
            fill: none;
            stroke: #e0e0e0;
            stroke-width: 8;
        }

        .circle {
            fill: none;
            stroke: #667eea;
            stroke-width: 8;
            stroke-linecap: round;
            transition: stroke-dashoffset 0.5s;
        }

        .percentage-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }

        .management-section {
            flex: 1;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-title {
            font-size: 1.5rem;
            color: #333;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .month-selector {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .refresh-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .refresh-btn:hover {
            background: #5568d3;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
              background: linear-gradient( #6a1b9a 50%);
            color: white;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        tbody tr:hover {
            background: #f8f9ff;
        }

        .empty-state {
            text-align: center;
            padding: 3rem !important;
            color: #999;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .pagination button {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pagination button:hover:not(:disabled) {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-info {
            color: #666;
        }

        @media (max-width: 768px) {
            nav ul {
                gap: 1rem;
            }

            nav ul li a {
                font-size: 0.9rem;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .header-actions {
                width: 100%;
            }

            .month-selector,
            .refresh-btn {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="studio_quince_white.png" alt="Studio Quince Logo">
        </div>
        <div class="admin-info">
            <div class="user-info">
                <span id="nombreUsuario">Bienvenido, Usuario</span>
                <button class="logout-btn" onclick="cerrarSesion()">
                    Cerrar Sesión
                </button>
            </div>
        </div>
    </header>


    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number" id="totalCitas">0</div>
            <div class="stat-label">Total de Citas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="citasPendientes">0</div>
            <div class="stat-label">Citas Pendientes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="citasConfirmadas">0</div>
            <div class="stat-label">Citas Confirmadas</div>
        </div>
        <div class="stat-card chart-card">
            <div class="chart-title">Porcentaje Completadas</div>
            <div class="chart-container">
                <svg viewBox="0 0 100 100" class="circular-chart">
                    <circle class="circle-bg" cx="50" cy="50" r="40"></circle>
                    <circle class="circle" cx="50" cy="50" r="40" 
                            stroke-dasharray="251.2" 
                            stroke-dashoffset="251.2" 
                            id="progressCircle"></circle>
                </svg>
                <div class="percentage-text" id="percentageText">0%</div>
            </div>
        </div>
    </div>

    <div class="management-section">
        <div class="section-header">
            <h2 class="section-title">Gestión de Citas</h2>
            <div class="header-actions">
                <select class="month-selector" id="monthSelector">
                    <option value="todos">Todos los meses</option>
                    <option value="0">Enero</option>
                    <option value="1">Febrero</option>
                    <option value="2">Marzo</option>
                    <option value="3">Abril</option>
                    <option value="4">Mayo</option>
                    <option value="5">Junio</option>
                    <option value="6">Julio</option>
                    <option value="7">Agosto</option>
                    <option value="8">Septiembre</option>
                    <option value="9">Octubre</option>
                    <option value="10">Noviembre</option>
                    <option value="11">Diciembre</option>
                </select>
                <button class="refresh-btn" onclick="cargarCitas()">
                     Actualizar
                </button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Quinceañera</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Fecha de la Cita</th>
                        <th>Hora</th>
                        <th>Paquete</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="citasTableBody">
                    <tr>
                        <td colspan="11" class="empty-state">
                            No hay citas registradas. Conecta con tu base de datos para cargar las citas.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <button onclick="cambiarPagina(-1)" id="prevBtn" disabled>← Anterior</button>
            <span class="page-info">Página <span id="currentPage">1</span> de <span id="totalPages">1</span></span>
            <button onclick="cambiarPagina(1)" id="nextBtn" disabled>Siguiente →</button>
        </div>
    </div>

    <script>
       
        function cargarCitas() {
            console.log('Cargando citas...');
      
        }

        function cambiarPagina(direccion) {
            console.log('Cambiando página:', direccion);
        }

        function cerrarSesion() {
            if(confirm('¿Estás seguro que deseas cerrar sesión?')) {
             
                window.location.href = 'login.html';
            }
        }

    </script>
</body>
</html>