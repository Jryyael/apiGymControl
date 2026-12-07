# apiGymControl

api rest hecha en laravel 13 y mysql 8 para llevar el control de un gimnasio (anuncios, socios, fichas medicas, articulos y apartados).

## tablas y relaciones
- anuncios: tabla independiente para avisos del gym
- socios y fichas: relacion 1 a 1 (cada socio tiene una unica ficha medica con socio_id unique)
- socios y apartados: relacion 1 a muchos
- apartados y articulos: relacion muchos a muchos usando la tabla pivote detalle_apartados

## como levantarlo
1. crear la base de datos gym_db en mysql
2. configurar las credenciales en el archivo .env
3. correr migraciones y datos de prueba:
   php artisan migrate:fresh --seed
4. iniciar el servidor:
   php artisan serve
