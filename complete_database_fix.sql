-- Complete fix for reviews table and sample data
-- Step 1: Add missing columns
ALTER TABLE reviews ADD COLUMN user_id INT AFTER movie_id;
ALTER TABLE reviews ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER rating;

-- Step 2: Add foreign key constraint
ALTER TABLE reviews ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Step 3: Add sample users (if not exists)
INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1, 'John Doe', 'john@example.com', 'password123', 'user'),
(2, 'Jane Smith', 'jane@example.com', 'password123', 'user'),
(3, 'Mike Johnson', 'mike@example.com', 'password123', 'user');

-- Step 4: Update existing reviews with user_id
UPDATE reviews SET user_id = 1 WHERE user_id IS NULL LIMIT 5;
UPDATE reviews SET user_id = 2 WHERE user_id IS NULL LIMIT 3;
UPDATE reviews SET user_id = 3 WHERE user_id IS NULL LIMIT 2;

-- Step 5: Add sample movies with posters
INSERT IGNORE INTO movies (id, title, description, poster) VALUES
(1, 'The Dark Knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'p1.jpg'),
(2, 'Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 'p2.jpg'),
(3, 'Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'p3.jpg');

-- Step 6: Add sample reviews with proper user_id and created_at
INSERT IGNORE INTO reviews (movie_id, user_id, review, rating, created_at) VALUES
(1, 1, 'Heath Ledger\'s performance as the Joker is absolutely phenomenal! This is the best superhero movie ever made.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 2, 'Dark, gritty, and emotionally powerful. Christopher Nolan at his finest.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 1, 'Mind-bending concept that challenges you to think. Multiple viewings recommended!', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 3, 'Complex plot but visually stunning. Hans Zimmer\'s score is amazing.', 4, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 1, 'Epic space opera with emotional depth. The science is actually pretty accurate!', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 2, 'Long runtime but worth it. The black hole scene is breathtaking.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY));
