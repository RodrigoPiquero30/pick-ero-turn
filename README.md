# Pick-ero Turn

Aplicación web para la gestión y reserva de citas previas, desarrollada bajo una arquitectura **MVC** con dos roles de usuario (**invitado** y **registrado**) y generación dinámica de franjas horarias en tiempo real. Desarrollada para la asignatura **Tecnologías Web** — Universidad de Valladolid.

## Funcionalidades principales

- **Gestión de usuarios:** Registro, inicio y cierre de sesión (logout mediante `POST`) con sesiones PHP y contraseñas cifradas (`password_hash`).
- **Reserva de citas en tiempo real:** Generación dinámica de franjas de 30 minutos (de 08:30 a 20:00, excluyendo fines de semana y horas pasadas).
- **Carga asíncrona:** Consulta de disponibilidad mediante **AJAX/JSON** sin recargar la página.
- **Control de citas:** Listado de reservas con filtros (futuras/pasadas), buscador por asunto y cancelación de citas.
- **Seguridad e integridad:** Sentencias preparadas (`mysqli_stmt_prepare`) frente a inyección SQL, protección contra XSS, doble validación cliente-servidor, control de concurrencia con claves únicas y triggers en MySQL, y aplicación de estándares HTTP (patrón PRG con código `303`).

## Stack tecnológico

- **Backend:** PHP, MySQL
- **Frontend:** HTML5, CSS3, Bootstrap, JavaScript, jQuery
- **Servidor:** Apache

## Estructura del repositorio

- `citas/` — Vistas de agenda, confirmación y gestión de citas
- `controladores/` — Lógica de negocio y endpoint JSON para franjas horarias
- `css/` — Estilos personalizados
- `inc/` — Componentes reutilizables (login y registro) y modelos de acceso a datos (usuarios y citas)
- `js/` — Validación en cliente y lógica dinámica
- `sql/` — Script de creación de la base de datos (`mi_agenda.sql`)
- `usuario/` — Vistas de autenticación (login, registro, logout)
- `index.php` — Punto de entrada de la aplicación
- `MEMORIA_TWEB_PF.pdf` — Documentación detallada del proyecto

---

## Arranque rápido

### 1. Requisitos previos

- Servidor local Apache con PHP y MySQL (por ejemplo, XAMPP).

### 2. Base de datos

Importa el archivo `sql/mi_agenda.sql` en tu gestor de MySQL (por ejemplo, phpMyAdmin) para crear la base de datos `mi_agenda`.

### 3. Configuración y ejecución

1. Coloca los archivos del repositorio en la carpeta pública de tu servidor local (por ejemplo, `htdocs/pick-ero-turn` en XAMPP).
2. Revisa las credenciales de conexión en `inc/inicializacion.php` (por defecto configurado para `localhost`, usuario `root` y sin contraseña).
3. Arranca Apache y MySQL y accede desde el navegador a `http://localhost/pick-ero-turn/`.

---

## Autor

**Rodrigo Piquero Esteban**
- GitHub: [RodrigoPiquero30](https://github.com/RodrigoPiquero30)
- LinkedIn: [rodrigo-piquero-esteban](https://www.linkedin.com/in/rodrigo-piquero-esteban)
