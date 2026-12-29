# Pick-ero Turn — Sistema de Gestión de Cita Previa

Aplicación web para la gestión y reserva de citas previas, desarrollada bajo una arquitectura **MVC** con dos roles de usuario (invitado y registrado) y generación dinámica de franjas horarias en tiempo real.

## Características principales

- **Gestión de usuarios:** Registro, inicio y cierre de sesión (logout mediante `POST`) con sesiones PHP y contraseñas cifradas (`password_hash`).
- **Reserva de citas en tiempo real:** Generación dinámica de franjas de 30 minutos (de 08:30 a 20:00, excluyendo fines de semana y horas pasadas).
- **Carga asíncrona:** Consulta de disponibilidad mediante **AJAX/JSON** sin recargar la página.
- **Control de citas:** Listado de reservas con filtros (futuras/pasadas), buscador por asunto y cancelación de citas.
- **Seguridad e integridad:**
  - Sentencias preparadas (`mysqli_stmt_prepare`) para prevenir inyección SQL.
  - Protección frente a XSS y doble validación cliente-servidor.
  - Control de concurrencia mediante claves únicas y triggers en MySQL.
  - Aplicación de estándares HTTP (patrón PRG con código `303`).

## Tecnologías utilizadas

- **Backend:** PHP, MySQL
- **Frontend:** HTML5, CSS3, Bootstrap, JavaScript, jQuery
- **Servidor:** Apache

## Estructura del proyecto

```text
├── citas/          # Vistas de agenda, confirmación y gestión de citas
├── controladores/  # Lógica de negocio y endpoint JSON para franjas horarias
├── css/            # Estilos personalizados
├── inc/
│   ├── componentes/ # Formularios reutilizables (login y registro)
│   └── modelos/     # Acceso a datos (usuarios y citas)
├── js/             # Validación en cliente y lógica dinámica
├── sql/            # Script de creación de la base de datos (mi_agenda.sql)
├── usuario/        # Vistas de autenticación (login, registro, logout)
├── index.php       # Punto de entrada de la aplicación
└── MEMORIA_TWEB_PF.pdf # Documentación detallada del proyecto
