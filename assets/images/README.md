# Carpeta de Imágenes

Esta carpeta está destinada para almacenar todos los recursos visuales del sitio web.

## Estructura Recomendada

```
images/
├── profile/           # Foto de perfil y variaciones
│   ├── profile.jpg
│   └── profile-thumb.jpg
│
├── logos/             # Logos de empresas, certificaciones
│   ├── ucompensar.png
│   └── igac.png
│
├── projects/          # Capturas de proyectos (opcional)
│   ├── project1.jpg
│   └── project2.jpg
│
└── icons/             # Iconos personalizados (si los hay)
    └── favicon.ico
```

## Recomendaciones

### Formatos
- **Fotos**: JPG (optimizadas, calidad 80-85%)
- **Logos**: PNG (con transparencia)
- **Iconos**: SVG (escalables) o PNG
- **Favicon**: ICO o PNG 32x32

### Optimización
1. **Redimensiona** las imágenes al tamaño que necesitas
   - Profile: 800x800px máximo
   - Logos: 400x400px máximo
   - Proyectos: 1200px ancho máximo

2. **Comprime** antes de subir
   - Usa herramientas como:
     - TinyPNG (https://tinypng.com)
     - Squoosh (https://squoosh.app)
     - ImageOptim (Mac)

3. **Nombres descriptivos**
   - Usa nombres claros: `profile-sergio-valbuena.jpg`
   - Sin espacios, usa guiones: `logo-ucompensar.png`
   - Minúsculas preferiblemente

### Uso en el Código

Para agregar tu foto de perfil, edita `index.php`:

```php
<!-- Busca esta sección en el Hero -->
<div class="profile-placeholder">
    <i class="fas fa-user"></i>
</div>

<!-- Reemplázala por: -->
<img src="assets/images/profile/profile.jpg" 
     alt="Sergio Valbuena - Ingeniero de Sistemas" 
     class="profile-image">
```

Y agrega estos estilos en `css/styles.css`:

```css
.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}
```

## Peso Máximo Recomendado

- Foto de perfil: < 200KB
- Logos: < 50KB
- Screenshots: < 300KB
- **Total del sitio: < 2MB**

## Favicon

Para agregar favicon:

1. Coloca `favicon.ico` en la raíz del proyecto
2. Ya está referenciado en `includes/header.php`

## Próximos Pasos

1. Toma una foto profesional
2. Optimízala con las herramientas mencionadas
3. Súbela a `assets/images/profile/`
4. Actualiza el código como se indica arriba
5. Prueba en tu navegador

---

**Nota**: Esta carpeta está vacía por defecto. Agrega tus imágenes cuando estés listo para personalizar tu sitio.
