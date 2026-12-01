# Saboria — Recetario colaborativo

## Descripción

Saboria es una aplicación web de recetas que permite consultar, buscar, filtrar y gestionar recetas de cocina.

El objetivo del proyecto es desarrollar una aplicación web dinámica que facilite la organización y consulta de recetas mediante una interfaz sencilla, clara y adaptable a diferentes dispositivos.

## Tecnologías utilizadas

- **HTML5:** estructura de las páginas.
- **CSS3:** diseño y presentación visual.
- **Bootstrap 5:** componentes y adaptación responsive.
- **JavaScript:** interactividad y validaciones en el navegador.
- **PHP:** lógica del servidor.
- **PDO:** conexión y comunicación con la base de datos.
- **MariaDB:** almacenamiento de la información.
- **XAMPP:** entorno de desarrollo local.
- **Git y GitHub:** control de versiones y trabajo colaborativo.

## Funcionalidades

- Visualización de recetas.
- Consulta del detalle de cada receta.
- Búsqueda de recetas por nombre.
- Filtrado de recetas por categoría.
- Creación de nuevas recetas.
- Edición de recetas existentes.
- Eliminación de recetas.
- Validación de formularios.
- Diseño adaptable a diferentes tamaños de pantalla.
- Tema visual claro y oscuro.

## Estructura del proyecto
```text
Recetario-colaborativo/
│
├── index.php
├── config.php
├── README.md
├── .gitignore
│
├── audio/
│   └── audio_pagina.mp3
│
├── video/
│   └── saboria.mp4
│
├── css/
│   ├── styles.css
│   ├── responsive.css
│   └── tema-oscuro.css
│
├── js/
│   ├── app.js
│   └── cookies.js
│
├── includes/
│   ├── conexion.php
│   ├── footer.php
│   ├── funciones.php
│   └── header.php
│
├── pages/
│   ├── crear_receta.php
│   ├── detalle_receta.php
│   ├── editar_receta.php
│   ├── eliminar_receta.php
│   └── receta.php
│
├── img/
│   ├── gif/
│   │   └── giftsarten.gif
│   │
│   └── logos/
│       └── logo.svg
│
└── docs/
    ├── img/
    │   ├── diagrama_er.png
    │   ├── Mapa_navegacion.png
    │   ├── Wireframe_crear.png
    │   ├── Wireframe_detalle.png
    │   ├── Wireframe_editar.png
    │   ├── Wireframe_inicio.png
    │   └── Wireframe_listado.png
    │
    ├── sql/
    │   └── schema.sql
    │
    ├── backlog.md
    ├── decisiones-tecnicas.md
    ├── diseno.md
    ├── entrega.md
    ├── instalacion.md
    ├── modelo-datos.md
    ├── multimedia.md
    ├── pruebas.md
    ├── requisitos.md
    └── revision_requisitos.md
```    
## Instalación

Para instalar y ejecutar el proyecto en local, consulta [docs/instalacion.md](docs/instalacion.md).

## Documentación

- [Instalación](docs/instalacion.md)
- [Arquitectura](docs/arquitectura.md)
- [Modelo de datos](docs/modelo_datos.md)
- [Guía de uso](docs/guia_uso.md)
- [Decisiones técnicas](docs/decisiones_tecnicas.md)
- [Recursos multimedia](docs/multimedia.md)
- [Pruebas](docs/pruebas.md)
- [Revisión de requisitos](docs/revision_requisitos.md)

## Equipo de desarrollo

Proyecto realizado de forma colaborativa por:

- **Adrián González:** Scrum Master.
- **Pepe Fernández:** Product Owner.
- **Christian:** Developer.

## Estado del proyecto

Proyecto académico desarrollado durante el ciclo formativo de Desarrollo de Aplicaciones Web (DAW).

El estado de cada funcionalidad y de las pruebas se recoge en la documentación del proyecto.
