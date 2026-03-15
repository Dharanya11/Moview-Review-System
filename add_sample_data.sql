-- Add sample users and data (run this after the ALTER TABLE worked)

-- 1. Add users if they don't exist
INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1, 'John Doe', 'john@example.com', 'password123', 'user'),
(2, 'Jane Smith', 'jane@example.com', 'password123', 'user'),
(3, 'Mike Johnson', 'mike@example.com', 'password123', 'user');

-- 2. Update movies with poster images
UPDATE movies SET poster = 'p1.jpg' WHERE id = 1;
UPDATE movies SET poster = 'p2.jpg' WHERE id = 2;
UPDATE movies SET poster = 'p3.jpg' WHERE id = 3;

-- 3. Add sample reviews
INSERT IGNORE INTO reviews (movie_id, user_id, review, rating, created_at) VALUES
(1, 1, 'Great movie with amazing action scenes!', 5, NOW()),
(1, 2, 'Dark and intense, loved it!', 4, NOW()),
(2, 1, 'Mind-bending concept!', 5, NOW()),
(2, 3, 'Complex but good story', 4, NOW()),
(3, 1, 'Beautiful space movie!', 5, NOW());

-- 4. Show success message
SELECT 'Sample data added successfully!' as message;
