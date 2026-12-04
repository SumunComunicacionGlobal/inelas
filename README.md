[![Build Status](https://travis-ci.org/Automattic/_s.svg?branch=master)](https://travis-ci.org/Automattic/_s)

Smn FSE
===

Hi. I'm a starter theme called `smn`. I'm a theme meant for hacking so don't use me as a Parent Theme. Instead try turning me into the next, most awesome, WordPress theme out there. That's what I'm here for.

The ultra-minimal SCSS might make me look like theme tartare but that means less stuff to get in your way when you're designing your awesome theme. Here are some of the other more interesting things you'll find here:

* A modern workflow with a pre-made command-line interface to turn your project into a more pleasant experience.
* A just right amount of lean, well-commented, modern, HTML5 templates.
* A custom header implementation in `inc/custom-header.php`. Just add the code snippet found in the comments of `inc/custom-header.php` to your `header.php` template.
* Custom template tags in `inc/template-tags.php` that keep your templates clean and neat and prevent code duplication.
* Some small tweaks in `inc/template-functions.php` that can improve your theming experience.
* A script at `js/navigation.js` that makes your menu a toggled dropdown on small screens (like your phone), ready for CSS artistry. It's enqueued in `functions.php`.
* 2 sample layouts in `sass/layouts/` made using CSS Grid for a sidebar on either side of your content. Just uncomment the layout of your choice in `sass/style.scss`.
Note: `.no-sidebar` styles are automatically loaded.
* Smartly organized starter CSS in `style.css` that will help you to quickly get your design off the ground.
* Full support for `WooCommerce plugin` integration with hooks in `inc/woocommerce.php`, styling override woocommerce.css with product gallery features (zoom, swipe, lightbox) enabled.
* Licensed under GPLv2 or later. :) Use it to make something cool.

Installation
---------------

### Requirements

`smn` requires the following dependencies:

- [Node.js](https://nodejs.org/)
- [Composer](https://getcomposer.org/)

### Quick Start

1. Search for `'smn'` (inside single quotations) to capture the text domain and replace with: `'your-theme-name'`.

### Setup

To start using all the tools that come with `smn`  you need to install the necessary Node.js and Composer dependencies :

```sh
$ composer install
$ npm install
```

### Available CLI commands

`smn` comes packed with CLI commands tailored for WordPress theme development :

- `composer lint:wpcs` : checks all PHP files against [PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
- `composer lint:php` : checks all PHP files for syntax errors.
- `npm run compile:css` : compiles SASS files to css.
- `npm run compile:js` : compiles JS files to min.js.
- `npm run watch` : watches all SASS files and recompiles them to css when they change.
- `npm run bundle` : generates a .zip archive for distribution, excluding development and system files.
- `npm run sync` : Browser syncs listen all files. Maybe you have to change the port. By default: `localhost:8888/smn/`.
- `npm run dev` : Run watch and sync to develop your awesome theme.

### Theme.json

Recuerda que `smn` es un starter theme para versiones superiores a 6.6 de WordPress y trae incorporado el archivo `theme.json` para poder configurar, dar estilos y muchas mas opciones. Consulta en: [Global Settings & Styles (theme.json)](https://developer.wordpress.org/block-editor/how-to-guides/themes/global-settings-and-styles/).

Sigue estos sencillos pasos para empezar a configurar el editor de tu theme y las correspondencias en el frontend.

### Menu de productos

El submenú de Navegación con URL `#productos` muestra sus enlaces a páginas en la
columna izquierda. Su orden se gestiona en el editor de Navegación. La columna
derecha se genera con las páginas hijas publicadas de cada página, ordenadas por
orden de página y título. En escritorio se abre al pasar el ratón; en móvil se
usan los botones de apertura. También admite teclado y cierre con Escape.
Las páginas sin hijas publicadas se muestran como enlaces, sin chevron ni panel.

### Carrusel de grupos y entradas

Aplica el estilo `Carrusel` (`is-style-carousel`) a un bloque Grupo, Bucle de
consulta o Plantilla de entradas. En el bucle, el carrusel se aplica a su
plantilla de entradas, sin incluir la paginación. Cada bloque hijo directo del
grupo o entrada de la plantilla es una diapositiva.
En escritorio se muestran dos tarjetas completas
y la mitad de la siguiente; en móvil, una tarjeta y parte de la siguiente.
Incluye flechas superiores y navegación táctil, sin reproducción automática.
Los recursos de Slick se cargan al renderizar el bloque, también en plantillas.

### Tarjeta de ficha técnica

Asigna la clase `descargar-ficha-card` a la tarjeta y el enlace `#ficha-tecnica`
a su botón. En el frontal, se consulta el campo ACF `ficha_tecnica` de la página
actual, configurado para devolver el ID del archivo. Si está vacío o el archivo
ya no existe, no se renderiza la tarjeta. Si tiene archivo, el enlace se
sustituye por su URL. El bloque sigue disponible en el editor.
Los bloques Botón con enlace `#ficha-tecnica` también funcionan fuera de la
tarjeta: sin archivo se oculta únicamente ese botón, conservando el contenedor
Botones y los demás botones; con archivo, su enlace apunta al fichero.
Ambos enlaces de descarga se abren en una nueva pestaña (`target="_blank"`).

### Iconos de producto

Los bloques Imagen con la clase `product-icon` muestran el SVG de la colección
asignado a su página en el array de `inc/smn_icons.php`: 213 → `noise`,
324 → `pipe`, 320 → `apps`, 326 → `layers`, 330 → `color-wheel` y 332 → `search`.
En un Query Loop se usa la página de cada entrada, no la página contenedora.
Se conservan el tamaño, los estilos, el texto alternativo y el enlace del bloque.
Las páginas sin asignación mantienen la imagen original.


Now you're ready to go! The next step is easy to say, but harder to do: make an awesome WordPress theme. :)

Good luck!
