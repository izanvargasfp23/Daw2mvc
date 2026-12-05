# Valorant Eats

Esta es mi aplicación web para el proyecto de 2º de DAW. Es un restaurante de comida a domicilio inspirado en el universo de Valorant, hecho con PHP y MySQL desde cero (siguiendo el modelo MVC) y un panel de administración en JavaScript para poder gestionar todo el restaurante sin tener que recargar la página.

## Qué se puede hacer en la web

- **Ver la carta y los menús:** Los platos están separados por categorías (entrantes, primeros, segundos, postres y bebidas) y también hay menús cerrados listos para pedir.
- **Personalizar los platos:** Si entras en un plato puedes ver sus alérgenos, elegir cuántos quieres y añadir o quitar ingredientes (si pides ingredientes extra, el precio sube automáticamente).
- **Carrito de la compra:** Puedes ir guardando platos y menús en tu cesta. Si inicias sesión, el carrito se queda guardado en tu cuenta.
- **Sistema de puntos VP y ofertas:** Con cada pedido vas ganando VPoints. Desde tu perfil puedes gastar esos puntos para conseguir códigos de descuento y aplicarlos antes de pagar.
- **Perfil de usuario:** Puedes crear una cuenta, iniciar sesión, cambiar tus datos de envío y revisar todos los pedidos que has hecho.
- **Panel de administración:** Una zona privada donde el administrador puede crear, editar o borrar platos, categorías, ingredientes, ofertas, pedidos y usuarios de forma rápida y con filtros para ordenar los datos.
- **Páginas de error personalizadas:** Si alguien intenta entrar a una página que no existe, a un plato borrado o a una zona sin permiso, sale una pantalla de error con el estilo de la web en lugar de los fallos típicos de PHP.

## Qué he usado para hacerlo

- PHP y MySQL
- HTML, CSS y Bootstrap 5
- JavaScript (`fetch` para conectar el panel de admin con la base de datos)
- XAMPP para probarlo en local

## Cómo está organizado el proyecto

- `admin/js/` — El código JavaScript del panel de administración.
- `config/` — Los archivos para conectar con la base de datos (`dataBase.php`) y configurar las rutas (`parameters.php`).
- `controllers/` — La lógica que recibe lo que hace el usuario y decide qué mostrar.
- `css/` — Mis hojas de estilo.
- `img/` — Todas las fotos de los platos, menús y diseño de la web.
- `models/DAOs/` — Los archivos que hacen las consultas a la base de datos.
- `views/` — Las pantallas HTML/PHP que ve el usuario.
- `index.php` — El archivo principal por donde pasa toda la web.

## Cómo acceder a la web por servidor
https://valoranteats.freehosting.dev/ 

## Cómo descargarlo y probarlo en tu ordenador

Si quieres bajar el proyecto y probarlo en local con XAMPP, sigue estos pasos:

1. **Descarga el repositorio** dentro de la carpeta `htdocs` de tu XAMPP (normalmente está en `C:\xampp\htdocs\`):
   ```bash
   git clone [https://github.com/TU_USUARIO/Daw2mvc_IzanVargas.git](https://github.com/TU_USUARIO/Daw2mvc_IzanVargas.git)
