# Agenda de Contactos Full Stack

Proyecto final de Programación Web: agenda de contactos con un Front-End desacoplado en Vue 3 y un API REST en PHP con MySQL. Cada usuario se registra, inicia sesión con un token propietario y administra sus propios contactos con foto.

## Equipo

| Integrante | Usuario de GitHub |
| --- | --- |
| Enrique Alejandro Alvares Escobar | HitmanII1234 |
| José Luis Gómez Gutiérrez | Kodegmxz |
| Sergio Luna Antón | Hownioni |

## Estructura

```text
/
├── frontend/   Vue 3 (Composition API, Vue Router, Pinia), publicado en GitHub Pages
├── backend/    API REST en PHP con PDO y MySQL
│   ├── api/        Endpoints (auth/, contactos/), configuración (config/) e imágenes (uploads/)
│   └── database.sql
└── README.md
```

## Enlaces

- Front-End: https://hownioni.github.io/proyecto-final-agenda-contactos/
- Back-End (API): https://peweb.alwaysdata.net/api

## Ejecución local

### Back-End

1. Crear una base de datos MySQL/MariaDB e importar `backend/database.sql`.
2. Copiar `backend/api/config/credenciales.ejemplo.php` como `credenciales.php` y llenar los datos de acceso.
3. Servir la carpeta `backend/` con PHP 7.4 o superior, por ejemplo `php -S localhost:8000 -t backend`.

### Front-End

```bash
cd frontend
npm install
npm run dev
```

La URL del API se lee de `frontend/public/config.json` (`API_URL`), sin recompilar.

## Publicación

- **Front-End:** cada push a `main` que cambie `frontend/` ejecuta el flujo `.github/workflows/pages.yml`, que compila con Vite y publica `frontend/dist` en la rama `gh-pages`. Para conectar el sitio publicado a otro API basta con editar `config.json` en la rama `gh-pages`.
- **Back-End:** AlwaysData (PHP y MariaDB). La carpeta `backend/api` se sube a `~/www/api` y las credenciales de la base de datos viven solo en el servidor (`api/config/credenciales.php`).
