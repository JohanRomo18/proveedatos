# ERP Proveedatos - Sistema de Gestión de Empleados

Un sistema completo de gestión de empleados desarrollado con AngularJS (frontend) y PHP (backend) con base de datos MySQL.

## 🚀 Características

### 📊 Dashboard Principal
- **Estadísticas en tiempo real**: Total de empleados, provincias, distribución de jornada
- **Métricas de sueldos**: Promedio, máximo, mínimo y total de nómina
- **Distribución por departamentos**: Visualización con barras de progreso
- **Empleados recientes**: Lista de los últimos empleados registrados

### 👥 Gestión de Empleados
- **CRUD completo**: Crear, leer, actualizar y eliminar empleados
- **Datos personales**: Información básica, contacto, provincia de residencia
- **Datos laborales**: Cargo, departamento, sueldo, jornada, provincia de trabajo
- **Validación de cédulas**: Validación automática de cédulas ecuatorianas

### 📈 Reportes
- **Reporte general**: Todos los datos de empleados en una tabla
- **Ordenamiento**: Click en encabezados para ordenar ascendente/descendente
- **Filtrado**: Búsqueda en tiempo real
- **Exportación**: Optimizado para impresión

### 🎨 Interfaz
- **Sidebar moderna**: Navegación lateral responsiva y colapsable
- **Design limpio**: Interfaz moderna con Bootstrap 4
- **Responsive**: Adaptado para desktop y móviles
- **UX intuitiva**: Navegación fluida sin recargas (SPA)

## 🛠️ Stack Tecnológico

### Frontend
- **AngularJS 1.8.2**: Framework principal
- **Bootstrap 4**: Framework CSS
- **Font Awesome 5**: Iconos
- **Inter Font**: Tipografía moderna

### Backend
- **PHP 7+**: Lenguaje del servidor
- **MySQL**: Base de datos relacional
- **API REST**: Comunicación JSON
- **PDO**: Conexión segura a BD

## 📋 Requisitos

### Servidor
- PHP 7.0 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)


## 📁 Estructura del Proyecto

```
proveedatos-empleados/
├── 📁 backend/
│   ├── 📁 config/
│   │   └── Database.php
│   ├── 📁 controllers/
│   │   ├── DashboardController.php
│   │   ├── EmpleadoController.php
│   │   └── ProvinciaController.php
│   ├── 📁 models/
│   │   ├── Empleado.php
│   │   └── Provincia.php
│   └── api.php
├── 📁 frontend/
│   ├── 📁 app/
│   │   └── app.js
│   ├── 📁 assets/
│   │   └── css/
│   │       └── style.css
│   └── 📁 views/
│       ├── dashboard.html
│       ├── form.html
│       ├── list.html
│       └── report.html
├── index.html
├── init.sql
└── README.md
```

## 🔧 Configuración

### Base de Datos
El archivo `init.sql` contiene:
- Estructura de tablas
- 24 provincias del Ecuador
- 10 empleados de ejemplo
- Datos laborales de prueba

### API Endpoints

| Método | Endpoint | Descripción |
|--------|-----------|-------------|
| GET | `/api.php?action=dashboard` | Estadísticas del dashboard |
| GET | `/api.php?action=employees` | Lista de empleados |
| GET | `/api.php?action=employees&id=X` | Empleado específico |
| POST | `/api.php?action=employees` | Crear empleado |
| PUT | `/api.php?action=employees` | Actualizar empleado |
| DELETE | `/api.php?action=employees` | Eliminar empleado |
| GET | `/api.php?action=provinces` | Lista de provincias |

## 🎯 Uso del Sistema

### 1. Dashboard (Página Principal)
- Vista general con estadísticas
- Acceso rápido a todas las secciones
- Datos actualizados en tiempo real

### 2. Directorio de Empleados
- Lista completa de empleados
- Búsqueda y filtrado
- Acciones rápidas (editar/eliminar)

### 3. Agregar Empleado
- Formulario completo con validaciones
- Datos personales y laborales
- Selección de provincias

### 4. Reportes
- Vista tabular completa
- Ordenamiento por columnas
- Exportación para impresión

