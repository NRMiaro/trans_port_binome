-- Avoir le nombre total de places reserves pour un depart
CREATE VIEW v_total_reservations_depart AS
SELECT 
    id_depart, 
    SUM(nombre_places) as nombre_places_reservees_total
FROM reservation
GROUP BY id_depart

-- Details depart: total reservations +  
SELECT * FROM