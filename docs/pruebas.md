# Plan de pruebas de Saboria

## 1. Objetivo

El objetivo de este documento es registrar las pruebas realizadas sobre Saboria para comprobar que las funcionalidades principales funcionan correctamente.

Se revisarán las operaciones CRUD, los formularios, las búsquedas, los filtros, la seguridad, el diseño adaptable y los recursos multimedia.

## 2. Entorno de pruebas

| Elemento | Configuración |
|---|---|
| Sistema operativo | Windows 11 |
| Servidor local | XAMPP |
| Servidor web | Apache |
| Base de datos | MariaDB |
| Lenguaje del servidor | PHP |
| Navegador | Pendiente de indicar |
| Resolución | Pendiente de indicar |

## 3. Pruebas funcionales

| Código | Prueba | Resultado esperado | Estado |
|---|---|---|---|
| P01 | Acceder a la página principal | Se muestra la página de inicio | Pendiente |
| P02 | Consultar el listado de recetas | Se muestran las recetas disponibles | Pendiente |
| P03 | Buscar una receta existente | Aparece la receta correspondiente | Pendiente |
| P04 | Buscar una receta inexistente | Se informa de que no hay resultados | Pendiente |
| P05 | Filtrar por categoría | Se muestran las recetas de esa categoría | Pendiente |
| P06 | Abrir el detalle de una receta | Se muestra la información de la receta | Pendiente |
| P07 | Crear una receta válida | La receta se guarda correctamente | Pendiente |
| P08 | Crear una receta con campos obligatorios vacíos | Se muestran errores de validación | Pendiente |
| P09 | Editar una receta | Los cambios quedan guardados | Pendiente |
| P10 | Eliminar una receta | La receta deja de aparecer | Pendiente |
| P11 | Cancelar la eliminación | La receta se conserva | Pendiente |
| P12 | Cambiar al tema oscuro | Se aplica el tema oscuro | Pendiente |
| P13 | Volver al tema claro | Se aplica el tema claro | Pendiente |

## 4. Pruebas de validación

| Código | Prueba | Resultado esperado | Estado |
|---|---|---|---|
| V01 | Enviar un formulario vacío | Se impide el envío de datos incorrectos | Pendiente |
| V02 | Introducir datos válidos | Se permite procesar el formulario | Pendiente |
| V03 | Introducir texto en campos numéricos | Se rechazan los valores no válidos | Pendiente |
| V04 | Desactivar JavaScript y enviar datos incorrectos | PHP detecta los datos no válidos | Pendiente |

## 5. Pruebas de seguridad

| Código | Prueba | Resultado esperado | Estado |
|---|---|---|---|
| S01 | Introducir caracteres especiales en un campo de texto | El contenido se muestra sin interpretarse como HTML | Pendiente |
| S02 | Comprobar las consultas a la base de datos | Se utilizan consultas preparadas cuando se reciben datos externos | Pendiente |
| S03 | Enviar parámetros incorrectos por URL | La aplicación gestiona los valores incorrectos | Pendiente |

## 6. Pruebas responsive

| Código | Dispositivo | Resultado esperado | Estado |
|---|---|---|---|
| R01 | Ordenador | La interfaz se muestra correctamente | Pendiente |
| R02 | Tableta | Los elementos se adaptan al tamaño de pantalla | Pendiente |
| R03 | Móvil | El contenido se muestra sin desbordamientos horizontales | Pendiente |

## 7. Pruebas multimedia

| Código | Prueba | Resultado esperado | Estado |
|---|---|---|---|
| M01 | Visualizar imágenes | Las imágenes se cargan correctamente | Pendiente |
| M02 | Reproducir audio | El audio se reproduce mediante sus controles | Pendiente |
| M03 | Reproducir vídeo | El vídeo se reproduce mediante sus controles | Pendiente |
| M04 | Visualizar animación | La animación se muestra correctamente | Pendiente |

## 8. Evidencias

Las capturas de pantalla de las pruebas se almacenarán en:

`docs/evidencias/`

Se recomienda incluir capturas de:

- Página de inicio.
- Listado de recetas.
- Búsqueda.
- Filtrado por categoría.
- Detalle de una receta.
- Creación de una receta.
- Edición de una receta.
- Eliminación de una receta.
- Tema oscuro.
- Diseño responsive.
- Recursos multimedia.

## 9. Registro de incidencias

| Incidencia | Descripción | Solución | Estado |
|---|---|---|---|
| Pendiente | No se han registrado incidencias en este documento | Pendiente de pruebas | Pendiente |

## 10. Conclusión

Las pruebas permiten comprobar el funcionamiento de las funcionalidades principales de Saboria y detectar posibles errores antes de la entrega.

Los resultados se actualizarán después de ejecutar cada prueba en el entorno local.