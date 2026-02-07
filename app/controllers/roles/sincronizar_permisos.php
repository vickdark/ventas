<?php
include('../../config.php');

// Definir carpetas a EXCLUIR del escaneo (System folders)
$carpetas_ignorar = [
    'vendor',
    'public',
    'layout',
    'banner',
    'uploads',
    '.git',
    '.vscode',
    'app',
    'docs',
    'tmp',
    '.idea',
    'node_modules',
    'roles_',
];

$root_path = realpath(__DIR__ . '/../../../'); // Raíz del proyecto
$nuevos_permisos = 0;
$actualizados = 0;

try {
    // 0. LIMPIEZA PROACTIVA: Eliminar de la BD lo que esté en la lista de ignorados
    foreach ($carpetas_ignorar as $ignorado) {
        $patron = '/' . $ignorado . '%';
        
        // Obtener IDs para limpiar tb_rol_permisos antes
        $stmt_ids = $pdo->prepare("SELECT ID FROM tb_permisos WHERE url LIKE :patron");
        $stmt_ids->execute(['patron' => $patron]);
        $ids_borrar = $stmt_ids->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($ids_borrar)) {
            $in_query = implode(',', array_fill(0, count($ids_borrar), '?'));
            
            // Limpiar relaciones
            $del_rel = $pdo->prepare("DELETE FROM tb_rol_permisos WHERE permiso_id IN ($in_query)");
            $del_rel->execute($ids_borrar);
            
            // Limpiar permisos
            $del_p = $pdo->prepare("DELETE FROM tb_permisos WHERE ID IN ($in_query)");
            $del_p->execute($ids_borrar);
            
            $actualizados += count($ids_borrar);
        }
    }

    // Escaner Recursivo Universal
    $dir_iterator = new RecursiveDirectoryIterator($root_path, RecursiveDirectoryIterator::SKIP_DOTS);
    $iterator = new RecursiveIteratorIterator($dir_iterator, RecursiveIteratorIterator::SELF_FIRST);

    foreach ($iterator as $file) {
        $ruta_completa = $file->getPathname();
        $ruta_relativa = str_replace($root_path, '', $ruta_completa);
        $ruta_relativa = str_replace('\\', '/', $ruta_relativa);
        
        if ($ruta_relativa === '') $ruta_relativa = '/';
        if ($ruta_relativa[0] !== '/') $ruta_relativa = '/' . $ruta_relativa;

        // 1. Filtro de Carpetas Ignoradas
        $ignorar = false;
        foreach ($carpetas_ignorar as $ignorado) {
            if (strpos($ruta_relativa, '/' . $ignorado . '/') !== false || strpos($ruta_relativa, '/' . $ignorado) === 0) {
                $ignorar = true;
                break;
            }
        }
        if ($ignorar) continue;

        // 2. Filtro de Archivos en la Raíz (Solo permitir index.php)
        $partes_ruta = explode('/', trim($ruta_relativa, '/'));
        $es_archivo_php = ($file->isFile() && $file->getExtension() === 'php');

        if (count($partes_ruta) === 1 && $es_archivo_php) {
            if ($partes_ruta[0] !== 'index.php') {
                $stmt_get = $pdo->prepare("SELECT ID FROM tb_permisos WHERE url = :url");
                $stmt_get->bindParam(':url', $ruta_relativa);
                $stmt_get->execute();
                $permiso_id = $stmt_get->fetchColumn();

                if ($permiso_id) {
                    $del_rel = $pdo->prepare("DELETE FROM tb_rol_permisos WHERE permiso_id = :id");
                    $del_rel->bindParam(':id', $permiso_id);
                    $del_rel->execute();

                    $del_p = $pdo->prepare("DELETE FROM tb_permisos WHERE ID = :id");
                    $del_p->bindParam(':id', $permiso_id);
                    $del_p->execute();
                    $actualizados++;
                }
                continue;
            }
        }

        // 3. Procesar Entrada
        if ($es_archivo_php) {
            procesarEntrada($ruta_relativa, $pdo, $nuevos_permisos);
        }
        
        if ($file->isDir()) {
            $ruta_dir = rtrim($ruta_relativa, '/') . '/';
            procesarEntrada($ruta_dir, $pdo, $nuevos_permisos);
        }
    }

    session_start();
    $msg = "Sincronización completa.";
    if ($nuevos_permisos > 0) $msg .= " Se registraron $nuevos_permisos nuevas rutas.";
    if ($actualizados > 0) $msg .= " Se eliminaron $actualizados rutas no autorizadas.";
    
    $_SESSION['mensaje'] = $msg;
    $_SESSION['icono'] = "success";

} catch (Exception $e) {
    session_start();
    $_SESSION['mensaje'] = "Error crítico: " . $e->getMessage();
    $_SESSION['icono'] = "error";
}

header('Location: ../../../roles/index.php');

function procesarEntrada($url_db, $pdo, &$nuevos_permisos) {
    $partes = explode('/', trim($url_db, '/'));
    
    if (empty($partes[0])) {
        $nombre_amigable = "General - Home";
        $categoria = "General";
    } else {
        $categoria = ucfirst($partes[0]);
        $es_directorio = (substr($url_db, -1) === '/');
        
        if ($es_directorio) {
            $nombre_amigable = "$categoria - Acceso Principal";
        } else {
            $archivo = str_replace('.php', '', end($partes));
            $nombre_amigable = "$categoria - " . ucfirst($archivo);
        }
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_permisos WHERE url = :url");
    $stmt->bindParam(':url', $url_db);
    $stmt->execute();
    
    if ($stmt->fetchColumn() == 0) {
        $ins = $pdo->prepare("INSERT INTO tb_permisos (nombre, url, categoria) VALUES (:nombre, :url, :categoria)");
        $ins->bindParam(':nombre', $nombre_amigable);
        $ins->bindParam(':url', $url_db);
        $ins->bindParam(':categoria', $categoria);
        $ins->execute();
        $nuevos_permisos++;
    }
}
?>
