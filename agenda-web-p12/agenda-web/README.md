# AgendaWeb

AgendaWeb es una aplicación web para organizar eventos personales. Cada usuario puede crear una cuenta, iniciar sesión y administrar únicamente sus propios eventos.

La aplicación integra el CRUD de eventos, autenticación, autorización por usuario, búsqueda, una API JSON y una vista de exploración que actualiza los resultados sin recargar la página.

## Funcionalidades

- Registro de usuarios.
- Inicio y cierre de sesión.
- Contraseñas almacenadas con `password_hash()`.
- Verificación con `password_verify()`.
- Crear eventos.
- Consultar eventos propios.
- Editar eventos propios.
- Borrar eventos propios.
- Buscar eventos por título o descripción.
- Filtrar por categoría.
- API JSON protegida en `api.php`.
- Vista `explorar.php` con búsqueda en vivo mediante `fetch`.
- Protección contra acceso sin sesión.
- Consultas preparadas con MySQLi.

## Tecnologías

- PHP 8.2 o superior recomendado.
- MySQL o MariaDB.
- HTML5.
- CSS3.
- JavaScript.
- API Fetch.
- JSON.
- Nginx.
- DomCloud para el despliegue.

## Estructura del proyecto

```text
agenda-web/
├── index.php
├── api.php
├── explorar.php
├── registrar.php
├── editar.php
├── borrar.php
├── registro.php
├── login.php
├── logout.php
├── conexion.ejemplo.php
├── db.sql
├── README.md
├── css/
│   └── estilos.css
├── js/
│   └── explorar.js
└── partes/
    └── sesion.php
```

`conexion.php` no se incluye en el repositorio porque contiene las credenciales de la base de datos. El archivo `.gitignore` debe contener:

```text
conexion.php
```

## Cómo instalarla localmente

1. Clonar o descargar el repositorio.

2. Crear la base de datos ejecutando `db.sql` desde MySQL Workbench o desde la consola de MySQL.

3. Copiar `conexion.ejemplo.php` como `conexion.php`:

```bash
cp conexion.ejemplo.php conexion.php
```

En Windows, también se puede copiar el archivo manualmente desde el explorador.

4. Editar `conexion.php` y colocar los datos reales de MySQL:

```php
<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$mysqli = new mysqli(
    'localhost',
    'USUARIO_MYSQL',
    'CONTRASEÑA_MYSQL',
    'agenda'
);

$mysqli->set_charset('utf8mb4');
```

5. Iniciar el servidor PHP desde la carpeta del proyecto:

```bash
php -S localhost:8000
```

6. Abrir la aplicación:

```text
http://localhost:8000/registro.php
```

## Cómo usarla

1. Abrir `registro.php` y crear una cuenta.
2. Iniciar sesión desde `login.php`.
3. Crear un evento desde `registrar.php`.
4. Consultar los eventos en `index.php`.
5. Editar o borrar eventos desde las tarjetas.
6. Buscar eventos desde `explorar.php`.
7. Consultar la API desde `api.php`.
8. Cerrar sesión mediante el enlace `Salir`.

## API JSON

La API requiere una sesión iniciada y solo acepta solicitudes `GET`.

Todos los eventos del usuario:

```text
/api.php
```

Buscar por texto:

```text
/api.php?q=examen
```

Filtrar por categoría:

```text
/api.php?categoria=3
```

Combinar filtros:

```text
/api.php?q=examen&categoria=3
```

Respuestas principales:

- `200`: consulta correcta.
- `401`: no existe una sesión válida.
- `405`: se utilizó un método distinto de `GET`.
- `500`: error del servidor o de la base de datos.

## Despliegue en DomCloud

1. Crear el sitio PHP en DomCloud.
2. Seleccionar PHP 8.2 o superior si está disponible.
3. Conectar el repositorio de GitHub.
4. Configurar la raíz pública como `public_html`.
5. Crear la base de datos MySQL en DomCloud.
6. Ejecutar el contenido de `db.sql` en la base de producción.
7. Crear `conexion.php` directamente en el servidor.
8. Configurar las credenciales de producción en `conexion.php`.
9. Confirmar que `conexion.php` no se suba a GitHub.
10. Abrir la URL pública y probar todo el flujo.

## URL en vivo

```text
https://PEGAR-AQUI-TU-DOMINIO.domcloud.dev
```

## Pruebas finales

- [ ] La URL pública responde sin errores.
- [ ] Se puede registrar una cuenta.
- [ ] Se puede iniciar sesión.
- [ ] Se puede crear un evento.
- [ ] Se pueden listar los eventos.
- [ ] Se puede editar un evento propio.
- [ ] Se puede borrar un evento propio.
- [ ] La búsqueda funciona.
- [ ] El filtro por categoría funciona.
- [ ] `api.php` devuelve JSON válido.
- [ ] `api.php` responde `401` sin sesión.
- [ ] `explorar.php` carga eventos sin recargar la página.
- [ ] La segunda cuenta no ve eventos de la primera.
- [ ] No hay contraseñas ni credenciales en el repositorio.
- [ ] `conexion.php` aparece en `.gitignore`.
- [ ] El README está incluido.

## Entrega final

URL de producción:

```text
[Pegar URL de DomCloud]
```

Repositorio:

```text
[Pegar URL de GitHub]
```

Commit final sugerido:

```bash
git add .
git commit -m "P12: despliegue final, README y limpieza"
git push
```
