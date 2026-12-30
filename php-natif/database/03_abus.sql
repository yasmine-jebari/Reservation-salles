-- Automate de détection des annulations abusives (Personne B)
-- À exécuter UNE SEULE FOIS dans phpMyAdmin (base reservation_salles).

-- État courant de l'automate pour chaque utilisateur : 0 = q0, 1 = q1, 2 = q2, 3 = q3 (suspect)
CREATE TABLE IF NOT EXISTS abuse_states (
  user_id INT PRIMARY KEY,
  state TINYINT NOT NULL DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Une réservation arrivée à son terme n'est comptée qu'une fois (symbole h)
ALTER TABLE reservations
  ADD COLUMN honored_applied TINYINT(1) NOT NULL DEFAULT 0;

-- Les réservations déjà terminées avant cette fonctionnalité ne comptent pas
UPDATE reservations SET honored_applied = 1 WHERE ends_at <= NOW();