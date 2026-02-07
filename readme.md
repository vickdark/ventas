# Sistema de Gestión de Ventas e Inventario 🚀

Este proyecto es un sistema integral de punto de venta (POS) y gestión de inventario diseñado para centralizar las operaciones comerciales. Ofrece herramientas robustas para el control de stock, gestión de finanzas, fidelización de clientes y administración de personal.

## 📋 Características Principales

El sistema está dividido en módulos especializados para una gestión eficiente:

- **Dashboard Inteligente**: Resumen visual con KPIs dinámicos sobre el estado actual del negocio (Ventas del día, productos en stock, usuarios activos, etc.).
- **Notificaciones en Tiempo Real**: Sistema de alertas en la barra de navegación para productos con stock bajo o crítico.
- **Gestión de Inventario (Almacén)**: Control detallado de productos, categorías y existencias.
- **Sistema de Ventas**: Módulo optimizado para el registro de transacciones rápidas y seguras.
- **Compras y Proveedores**: Administración de adquisiciones y directorio completo de proveedores.
- **Caja y Arqueo**: Control diario de ingresos y egresos con cierres de caja (arqueos) para evitar descuadres.
- **Cuentas por Cobrar (CxC)**: Gestión de cartera y seguimiento de deudas de clientes.
- **Clientes y Fidelización**: Base de datos de clientes para estrategias de marketing y seguimiento.
- **Seguridad (RBAC)**: Gestión avanzada de usuarios y roles con permisos específicos para cada perfil.

## 🛠️ Tecnologías Utilizadas

- **Backend**: [PHP](https://www.php.net/) (Arquitectura modular).
- **Base de Datos**: [MySQL](https://www.mysql.com/) con **PDO** para conexiones seguras.
- **Frontend**: [Bootstrap](https://getbootstrap.com/), [AdminLTE](https://adminlte.io/) y CSS personalizado (Glassmorphism & KPI Cards).
- **Librerías Clave**:
  - `tecnickcom/tcpdf`: Para la generación de reportes y facturas en PDF.
  - `vlucas/phpdotenv`: Gestión segura de variables de entorno.
  - `DataTables`: Tablas interactivas y dinámicas.
  - `SweetAlert2`: Alertas y confirmaciones elegantes.

## 🚀 Instalación y Configuración

1. **Clonar el repositorio** o descargar archivos.
2. **Dependencias**:
   ```bash
   composer install
   ```
3. **Configuración de Base de Datos**:
   - Crear una base de datos MySQL.
   - Configurar el archivo `.env` en la raíz del proyecto con tus credenciales:
     ```env
     DB_HOST=localhost
     DB_USER=root
     DB_PASSWORD=
     DB_NAME=ventas
     APP_URL=http://localhost/ventas
     APP_TIMEZONE=America/Bogota
     ```
4. **Primeros Pasos (Opcional)**:
   - Para crear un usuario administrador por defecto, puedes ejecutar el script `generar_admin.php` desde tu navegador o terminal.
   - Credenciales por defecto generadas: `admin@admin.com` / `12345678`.
5. **Ejecución**:
   - Asegúrate de tener un servidor local como XAMPP, WAMP o Laragon activo.
   - Accede a través del navegador: `http://localhost/ventas`

## 📂 Estructura del Proyecto

- `app/`: Lógica central del sistema (Controladores, Configuración).
- `public/`: Archivos estáticos (JS, CSS, Imágenes).
- `layout/`: Plantillas de la interfaz de usuario.
- `ventas/`, `compras/`, `almacen/`, etc.: Vistas divididas por módulos.
- `vendor/`: Dependencias de terceros gestionadas por Composer.

---
*Desarrollado con ❤️ para la optimización de procesos comerciales.*
