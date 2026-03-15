-- Complete working SQL file that adds users, movies, and reviews
-- This follows your exact database structure

-- First, add some sample users (since reviews need user_id)
INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1, 'John Doe', 'john@example.com', 'password123', 'user'),
(2, 'Jane Smith', 'jane@example.com', 'password123', 'user'),
(3, 'Mike Johnson', 'mike@example.com', 'password123', 'user'),
(4, 'Sarah Wilson', 'sarah@example.com', 'password123', 'user');

-- Add sample movies with poster images
INSERT IGNORE INTO movies (id, title, description, poster) VALUES
(1, 'The Dark Knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'p1.jpg'),
(2, 'Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 'p2.jpg'),
(3, 'Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'p3.jpg'),
(4, 'The Matrix', 'A computer programmer discovers that reality as he knows it is a simulation created by machines, and joins a rebellion to break free.', 'p1.jpg'),
(5, 'Pulp Fiction', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.', 'p2.jpg'),
(6, 'The Shawshank Redemption', 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', 'p3.jpg');

-- Add sample reviews with ratings
INSERT IGNORE INTO reviews (movie_id, user_id, review, rating, created_at) VALUES
(1, 1, 'Heath Ledger\'s performance as the Joker is absolutely phenomenal! This is the best superhero movie ever made.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 2, 'Dark, gritty, and emotionally powerful. Christopher Nolan at his finest.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 3, 'Great movie but a bit long. The action sequences are incredible though.', 4, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 1, 'Mind-bending concept that challenges you to think. Multiple viewings recommended!', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 2, 'Complex plot but visually stunning. Hans Zimmer\'s score is amazing.', 4, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(2, 3, 'Too confusing for me, but the cinematography is beautiful.', 3, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 1, 'Epic space opera with emotional depth. The science is actually pretty accurate!', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 2, 'Long runtime but worth it. The black hole scene is breathtaking.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 3, 'Beautiful visuals but the story gets a bit preachy at times.', 4, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 1, 'Revolutionary sci-fi that changed the genre. The bullet time effects are iconic!', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4, 2, 'Great concept and action. The philosophy adds depth to the story.', 5, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(4, 3, 'A bit dated now but still a classic. Keanu is perfect for Neo.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, 1, 'Tarantino\'s masterpiece! Non-linear storytelling at its best.', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 2, 'Brilliant dialogue and characters. The soundtrack is perfect.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 3, 'Violent but stylish. Not for everyone but I loved it.', 4, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(6, 1, 'The most inspiring movie I\'ve ever seen. Hope is a powerful theme.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(6, 2, 'Beautiful story about friendship and perseverance. Must watch!', 5, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(6, 3, 'Long but emotionally rewarding. Morgan Freeman is incredible.', 5, DATE_SUB(NOW(), INTERVAL 3 DAY));
