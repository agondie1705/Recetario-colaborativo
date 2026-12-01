# Instalación de Saboria

## 1. Requisitos previos

Para ejecutar Saboria en un entorno local se necesitan los siguientes programas:

- Windows 10 o Windows 11.
- XAMPP.
- Apache.
- MariaDB o MySQL.
- Navegador web actualizado.
- Editor de código, como Visual Studio Code.

## 2. Instalación del proyecto

1. Descargar o clonar el repositorio del proyecto.
2. Abrir la carpeta del proyecto.
3. Copiar la carpeta `Recetario-colaborativo` dentro de:

   `C:\xampp\htdocs\`

4. Comprobar que la estructura del proyecto se encuentra en:

   `C:\xampp\htdocs\Recetario-colaborativo\`

## 3. Configuración de XAMPP

1. Abrir el panel de control de XAMPP.
2. Iniciar el servicio Apache.
3. Iniciar el servicio MySQL.
4. Comprobar que ambos servicios aparecen como iniciados.

## 4. Creación de la base de datos

1. Abrir el navegador.
2. Acceder a `http://localhost/phpmyadmin/`.
3. Seleccionar la opción para importar una base de datos.
4. Seleccionar el archivo `docs/sql/schema.sql`.
5. Ejecutar la importación.
6. Comprobar que las tablas se han creado correctamente.

**Importante:** el archivo SQL del proyecto puede contener instrucciones para eliminar y volver a crear la base de datos `schema`. Antes de ejecutarlo, realiza una copia de seguridad si ya tienes información que quieras conservar.

## 5. Configuración de la conexión

Abrir el archivo `config.php` situado en la raíz del proyecto.

La configuración local utilizada es:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'schema');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

Si el usuario, contraseña o nombre de la base de datos son diferentes en el equipo donde se instala el proyecto, será necesario modificar estos valores.

## 6. Ejecución

Una vez iniciados Apache y MySQL, abrir el navegador y acceder a:

`http://localhost/Recetario-colaborativo/`

La página principal de Saboria debería mostrarse en el navegador.

## 7. Solución de problemas

### Error: Unknown database 'schema'

La base de datos no existe o tiene otro nombre.

Solución: comprobar en phpMyAdmin que existe una base de datos llamada `schema` y que se ha importado el archivo SQL.

### Error de conexión PDO

Comprobar los valores de `config.php`, especialmente el nombre de la base de datos, el usuario y la contraseña.

### Error 404

Comprobar que la carpeta del proyecto está dentro de `htdocs` y que la dirección del navegador coincide con el nombre de la carpeta.

### Apache o MySQL no arrancan

Comprobar si otro programa está utilizando los puertos necesarios y revisar los mensajes del panel de XAMPP.