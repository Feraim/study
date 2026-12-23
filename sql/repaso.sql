-- ============================================================
-- RETO 16 DÍAS · SQL DIARIO CON SAKILA
-- 3 ejercicios por día: JOIN, subconsulta y modificación.
-- Escribe tu solución debajo de cada comentario.
--
-- Modificaciones: empieza con START TRANSACTION y termina con
-- COMMIT o ROLLBACK. Las marcadas con (GUARDAR) necesitan COMMIT
-- porque se reutilizan días después.
-- ============================================================

USE sakila;


-- ------------------------------------------------------------
-- DÍA 1 · Domingo 15 nov
-- ------------------------------------------------------------

-- 1.1 JOIN: título de cada película con el nombre de su idioma.
-- select f.title, l.name from film f inner join language l on f.film_id=l.language_id;
-- 1.2 SUBCONSULTA: películas cuya duración supera la duración media.
-- select title from film where rental_duration>(select AVG(rental_duration) from film);
-- 1.3 MODIFICACIÓN (GUARDAR): inserta un actor con tu nombre.
-- START TRANSACTION; -- Entrar a entorno de pruebas
-- INSERT INTO actor (first_name,last_name,last_update) VALUES('William', 'Aima', '2026-11-15');
-- ROLLBACK; -- Rechazar las pruebas

-- ------------------------------------------------------------
-- DÍA 2 · Lunes 16 nov
-- ------------------------------------------------------------

-- 2.1 JOIN: nombre y apellido de los actores de 'ACADEMY DINOSAUR'.
-- select a.first_name, a.last_name 
-- from actor a inner join film_actor fa on a.actor_id=fa.actor_id 
-- inner join film f on fa.film_id = f.film_id where f.title = "ACADEMY DINOSAUR";
-- 2.2 SUBCONSULTA: películas que no tienen ninguna copia en inventory,
--     usando NOT IN.
-- select count(*) from inventory where inventory_id not in(select film_id from film);
-- 2.3 MODIFICACIÓN: cambia el email de un cliente buscándolo por su id.
-- START TRANSACTION;
-- update customer set email='PRUEBA@GMAIL.COM' where customer_id=1;
-- ROLLBACK;
-- ------------------------------------------------------------
-- DÍA 3 · Martes 17 nov
-- ------------------------------------------------------------

-- 3.1 JOIN: número de películas por categoría, de mayor a menor.
/*select COUNT(f.film_id) as "NumeroPeliculas", c.name
from film f 
inner join  film_category fc
on f.film_id = fc.category_id 
inner join category c
on f.film_id=c.category_id
group by c.name
order by NumeroPeliculas asc;*/
-- 3.2 SUBCONSULTA: actores con más películas que la media de películas
--     por actor.
select avg(sum(f.film_id)) as "media",a.first_name, a.last_name
from film f inner join film_actor fa 
on f.film_id = fa.film_id
inner join actor a
on fa.actor_id=a.actor_id
group by a.last_name;
-- 3.3 MODIFICACIÓN: sube un 10 % el rental_rate de las películas de más
--     de 150 minutos.



-- ------------------------------------------------------------
-- DÍA 4 · Miércoles 18 nov
-- ------------------------------------------------------------

-- 4.1 JOIN: cada cliente con su dirección, ciudad y país.


-- 4.2 SUBCONSULTA: película o películas con el replacement_cost más alto.


-- 4.3 MODIFICACIÓN (GUARDAR): inserta una película nueva y asígnale una
--     categoría (dos INSERT).



-- ------------------------------------------------------------
-- DÍA 5 · Jueves 19 nov
-- ------------------------------------------------------------

-- 5.1 JOIN: los 10 clientes que más han pagado, con su total.


-- 5.2 SUBCONSULTA: clientes cuyo gasto total supera el gasto medio por
--     cliente.


-- 5.3 MODIFICACIÓN: marca como inactivos (active = 0) a los clientes con
--     menos de 15 alquileres.



-- ------------------------------------------------------------
-- DÍA 6 · Viernes 20 nov
-- ------------------------------------------------------------

-- 6.1 JOIN: ingresos totales de cada tienda, pasando por staff y payment.


-- 6.2 SUBCONSULTA: películas que nunca se han alquilado, usando NOT EXISTS.


-- 6.3 MODIFICACIÓN: borra el actor que insertaste el día 1.



-- ------------------------------------------------------------
-- DÍA 7 · Sábado 21 nov
-- ------------------------------------------------------------

