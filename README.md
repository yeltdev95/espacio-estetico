# Espacio Estético Nancy Lucena

Landing page estática construida con **Vue 3**, **HTML5**, **Bootstrap 6** y **Vite**, lista para publicarse en **Netlify** u otros servicios de hosting estático.

## Desarrollo local

```bash
npm install
npm run dev
```

## Compilar para producción

```bash
npm run build
npm run preview
```

El resultado compilado se genera en la carpeta `dist/`.

## Despliegue en Netlify

1. **Conecta tu repositorio Git en Netlify:** el archivo `netlify.toml` ya configura `npm run build` como comando de compilación, `dist` como directorio publicado y las redirecciones SPA.
2. **O sube la carpeta `dist/` manualmente:** ejecuta `npm run build` y arrastra `dist/` en Netlify Drop (`app.netlify.com/drop`).
