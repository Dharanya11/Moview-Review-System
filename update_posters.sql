-- Update existing movies with poster images
UPDATE movies SET poster = 'p1.jpg' WHERE id = 1;
UPDATE movies SET poster = 'p2.jpg' WHERE id = 2;
UPDATE movies SET poster = 'p3.jpg' WHERE id = 3;

-- Add sample movies with poster images if they don't exist
INSERT IGNORE INTO movies (id, title, description, poster, created_at) VALUES
(4, 'The Dark Knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'p1.jpg', NOW()),
(5, 'Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 'p2.jpg', NOW()),
(6, 'Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'p3.jpg', NOW());

-- Add sample reviews with ratings
INSERT IGNORE INTO reviews (movie_id, user_id, review, rating, created_at) VALUES
(1, 1, 'Amazing movie with great cinematography and storyline!', 5, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 2, 'Good but could be better in some scenes.', 4, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 1, 'Mind-bending plot that keeps you engaged throughout.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 3, 'Complex but rewarding film experience.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 2, 'Epic space adventure with stunning visuals.', 5, NOW()),
(3, 1, 'Long but worth every minute.', 4, DATE_SUB(NOW(), INTERVAL 6 HOUR));
