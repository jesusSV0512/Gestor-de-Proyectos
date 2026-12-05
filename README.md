<div align="center">

# 🗂️ GESTOR DE PROYECTOS
### TecnoSoluciones S.A.

**Sistema web para administrar clientes, usuarios y proyectos, con seguimiento de estados y generación de reportes PDF.**

![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Base_de_datos-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![MVC](https://img.shields.io/badge/Arquitectura-MVC-0A7B83?style=for-the-badge)
![mPDF](https://img.shields.io/badge/Reportes-mPDF-2563EB?style=for-the-badge)

</div>

---

## 📌 Descripción general

**Gestor de Proyectos – TecnoSoluciones S.A.** es una aplicación web desarrollada en PHP que permite organizar y administrar información relacionada con los proyectos de una empresa. El sistema permite registrar clientes y usuarios, asignar personal a proyectos, actualizar su información y realizar seguimiento mediante diferentes estados.

La aplicación utiliza **MySQL** para almacenar los datos, **PDO** para la conexión con la base de datos y la librería **mPDF** para generar reportes en formato PDF. El acceso al panel se encuentra protegido mediante sesiones.

## ✨ Funcionalidades principales

| Módulo | Descripción |
|---|---|
| 🔐 Inicio de sesión | Acceso al sistema mediante autenticación y sesión de usuario |
| 👥 Usuarios | Registro, consulta y actualización de usuarios y sus roles |
| 🏢 Clientes | Registro, listado, edición y eliminación de clientes |
| 📁 Proyectos | Registro, listado, actualización y eliminación de proyectos |
| 🧑‍💻 Asignación de personal | Asociación de un usuario responsable a cada proyecto |
| 📊 Seguimiento | Control de estados: planificación, en progreso, en pausa, completado y cancelado |
| 📄 Reportes PDF | Generación de un reporte de proyectos con estadísticas por estado mediante mPDF |

### Roles definidos en la base de datos

- **Administrador**
- **Gestor de Proyectos**
- **Trabajador**

> Los roles están definidos en la tabla `usuarios`. Los permisos concretos que puede ejecutar cada rol dependen de las validaciones implementadas en la aplicación.

## 🖥️ Vista previa

El archivo ZIP proporcionado no incluye capturas de pantalla independientes de la interfaz. Para mantener la documentación fiel al proyecto, agrega capturas reales tomadas desde la aplicación en `docs/images/`.

| Inicio de sesión | Panel principal |
|:---:|:---:|
| `docs/images/login.png` | `docs/images/dashboard.png` |

| Gestión de clientes | Gestión de proyectos |
|:---:|:---:|
| `docs/images/clientes.png` | `docs/images/proyectos.png` |

Cuando incorpores las capturas, puedes reemplazar cada ruta de texto por imágenes Markdown, por ejemplo:

```markdown
![Panel principal](docs/images/dashboard.png)
```

## 🧰 Tecnologías utilizadas

- **PHP:** procesamiento del lado del servidor.
- **MySQL:** sistema gestor de base de datos relacional.
- **PDO:** conexión y ejecución de consultas a la base de datos.
- **HTML y CSS:** estructura y presentación de las vistas.
- **JavaScript:** comportamiento del lado del cliente (`views/js/script.js`).
- **Composer:** administración de dependencias PHP.
- **mPDF:** generación de documentos PDF.
- **Apache / XAMPP:** entorno local recomendado para ejecutar el proyecto.

## 🏗️ Arquitectura del sistema

El proyecto separa responsabilidades mediante una organización basada en el patrón **Modelo–Vista–Controlador (MVC)**:

```mermaid
flowchart TD
    U[Usuario] --> V[Views]
    V --> C[Controllers]
    C --> M[Models]
    M --> P[PDO]
    P --> DB[(MySQL - tecnosoluciones)]
    C --> R[ReporteController]
    R --> PDF[mPDF]
    PDF --> DOC[Reporte PDF]
```

- **Models:** contienen las operaciones relacionadas con los datos.
- **Views:** presentan las interfaces del sistema.
- **Controllers:** reciben las acciones y coordinan el procesamiento.
- **config:** contiene la configuración de conexión a la base de datos.

## 📂 Estructura del proyecto

```text
Gestor-de-Proyectos/
│
├── DataBase/
│   └── TecnoSoluciones S.A. DB.sql
│
├── config/
│   └── conexion.php
│
├── controllers/
│   ├── ClienteController.php
│   ├── LoginController.php
│   ├── ProyectoController.php
│   ├── ReporteController.php
│   └── UsuarioController.php
│
├── models/
│   ├── Cliente.php
│   ├── Proyecto.php
│   └── Usuario.php
│
├── views/
│   ├── dashboard.php
│   ├── js/
│   │   └── script.js
│   ├── login.php
│   └── reporte_pdf.php
│
├── vendor/                 # Dependencias instaladas con Composer
├── tmp_pdf/                # Directorio temporal de mPDF
├── composer.json
├── composer.lock
├── index.php
└── README.md
```

## 🗄️ Base de datos

El script de creación se encuentra en:

`DataBase/TecnoSoluciones S.A. DB.sql`

La base de datos se llama **tecnosoluciones** y define tres tablas principales:

| Tabla | Propósito |
|---|---|
| `usuarios` | Almacena los datos de acceso, nombres y roles de los usuarios |
| `clientes` | Almacena la información de los clientes |
| `proyectos` | Registra los proyectos, fechas, estado, cliente y personal asignado |

### Relaciones entre tablas

```mermaid
erDiagram
    CLIENTES ||--o{ PROYECTOS : tiene
    USUARIOS ||--o{ PROYECTOS : tiene_asignado

    CLIENTES {
        int id_cliente PK
        string razon_social
        string dni
        string telefono
        string correo
        string direccion
    }

    USUARIOS {
        int id_usuario PK
        string correo
        string password
        string nombre
        string apellidos
        string rol
    }

    PROYECTOS {
        int id_proyecto PK
        string nombre_proyecto
        string descripcion
        date fecha_inicio
        date fecha_fin_estimada
        string estado
        int id_cliente FK
        int id_personal_asignado FK
    }
```

### Estados de los proyectos

- `PLANIFICACION`
- `EN_PROGRESO`
- `EN_PAUSA`
- `COMPLETADO`
- `CANCELADO`

## ⚙️ Instalación y ejecución

### Requisitos previos

- XAMPP (Apache, PHP y MySQL) o un entorno equivalente.
- PHP compatible con la versión de mPDF instalada.
- Composer.
- Navegador web moderno.

### 1. Descargar el proyecto

Clona el repositorio o descarga el ZIP y coloca la carpeta dentro de `htdocs` de XAMPP.

```bash
git clone URL_DEL_REPOSITORIO
```

### 2. Iniciar Apache y MySQL

Abre el panel de XAMPP e inicia los servicios **Apache** y **MySQL**.

### 3. Crear la base de datos

1. Ingresa a `http://localhost/phpmyadmin`.
2. Selecciona la opción **Importar**.
3. Carga el archivo `DataBase/TecnoSoluciones S.A. DB.sql`.
4. Ejecuta la importación.

El script crea la base de datos `tecnosoluciones`, sus tablas y registros de ejemplo.

### 4. Configurar la conexión

Edita `config/conexion.php` y adapta los valores a tu entorno local:

```php
$host = "localhost";
$db = "tecnosoluciones";
$user = "TU_USUARIO_MYSQL";
$pass = "TU_CONTRASEÑA_MYSQL";
```

No publiques contraseñas reales ni credenciales privadas en el repositorio.

### 5. Instalar dependencias

El proyecto utiliza mPDF, declarado en `composer.json`. Desde la carpeta raíz ejecuta:

```bash
composer install
```

Si el proyecto ya incluye la carpeta `vendor`, verifica que las dependencias estén completas y sean compatibles con tu versión de PHP.

### 6. Ejecutar la aplicación

Abre el navegador y visita la ruta correspondiente al nombre de la carpeta del proyecto:

```text
http://localhost/Gestor-de-Proyectos-main/
```

El archivo `index.php` inicia la sesión y dirige al usuario al panel si existe una sesión activa; de lo contrario, muestra el inicio de sesión.

## 📄 Generación de reportes

El controlador `ReporteController.php` utiliza **mPDF** para generar un documento PDF con el listado de proyectos y un resumen estadístico de sus estados. La plantilla del documento se encuentra en `views/reporte_pdf.php`.

El reporte se prepara en formato A4 y se muestra en el navegador.

## 🔒 Consideraciones de seguridad

Antes de utilizar el sistema en un entorno real:

- Cambia las credenciales de conexión de ejemplo y mantenlas fuera del repositorio.
- Revisa las cuentas de prueba incluidas en el script SQL.
- Utiliza contraseñas seguras y almacenamiento mediante hash.
- Mantén protegidas las rutas internas y valida los permisos según el rol.
- Evita mostrar errores técnicos o datos sensibles en producción.
- Considera utilizar consultas preparadas y validación de entradas en todas las operaciones.

## 🚀 Posibles mejoras

- Añadir capturas reales de cada módulo.
- Incorporar filtros y búsqueda avanzada de proyectos.
- Añadir pruebas automatizadas.
- Mejorar la gestión de permisos por rol.
- Incorporar exportación de reportes adicionales.
- Centralizar las credenciales mediante variables de entorno.

## 👨‍💻 Autoría

**Proyecto:** Gestor de Proyectos – TecnoSoluciones S.A.

Completa esta sección con el nombre del autor o los integrantes del equipo, curso y enlaces correspondientes.

---

<div align="center">

**Gestor de Proyectos · TecnoSoluciones S.A.**

</div>