-- 7.1 JOIN: las 5 categorías con más ingresos
--     (payment, rental, inventory, film_category, category).


-- 7.2 SUBCONSULTA: categorías cuya duración media supera la duración media
--     global, con la subconsulta en el HAVING.


-- 7.3 MODIFICACIÓN: UPDATE con JOIN. Pon rental_duration a 7 en las
--     películas de la categoría 'Documentary'.



-- ------------------------------------------------------------
-- DÍA 8 · Domingo 22 nov
-- ------------------------------------------------------------

-- 8.1 JOIN: películas sin copias en inventario, usando LEFT JOIN.


-- 8.2 SUBCONSULTA: fecha del último alquiler de cada cliente, con una
--     subconsulta correlacionada en el SELECT.


-- 8.3 MODIFICACIÓN (GUARDAR): crea la tabla cliente_vip y llénala con
--     INSERT ... SELECT de los clientes que han pagado más de 180 en total.



-- ------------------------------------------------------------
-- DÍA 9 · Lunes 23 nov
-- ------------------------------------------------------------

-- 9.1 JOIN: parejas de actores que coinciden en una misma película,
--     con self-join de film_actor. Muestra las 20 primeras.


-- 9.2 SUBCONSULTA: actores que no han actuado en ninguna película de la
--     categoría 'Horror'.


-- 9.3 MODIFICACIÓN: registra un alquiler nuevo (rental) y su pago (payment)
--     dentro de una sola transacción.



-- ------------------------------------------------------------
-- DÍA 10 · Martes 24 nov
-- ------------------------------------------------------------

-- 10.1 JOIN: alquileres sin devolver (return_date IS NULL), con el nombre
--      del cliente y el título de la película.


-- 10.2 SUBCONSULTA: clientes con más alquileres que la media, usando una
--      tabla derivada en el FROM.


-- 10.3 MODIFICACIÓN: devuelve un alquiler pendiente poniendo return_date
--      a la fecha actual.



-- ------------------------------------------------------------
-- DÍA 11 · Miércoles 25 nov
-- ------------------------------------------------------------

-- 11.1 JOIN: cada empleado con su tienda y la ciudad de la tienda.


-- 11.2 SUBCONSULTA: películas con el mismo rating que 'ALIEN CENTER' y
--      mayor duración que ella.


-- 11.3 MODIFICACIÓN: DELETE con subconsulta. Quita de cliente_vip a los
--      clientes inactivos.



-- ------------------------------------------------------------
-- DÍA 12 · Jueves 26 nov
-- ------------------------------------------------------------

-- 12.1 JOIN: las 10 películas más alquiladas.


-- 12.2 SUBCONSULTA: la película más alquilada de cada categoría.


-- 12.3 MODIFICACIÓN: UPDATE con subconsulta. Sube 0.50 el rental_rate de
--      las películas alquiladas más veces que la media.



-- ------------------------------------------------------------
-- DÍA 13 · Viernes 27 nov
-- ------------------------------------------------------------

-- 13.1 JOIN: ingresos por mes y por tienda.


-- 13.2 SUBCONSULTA: clientes que han alquilado películas de todas las
--      categorías.


-- 13.3 MODIFICACIÓN: INSERT ... ON DUPLICATE KEY UPDATE sobre cliente_vip.



-- ------------------------------------------------------------
-- DÍA 14 · Sábado 28 nov
-- ------------------------------------------------------------

-- 14.1 JOIN: clientes que han alquilado la misma película más de una vez.


-- 14.2 SUBCONSULTA: con una CTE, los 3 clientes que más gastan en cada
--      tienda.


-- 14.3 MODIFICACIÓN: borra los pagos de un cliente, comprueba el efecto
--      y deshazlo con ROLLBACK.



-- ------------------------------------------------------------
-- DÍA 15 · Domingo 29 nov
-- ------------------------------------------------------------

-- 15.1 JOIN: los 10 países con más clientes y los ingresos de cada uno.


-- 15.2 SUBCONSULTA: el segundo cliente que más ha pagado, sin usar OFFSET.


-- 15.3 MODIFICACIÓN: limpieza. Elimina la tabla cliente_vip y la película
--      del día 4, borrando antes su fila en film_category.



-- ------------------------------------------------------------
-- DÍA 16 · Lunes 30 nov · PRUEBA FINAL
-- ------------------------------------------------------------

-- Elige 10 enunciados al azar de los anteriores y resuélvelos en
-- 30 minutos en un fichero nuevo, sin mirar tus soluciones.