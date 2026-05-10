# Proyecto Intermodular 2
## Módulo B -CRUD Ciclos Formativos v1.0

## Autor
Carlos Gomis

## Fecha
08-05-2026
---

## Descripción

En este proyecto he desarrollado una parte del sistema que permite gestionar ciclos formativos mediante una aplicación web hecha con Laravel.

La aplicación permite crear, ver, modificar y eliminar ciclos formativos.
Además, también se pueden buscar y filtrar los resultados.

---

## Objetivos

El objetivo principal ha sido aplicar lo aprendido en Laravel para hacer un CRUD completo, trabajar con base de datos y validar datos correctamente.


---

## Tecnologias utilizadas

- PHP
- Laravel
- MySQL
- Docker (Laravel Sail)
- phpMyAdmin
- HTML

---

## Base de datos

Se ha creado una tabla llamada:

### `ciclos_formativos´

Campos:

- id
- nombre
- familia_profesional
- grado
- modalidad
- decreto_referencia
- activo
- created_at
- update_at

La tabla esta normalizada y cada campo guarda un único dato.

---

## Funcionalidades

### CRUD completo

- Crear ciclos formativos
- Listar ciclos formativos
- Editar ciclos formativos
- Eliminar ciclos formativos

---

### Validación

Se ha utilizado un Form Reuquest para validar los datos:

- Todos los campos son obligatorios
- Se controla la longitud máxima
- El campo activo es bool

---

### Búsqueda y filtrado

- Busqueda por texto
- FIltrado por activos o inactivos

---

### Paginación

- Los resultados se muestran paginados

---

### Seeders

Se han añadido datos de prueba reales para poder comprobar que todo funciona correctamente (búsqueda, filtros, etc...)

---

## Entorno de desarrollo

La aplicación se ha desarrollado en local utilizando Docker con Laravel Sail.

Este entorno incluye:

- Servidor web
- PHP
- MySQL
- phpMyAdmin

Este sistema es equivalente a un entorno LAMP.

---

## Servidor

La aplicación está pensada para poder desplegarse en un servidor en la nube (como AWS o cualquier hosting con PHP o MySQL)

En este caso no se ha realizado el despliegue real, pero la aplicación está preparada para ello.

---

Se han utilizado los siguiente elementos de Laravel:

- COntrolador: `CicloFormativoController´
- Modelo: `CicloFormativo´
- Migración de base de datos
- Seeder con datos de prueba
- Form Request para validación
- Vistas Blade (index, create, edit)
- Rutas con `Route::resource´

---

## Comentarios en el código

Se han añadido comentarios en las partes más importantes del código para explicar:

- La lógica del controlador
- La estructura de la base de datos
- La validación
- Las vistas

---

## Posibles mejoras

- Añadir diseño con Bootstrap
- Añadir sistema de usuarios
- Ampliar el proyecto a mas funcionalidades


