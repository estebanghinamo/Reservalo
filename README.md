# ✂️ ReservaloApp - Sistema de Gestión para Peluquerías

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter_4-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![Google Calendar API](https://img.shields.io/badge/Google_Calendar_API-4285F4?style=for-the-badge&logo=google-calendar&logoColor=white)

ReservaloApp es una aplicación web full-stack diseñada para facilitar y automatizar la gestión de reservas de turnos en peluquerías. Ofrece una interfaz intuitiva tanto para los clientes como para la administración del negocio.

## ✨ Características Principales

### 👤 Perfil Cliente
* **Autenticación:** Registro tradicional y acceso integrado mediante inicio de sesión con Google.
* **Gestión de Turnos:** Visualización de servicios (precio y duración) y calendario dinámico para reservar horarios disponibles.
* **Integración con Google Calendar (API):** Al confirmar una reserva, el sistema interactúa con la API de Google para crear automáticamente un evento en el calendario del usuario. Incluye recordatorios automáticos por correo electrónico (24 horas antes) y notificaciones emergentes (10 minutos antes).

### 🛠️ Perfil Administrador (Panel AdminLTE)
* **Gestión de Servicios (CRUD):** Creación, modificación y eliminación de los servicios ofrecidos.
* **Gestión de Clientes:** Listado y búsqueda de clientes activos mediante DNI.
* **Dashboard Estadístico:** Gráficos (tortas y barras) que analizan la cantidad de clientes, facturación mensual, servicios más solicitados y días de mayor demanda.

## 💻 Tecnologías Utilizadas

* **Backend:** PHP, Framework CodeIgniter 4.
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap, plantilla AdminLTE para el panel de control.
* **Base de Datos:** MySQL.
* **APIs & Librerías:** Google Calendar API (OAuth 2.0).

## 👨‍💻 Autor

**Esteban Ghinamo**
* Portfolio / Contacto: estebaninformaticaghinamo@gmail.com || esteban.ghinamo@gmail.com
