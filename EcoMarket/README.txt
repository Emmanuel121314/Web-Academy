ECOMARKET - INSTALACIÓN LOCAL (XAMPP)
======================================

REQUISITOS
- XAMPP con Apache, PHP 8+ y MySQL/MariaDB.
- Navegador web.

INSTALACIÓN
1. Descomprime la carpeta EcoMarket.
2. Copia la carpeta EcoMarket dentro de C:\xampp\htdocs\
3. Abre el panel de XAMPP e inicia Apache y MySQL.
4. Entra a http://localhost/phpmyadmin
5. Importa el archivo database/ecomarket.sql
6. Revisa config/config.php:
   DB_HOST = localhost
   DB_NAME = ecomarket
   DB_USER = root
   DB_PASS = (vacío por defecto en XAMPP)
   BASE_URL = /EcoMarket
7. Abre http://localhost/EcoMarket/

PRIMER ADMINISTRADOR
1. Registra una cuenta desde Crear cuenta.
2. En phpMyAdmin abre la base ecomarket, tabla users.
3. Ejecuta en SQL (sustituye el correo):
   UPDATE users SET role='admin' WHERE email='tu-correo@ejemplo.com';

FLUJO DE USO
- Consumidor: registro -> catálogo -> carrito -> confirmar pedido -> Mis pedidos.
- Productor: registro como Productor -> Mi panel -> agregar productos -> consultar pedidos.
- Administrador: cuenta promovida a admin -> Administración.

NOTAS IMPORTANTES
- Los pedidos se registran en la base de datos y descuentan existencias.
- El pago no está conectado a una pasarela bancaria; el productor y comprador coordinan el pago y entrega.
- La logística, comisiones automáticas, notificaciones y cambios de estado desde panel se plantean para la siguiente fase.
- Las imágenes pueden agregarse mediante URL HTTPS en el formulario de producto.
- Antes de producción: cambiar credenciales, configurar HTTPS, restringir permisos, revisar políticas de privacidad, respaldos y validación de imágenes.
