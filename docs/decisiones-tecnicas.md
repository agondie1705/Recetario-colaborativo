# Decisiones técnicas de Saboria

## 1. Lenguaje del servidor: PHP

Se ha elegido PHP para desarrollar la parte del servidor porque permite generar páginas dinámicas, procesar formularios y comunicarse con la base de datos.

## 2. Base de datos: MariaDB

Se utiliza MariaDB para almacenar las recetas, categorías e ingredientes.

Se ha elegido porque se integra con el entorno XAMPP y permite trabajar mediante consultas SQL.

## 3. Acceso a datos mediante PDO

Se utiliza PDO para establecer la conexión entre PHP y MariaDB.

Esta tecnología permite ejecutar consultas preparadas y gestionar los errores de conexión y ejecución mediante excepciones.

## 4. Separación de archivos

El proyecto organiza el código en diferentes carpetas para facilitar su mantenimiento.

- `includes`: componentes y funciones PHP reutilizables.
- `pages`: páginas de la aplicación.
- `css`: hojas de estilo.
- `js`: funcionalidades JavaScript.
- `docs`: documentación del proyecto.

## 5. Diseño adaptable

Se utiliza Bootstrap junto con CSS propio para facilitar la adaptación de la aplicación a ordenadores, tabletas y móviles.

## 6. Tema claro y oscuro

Se ha separado el estilo del tema oscuro en un archivo CSS independiente para facilitar su mantenimiento.

La preferencia visual se gestiona mediante JavaScript.

## 7. Validación de formularios

Se utilizan validaciones en JavaScript para informar al usuario de posibles errores antes de enviar el formulario.

Además, PHP debe volver a validar los datos recibidos para no depender exclusivamente de las comprobaciones del navegador.

## 8. Seguridad

Se utilizan consultas preparadas mediante PDO para reducir el riesgo de inyección SQL.

Los datos que se muestran en las páginas deben escaparse para evitar que contenido introducido por el usuario se interprete como código HTML.

## 9. Control de versiones

Se utiliza Git para registrar los cambios realizados durante el desarrollo y GitHub para alojar el repositorio y organizar el trabajo del equipo.

## 10. Entorno de desarrollo

Se utiliza XAMPP para disponer de Apache y MariaDB en un entorno local de desarrollo.