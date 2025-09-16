# 📚 Class Manager - Sistema de Gestión de Clases

Este proyecto es una aplicación desarrollada en **Laravel 8** con **MySQL**, **JWT** y **GraphQL**, que permite a los usuarios registrarse, autenticarse y administrar clases y calendarios según su rol.  

Incluye autenticación basada en tokens JWT, un esquema GraphQL con resolvers para clases y calendarios, validaciones robustas y protección de rutas según el rol del usuario.  

---

## ⚙️ Tecnologías utilizadas

- **Laravel 8.83.29** (Framework principal)
- **PHP 8.1**
- **MySQL** (Base de datos relacional)
- **JWT Authentication**:  
  - [`tymon/jwt-auth`](https://github.com/tymondesigns/jwt-auth)  
  - [`lcobucci/jwt`](https://github.com/lcobucci/jwt)
- **GraphQL**:  
  - [`nuwave/lighthouse`](https://lighthouse-php.com/)  
  - [`webonyx/graphql-php`](https://github.com/webonyx/graphql-php)  
  - [`laravel-graphql-playground`](https://github.com/mll-lab/laravel-graphql-playground)
- **CORS**: `fruitcake/laravel-cors`
- **Utilidades**: `fakerphp/faker`, `guzzlehttp/guzzle`, `nesbot/carbon`
- **Testing**: `phpunit/phpunit`, `mockery/mockery`

---

## 🗂️ Estructura principal

- **`/app`** → Modelos, controladores, resolvers y lógica de negocio.  
- **`/graphql`** → Definición de esquema GraphQL (`schema.graphql`).  
- **`/database/migrations`** → Migraciones para clases, calendarios y usuarios.  
- **`/routes/graphql.php`** → Definición de endpoints GraphQL.  
- **`/config/jwt.php`** → Configuración de JWT.  

---

## 🔑 Autenticación JWT

El sistema implementa autenticación con **JSON Web Tokens**:  

1. **Registro (`register`)** → Crea un usuario y devuelve un token.  
2. **Login (`login`)** → Autentica al usuario y devuelve un token.  
3. **Protección de rutas** → Solo accesibles con `Authorization: Bearer <token>`.  
4. **Refresh Token** → Permite renovar el token antes de expirar.  

---

## 🎭 Roles y permisos

Según el rol del usuario se definen los accesos:  

- **Admin** → CRUD completo sobre usuarios, clases y calendarios.  
- **Teacher** → CRUD solo sobre sus propias clases y calendarios.  
- **Student** → Solo lectura de clases y calendarios.  

---

## 📚 GraphQL

El esquema permite administrar **clases** y **calendarios**.  

### 🔍 Queries
- `classes` → Lista de todas las clases.  
- `class(id: ID!)` → Detalles de una clase específica.  
- `calendars` → Lista de calendarios.  

### ✏️ Mutations
- `createClass`, `updateClass`, `deleteClass`  
- `createCalendar`, `updateCalendar`, `deleteCalendar`  
- `register`, `login`  

> Incluye soporte para **GraphQL Playground** en `/graphql-playground`.  

---

## 🚀 Cómo ejecutar el proyecto en local

1. Clonar el repositorio:
   ```bash
   git clone git@github.com:Gonzalez-JuanSebastian/class-manager.git
   cd class-manager


Instalar dependencias:

composer install


Configurar variables de entorno:

cp .env.example .env
php artisan key:generate


Configurar base de datos MySQL en .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=class_manager
DB_USERNAME=root
DB_PASSWORD=


Ejecutar migraciones:

php artisan migrate


Generar clave JWT:

php artisan jwt:secret


Levantar servidor:

php artisan serve


La API estará disponible en:

REST: http://127.0.0.1:8000/api

GraphQL: http://127.0.0.1:8000/graphql

☁️ Infraestructura AWS

El sistema está diseñado para ser desplegado en AWS usando una arquitectura escalable:

┌──────────────┐   ┌──────────────┐   ┌──────────────┐
│  CloudFront  │◄─►│   Route 53   │◄─►│   S3 Bucket  │
│ (CDN Cache)  │   │ (DNS)        │   │ (Assets)     │
└──────────────┘   └──────────────┘   └──────────────┘
        ▲                   ▲                   ▲
        │                   │                   │
        ▼                   ▼                   ▼
┌───────────────────┐   ┌──────────────┐   ┌──────────────┐
│ Application LB    │   │   RDS MySQL  │   │ ElasticCache │
│ (Load Balancer)   │   │ (Database)   │   │ (Redis)      │
└───────────────────┘   └──────────────┘   └──────────────┘
        ▲
        │
        ▼
┌────────────────────────────────────────────┐
│ EC2 Auto Scaling Group                     │
│ (Instancias con Laravel y GraphQL)         │
└────────────────────────────────────────────┘

Servicios usados:

Route 53 → DNS

CloudFront → CDN y cache

Application Load Balancer → Balanceo de tráfico

EC2 Auto Scaling → Escalabilidad horizontal

RDS (MySQL) → Base de datos relacional

ElastiCache (Redis) → Cache de sesiones y queries

S3 → Almacenamiento de assets

✅ Pruebas

Se recomienda usar GraphQL Playground para probar Queries/Mutations.

Autenticación probada con JWT (login/register + refresh token).

Validaciones en migraciones y resolvers para asegurar integridad de datos.

Test unitarios y de integración con PHPUnit.
