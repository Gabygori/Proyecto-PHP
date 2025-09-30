<?php
require 'config.php';

$columns = ['no_emp', 'fecha_nacimiento', 'nombre', 'apellido', 'genero', 'fecha_ingreso'];
$columnsWhere = ['no_emp', 'nombre', 'apellido'];
$table = "empleados";

$id = "no_emp";

$campos = isset($_POST['campo']) ? $conn->real_escape_string($_POST['campo']) : null;

$where = '';
if ($campos !== null && !empty($campos)) {
    $where = "WHERE (";
    $cont = count($columnsWhere);
    for ($i = 0; $i < $cont; $i++) {
        if ($columnsWhere[$i] === 'no_emp') {
            $where .= "CAST(" . $columnsWhere[$i] . " AS CHAR) LIKE '%" . $campos . "%' OR ";
        } else {
            $where .= $columnsWhere[$i] . " LIKE '%" . $campos . "%' OR ";
        }
    }
    $where = substr_replace($where, "", -3);
    $where .= ")";
}

// limitar el numero de registros
$limit = isset($_POST['registros']) ? (int)$_POST['registros'] : 10;
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;

if (!$pagina) {
    $inicio = 0;
    $pagina = 1;
} else {
    $inicio = ($pagina - 1) * $limit;
}

$slimit = "LIMIT $inicio, $limit";

// Ordenar
$sOrder = "";
if (isset($_POST['orderCol'])) {
    $orderCol = (int)$_POST['orderCol'];
    $orderType = $_POST['orderType'] === 'asc' ? 'ASC' : 'DESC';

    if (isset($columns[$orderCol])) {
        $sOrder = "ORDER BY " . $columns[$orderCol] . " $orderType";
    }
}

$sql = "SELECT SQL_CALC_FOUND_ROWS " . implode(", ", $columns) . " FROM $table $where $sOrder $slimit";

$resultado = $conn->query($sql);

$num_rows = $resultado->num_rows;

// Consulta para total de registros filtrados

$sqlFiltro = "SELECT FOUND_ROWS()";
$resfiltro = $conn->query($sqlFiltro);
$row_filtro = $resfiltro->fetch_array();
$totalFiltro = (int)$row_filtro[0];    

$sqlTotal = "SELECT COUNT($id) FROM $table $where";
$resTotal = $conn->query($sqlTotal);
$row_total = $resTotal->fetch_array();
$totalRegistros = (int)$row_total[0];

$output = [];
$output['totalRegistros'] = $totalRegistros;
$output['totalFiltro'] = $totalFiltro;
$output['data'] = '';
$output['paginacion'] = '';


$output['data'] = '';
if ($num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $output['data'] .= '<tr>';
        $output['data'] .= '<td>' . htmlspecialchars($row['no_emp']) . '</td>';
        $output['data'] .= '<td>' . htmlspecialchars($row['fecha_nacimiento']) . '</td>';
        $output['data'] .= '<td>' . htmlspecialchars($row['nombre']) . '</td>';
        $output['data'] .= '<td>' . htmlspecialchars($row['apellido']) . '</td>';
        $output['data'] .= '<td>' . htmlspecialchars($row['genero']) . '</td>';
        $output['data'] .= '<td>' . htmlspecialchars($row['fecha_ingreso']) . '</td>';
        $output['data'] .= '<td><a class="btn btn-warning btn-sm" href="update.php?no_emp=' . urlencode($row['no_emp']) . '">Editar</a></td>';
        $output['data'] .= '<td><a class="btn btn-danger btn-sm" href="delete.php?no_emp=' . urlencode($row['no_emp']) . '">Eliminar</a></td>';
        $output['data'] .= '</tr>';
    }
} else {
    $output['data'] = '<tr><td colspan="8">No se encontraron registros</td></tr>';
}

if ($output['totalRegistros'] > 0) {
    $totalPaginas = ceil($output['totalRegistros'] / $limit);

    $output['paginacion'] .= '<nav>';
    $output['paginacion'] .= '<ul class="pagination">';

    $numeroInicio = 1;
    if (($pagina - 4) > 1) {
        $numeroInicio = $pagina - 4;
    }

    $numeroFin = $numeroInicio + 9;
    if ($numeroFin > $totalPaginas) {
        $numeroFin = $totalPaginas;
    }

    for ($i = $numeroInicio; $i <= $numeroFin; $i++) {
        if ($i == $pagina) {
            $output['paginacion'] .= '<li class="page-item active"><a class="page-link" href="#" onclick="getData(' . $i . ')">' . $i . '</a></li>';
        } else {
            $output['paginacion'] .= '<li class="page-item"><a class="page-link" href="#" onclick="nextPage(' . $i . ')">' . $i . '</a></li>';
        }
    }

    $output['paginacion'] .= '</ul>';
    $output['paginacion'] .= '</nav>';
}

echo json_encode($output, JSON_UNESCAPED_UNICODE);