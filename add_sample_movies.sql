-- Add more sample movies with poster images to showcase the Netflix-inspired UI
INSERT IGNORE INTO movies (id, title, description, poster, created_at) VALUES
(7, 'The Matrix', 'A computer programmer discovers that reality as he knows it is a simulation created by machines, and joins a rebellion to break free.', 'p1.jpg', NOW()),
(8, 'Pulp Fiction', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.', 'p2.jpg', NOW()),
(9, 'The Shawshank Redemption', 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', 'p3.jpg', NOW()),
(10, 'Fight Club', 'An insomniac office worker and a careless soap maker form an underground fight club that evolves into much more.', 'p1.jpg', NOW()),
(11, 'Forrest Gump', 'The presidencies of Kennedy and Johnson, the Vietnam War, the Watergate scandal and other historical events unfold from the perspective of an Alabama man with an IQ of 75.', 'p2.jpg', NOW()),
(12, 'The Godfather', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 'p3.jpg', NOW());

-- Add more sample reviews with varied ratings
INSERT IGNORE INTO reviews (movie_id, user_id, review, rating, created_at) VALUES
(4, 1, 'Heath Ledger\'s performance as the Joker is absolutely phenomenal! This is the best superhero movie ever made.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 2, 'Dark, gritty, and emotionally powerful. Christopher Nolan at his finest.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4, 3, 'Great movie but a bit long. The action sequences are incredible though.', 4, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 1, 'Mind-bending concept that challenges you to think. Multiple viewings recommended!', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, 2, 'Complex plot but visually stunning. Hans Zimmer\'s score is amazing.', 4, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5, 3, 'Too confusing for me, but the cinematography is beautiful.', 3, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(6, 1, 'Epic space opera with emotional depth. The science is actually pretty accurate!', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(6, 2, 'Long runtime but worth it. The black hole scene is breathtaking.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(6, 3, 'Beautiful visuals but the story gets a bit preachy at times.', 4, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(7, 1, 'Revolutionary sci-fi that changed the genre. The bullet time effects are iconic!', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(7, 2, 'Great concept and action. The philosophy adds depth to the story.', 5, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(7, 3, 'A bit dated now but still a classic. Keanu is perfect for Neo.', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(8, 1, 'Tarantino\'s masterpiece! Non-linear storytelling at its best.', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(8, 2, 'Brilliant dialogue and characters. The soundtrack is perfect.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(8, 3, 'Violent but stylish. Not for everyone but I loved it.', 4, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(9, 1, 'The most inspiring movie I\'ve ever seen. Hope is a powerful theme.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(9, 2, 'Beautiful story about friendship and perseverance. Must watch!', 5, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(9, 3, 'Long but emotionally rewarding. Morgan Freeman is incredible.', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(10, 1, 'Mind-blowing twist ending! The social commentary is still relevant today.', 5, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(10, 2, 'Dark and twisted but brilliant. Edward Norton and Brad Pitt have great chemistry.', 4, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(10, 3, 'Controversial but thought-provoking. Not what I expected at all!', 4, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(11, 1, 'Heartwarming and hilarious. Tom Hanks gives an Oscar-worthy performance.', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(11, 2, 'Charming story that spans decades of American history.', 4, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(11, 3, 'A bit too sentimental for my taste but well-made.', 3, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(12, 1, 'The ultimate gangster film. Marlon Brando is unforgettable.', 5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(12, 2, 'Perfect casting, writing, and direction. A true cinematic masterpiece.', 5, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(12, 3, 'Classic but slow-paced. The performances make it worth watching.', 4, DATE_SUB(NOW(), INTERVAL 2 DAY));
