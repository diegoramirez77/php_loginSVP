# Sistema de Visualización para Producción (SVP) - Módulo de Autenticación

Este repositorio contiene la implementación del servicio web de autenticación de usuarios para el proyecto **SVP** (Sistema de Visualización para Producción), desarrollado en el marco de la formación del SENA.

---

## 🚀 Características

* **Registro de Usuarios (`signup.php`):** Captura de cédula, nombre completo, cargo y contraseña con validaciones en servidor y encriptación mediante `password_hash`.
* **Inicio de Sesión (`login.php`):** Validación de credenciales contra la base de datos `svp` usando `password_verify` y manejo de control de errores.
* **Control de Sesiones (`index.php` / `logout.php`):** Gestión de variables de sesión (`$_SESSION`) para proteger el acceso y permitir el cierre seguro de sesión.
* **Recuperación de Contraseña (`forgot_password.php` / `reset_password.php`):** Módulo de restablecimiento mediante tokens de seguridad temporales.
* **Diseño e Interfaz:** Hojas de estilo independientes organizadas dentro de la arquitectura del proyecto (`assets/css/`).

---

## 📁 Estructura del Proyecto

```text
php_loginSVP/
│
├── assets/
│   ├── css/
│   │   ├── login.css
│   │   └── registro.css
│   └── img/
│       └── logo.png
│
├── partials/
│   └── (Componentes reutilizables)
│
├── database.php
├── forgot_password.php
├── index.php
├── login.php
├── logout.php
├── reset_password.php
└── signup.php