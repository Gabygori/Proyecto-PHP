<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Almacen</title>
    <link rel="stylesheet" href="./styles/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container py-4">
        <h2 class="mb-2">Empleados</h2>
        <h3 class="mb-4">Gabriel Osbando</h3>
        <form class="row g-3 align-items-center justify-content-center mb-3">
            <div class="col-auto">
                <label for="num_registros" class="form-label">Mostrar:</label>
            </div>
            <div class="col-auto">
                <select name="num_registros" id="num_registros" class="form-select">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="col-auto">
                <label for="campo" class="form-label">Buscar:</label>
            </div>
            <div class="col-auto">
                <input type="text" name="campo" id="campo" class="form-control" required>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="sort asc" data-column="no_emp">no_emp</th>
                        <th class="sort asc" data-column="fecha_nacimiento">fecha_nacimiento</th>
                        <th class="sort asc" data-column="nombre">nombre</th>
                        <th class="sort asc" data-column="apellido">apellido</th>
                        <th class="sort asc" data-column="genero">genero</th>
                        <th class="sort asc" data-column="fecha_ingreso">fecha_ingreso</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody id="content"></tbody>
            </table>
        </div>

        <div class="row align-items-center mt-3">
            <div class="col-md-6">
                <label id="lbl-total" class="form-label"></label>
            </div>
            <div class="col-md-6 text-end" id="nav-paginacion"></div>

            <input type="hidden" id="pagina" value="1">
            <input type="hidden" id="OrderCol" value="0">
            <input type="hidden" id="pagoderType" value="asc">
        </div>
    </div>

    <script>
        getData();

        document.getElementById('campo').addEventListener('keyup', function(){ 
            getData();
        }, false);
        document.getElementById('num_registros').addEventListener('change', function(){ 
            getData();
        }, false);

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
        });

        function getData(){
            let input = document.getElementById('campo').value;
            let content = document.getElementById('content');
            let num_registros = document.getElementById('num_registros').value;
            let pagina = document.getElementById('pagina').value;
            let orderCol = document.getElementById('OrderCol').value;
            let orderType = document.getElementById('pagoderType').value;

            if (pagina == null) {
                pagina = 1;
            }

            let url = 'load.php';
            let formData = new FormData();
            formData.append('campo', input);
            formData.append('registros', num_registros);
            formData.append('pagina', pagina);
            formData.append('orderCol', orderCol);
            formData.append('orderType', orderType);

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                content.innerHTML = data.data;
                document.getElementById('lbl-total').innerHTML = 'Mostrando ' + data.totalFiltro + ' de ' + data.totalRegistros + ' registros';
                document.getElementById('nav-paginacion').innerHTML = data.paginacion;
            })
            .catch(err => {
                content.innerHTML = '<tr><td colspan="8">Error al cargar datos.</td></tr>';
                console.log('Error:', err);
            });
        }
        function nextPage(pagina) {
            document.getElementById('pagina').value = pagina;
            getData();
        }

        let columnas = document.getElementsByClassName('sort');
        let tamanio = columnas.length;
        for (let i = 0; i < tamanio; i++) {
            columnas[i].addEventListener('click', ordenar );
        }

        function ordenar(e) {
            let elemento = e.target;
            document.getElementById('OrderCol').value = e.target.cellIndex;

            if (elemento.classList.contains('asc')) {
                document.getElementById('pagoderType').value = 'asc';
                elemento.classList.remove('asc');
                elemento.classList.add('desc');
            } else {
                document.getElementById('pagoderType').value = 'desc';
                elemento.classList.remove('desc');
                elemento.classList.add('asc');
            }

            getData();
        }
    </script>
</body>
</html>