EcoTESCHI PostgreSQL Final

Esta versión conserva el diseño y funcionalidad del proyecto anterior, pero ahora usa PostgreSQL como base de datos.

CARPETA PARA XAMPP
Copia la carpeta en:
C:\xampp\htdocs\EcoTESCHI_PostgreSQL_Final

ABRIR EN EL NAVEGADOR
http://localhost/EcoTESCHI_PostgreSQL_Final/

CONFIGURACIÓN
Edita este archivo si tu PostgreSQL tiene contraseña:
config/db.php

Busca:
$password = "";

y pon tu contraseña real, por ejemplo:
$password = "123456";

IMPORTANTE EN XAMPP
En php.ini deben estar activas estas extensiones:
extension=pdo_pgsql
extension=pgsql

Después reinicia Apache.

BASE DE DATOS
El sistema intenta crear las tablas y datos automáticamente cuando entra por primera vez, siempre que exista la conexión a PostgreSQL.

También incluí el script SQL completo:
sql/ecoteschi_postgres.sql

Si prefieres hacerlo manual:
1. En pgAdmin crea la base:
   ecoteschi

2. Abre Query Tool dentro de ecoteschi.

3. Ejecuta:
   sql/ecoteschi_postgres.sql

USUARIOS DEMO
Admin:
admin@teschi.edu.mx
admin123

Alumno:
alumno@teschi.edu.mx
alumno123

María:
maria@teschi.edu.mx
maria123

TABLAS
users
campaigns
registrations
attendances
achievements
user_achievements
