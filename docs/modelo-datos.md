# Modelo de datos de Saboria

## 1. Introducción

La base de datos de Saboria se utiliza para almacenar las recetas, sus categorías y los ingredientes relacionados con ellas.

La base de datos utilizada es MariaDB y su nombre es `schema`.

## 2. Tablas

### Tabla `categoria`

Almacena las categorías disponibles para clasificar las recetas.

| Campo | Descripción |
|---|---|
| `id_categoria` | Identificador de la categoría |
| `nombre_categoria` | Nombre de la categoría |

### Tabla `ingredientes`

Almacena los ingredientes que pueden utilizarse en las recetas.

| Campo | Descripción |
|---|---|
| `id_ingredientes` | Identificador del ingrediente |
| `nombre` | Nombre del ingrediente |

### Tabla `receta`

Almacena la información principal de cada receta.

| Campo | Descripción |
|---|---|
| `id_receta` | Identificador de la receta |
| `nombre` | Nombre de la receta |
| `descripcion` | Descripción de la receta |
| `imagen` | Imagen asociada a la receta |
| `preparacion` | Explicación de la preparación |
| `id_categoria` | Identificador de la categoría |

### Tabla `receta-ingredientes`

Relaciona las recetas con los ingredientes que utilizan.

| Campo | Descripción |
|---|---|
| `id_receta` | Identificador de la receta |
| `id_ingredientes` | Identificador del ingrediente |
| `cantidad` | Cantidad del ingrediente utilizada |

## 3. Relaciones entre tablas

La tabla `receta` contiene el campo `id_categoria`, que permite asociar una receta con una categoría.

La tabla `receta-ingredientes` permite relacionar recetas e ingredientes y almacenar la cantidad utilizada de cada ingrediente.

**Nota técnica:** la documentación debe reflejar las restricciones que realmente estén definidas en `docs/sql/schema.sql`. Si el SQL no contiene claves foráneas, no se debe afirmar que la base de datos las aplica.

## 4. Diagrama entidad-relación

El diagrama del modelo de datos se encuentra en:

`docs/img/diagrama_er.png`

![Diagrama entidad-relación](img/diagrama_er.png)

## 5. Base de datos

El script de creación se encuentra en:

`docs/sql/schema.sql`

Este archivo contiene las instrucciones SQL necesarias para crear la estructura inicial de la base de datos.