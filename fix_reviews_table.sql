-- Fix reviews table structure by adding missing columns
ALTER TABLE reviews ADD COLUMN user_id INT AFTER movie_id;
ALTER TABLE reviews ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER rating;

-- Add foreign key constraint for user_id
ALTER TABLE reviews ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
