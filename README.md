# Sistema de Gestión de Proyectos

Aplicación web desarrollada en PHP para la gestión de proyectos, tareas y comentarios de equipo, con autenticación de usuarios y arquitectura MVC.

 **Demo en vivo:** [https://arnolddev.freedev.app/sistema-proyectos/](https://arnolddev.freedev.app/sistema-proyectos/)

---

##  Funcionalidades

- **Autenticación de usuarios**: registro, inicio de sesión y cierre de sesión con manejo seguro de sesiones.
- **Gestión de proyectos**: crear, listar y editar proyectos.
- **Gestión de tareas**: crear, listar y editar tareas asociadas a proyectos.
- **Comentarios**: crear, listar y editar comentarios sobre tareas/proyectos.
- **Dashboard**: panel principal con vista general del sistema.
- **Control de acceso**: verificación de sesión activa (`session_check.php`) para proteger rutas privadas.

---

##  Tecnologías utilizadas

- **PHP** (arquitectura MVC: Models, Controllers, Views)
- **MySQL** como base de datos
- **CSS** personalizado (estilos propios para login, registro y vistas generales)
- **Apache** (vía XAMPP en entorno local)

---

##  Estructura del proyecto


sistema-proyectos/
├── auth/            # Login, registro y logout
├── config/          # Configuración de base de datos y sesión (no incluido por seguridad)
├── controllers/      # Lógica de negocio (Proyectos, Tareas, Comentarios, Usuarios)
├── models/           # Acceso a datos (Proyectos, Tareas, Comentarios, Usuarios)
├── views/             # Vistas organizadas por módulo
├── includes/          # Funciones auxiliares y control de sesión
├── css/                # Hojas de estilo
├── dashboard/          # Panel principal
└── index.php
```

---

## ⚙️ Instalación local

1. Clona el repositorio dentro de tu carpeta `htdocs` (si usas XAMPP):
   bash
   git clone https://github.com/tu-usuario/sistema-proyectos.git
   ```

2. Crea el archivo `.env` en la raíz del proyecto (usa `.env.example` como guía) con tus credenciales de base de datos.

3. Crea la base de datos en MySQL/phpMyAdmin e importa el archivo `.sql` correspondiente (si aplica).

4. Configura `config/database.php` con los datos de conexión.

5. Levanta Apache y MySQL desde XAMPP y accede a:
   
   http://localhost/sistema-proyectos/
   

---

## 🔒 Seguridad

Las credenciales de base de datos y variables sensibles se manejan mediante un archivo `.env`, el cual **no se incluye en el repositorio** por motivos de seguridad. Consulta `.env.example` para conocer las variables necesarias.

---

## 📌 Estado del proyecto

Proyecto desplegado y funcional en InfinityFree como parte de mi portafolio de desarrollo web.

---

## 👤 Autor

Desarrollado por Arnoldo Juarez