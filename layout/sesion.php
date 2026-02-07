<?php

session_start();
if(isset($_SESSION['sesion_email'])){
    // echo "si existe sesion de ".$_SESSION['sesion_email'];
    $email_sesion = $_SESSION['sesion_email'];
    $sql = "SELECT us.id_usuario as id_usuario, us.nombres as nombres, us.email as email, us.id_rol as id_rol, rol.rol as rol 
                  FROM tb_usuarios as us INNER JOIN tb_roles as rol ON us.id_rol = rol.id_rol WHERE email='$email_sesion'";
    $query = $pdo->prepare($sql);
    $query->execute();
    $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
    foreach ($usuarios as $usuario){
        $id_usuario_sesion = $usuario['id_usuario'];
        $nombres_sesion = $usuario['nombres'];
        $rol_sesion = $usuario['rol'];
        $id_rol_sesion = $usuario['id_rol'];
    }

    // --- CARGAR TODOS LOS PERMISOS DEL ROL PARA EL MENÚ DINÁMICO ---
    $_SESSION['rol_id'] = $id_rol_sesion;
    if ($rol_sesion == 'ADMINISTRADOR') {
        // El administrador tiene acceso a todo, cargamos todos los permisos para el menú
        $sql_todos_p = "SELECT url FROM tb_permisos";
        $query_todos_p = $pdo->prepare($sql_todos_p);
        $query_todos_p->execute();
        $_SESSION['permisos'] = $query_todos_p->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $sql_permisos = "SELECT p.url FROM tb_permisos p 
                         INNER JOIN tb_rol_permisos rp ON p.ID = rp.permiso_id 
                         WHERE rp.rol_id = :rol_id";
        $query_permisos = $pdo->prepare($sql_permisos);
        $query_permisos->execute(['rol_id' => $id_rol_sesion]);
        $_SESSION['permisos'] = $query_permisos->fetchAll(PDO::FETCH_COLUMN);
    }

    // --- VALIDACIÓN DE PERMISOS ---
    $current_url = $_SERVER['PHP_SELF'];
    // 1. Consultar si la ruta actual está restringida en la tabla de permisos
    $url_permiso = rtrim(str_replace('/ventas', '', $current_url), '/');
    if ($url_permiso == '') $url_permiso = '/';
    $sql_p = "SELECT * FROM tb_permisos WHERE url = :url";
    $query_p = $pdo->prepare($sql_p);
    $query_p->execute(['url' => $url_permiso]);
    $permiso = $query_p->fetch(PDO::FETCH_ASSOC);

    // 2. Si la ruta existe y el usuario no es ADMINISTRADOR, verificar si tiene el permiso asignado
    if($permiso && ($rol_sesion != 'ADMINISTRADOR')){
        $id_permiso = $permiso['ID'];
        $sql_rp = "SELECT * FROM tb_rol_permisos WHERE rol_id = :rol_id AND permiso_id = :permiso_id";
        $query_rp = $pdo->prepare($sql_rp);
        $query_rp->execute([
            'rol_id' => $id_rol_sesion,
            'permiso_id' => $id_permiso
        ]);
        $res_rp = $query_rp->fetch(PDO::FETCH_ASSOC);
        
        if(!$res_rp){
            // Si no tiene el permiso, redirigir al dashboard con un mensaje de error (vía sesión)
            $_SESSION['mensaje'] = "Acceso Restringido: No tienes los permisos necesarios para acceder a este módulo.";
            $_SESSION['icono'] = "error";
            session_write_close();
            header('Location: '.rtrim($URL, '/').'/index.php');
            exit;
        }
    }
}else{
    // echo "no existe sesion";
    session_write_close();
    header('Location: '.rtrim($URL, '/').'/login');
    exit;
}

// Automatic cash register closing check
include(__DIR__ . '/../app/controllers/arqueo/verificar_cierre_automatico.php');
