CREATE DATABASE IF NOT EXISTS eduvia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE eduvia;

CREATE TABLE IF NOT EXISTS categories (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    category_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'published',
    PRIMARY KEY (id),
    KEY idx_posts_category_id (category_id),
    KEY idx_posts_status (status),
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE posts SET status = 'published' WHERE status IS NULL;
ALTER TABLE posts MODIFY status VARCHAR(20) NOT NULL DEFAULT 'published';

INSERT INTO categories (name)
SELECT 'Study Skills'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Study Skills');

INSERT INTO categories (name)
SELECT 'Science & Technology'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Science & Technology');

INSERT INTO categories (name)
SELECT 'Learning & Wellbeing'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Learning & Wellbeing');

INSERT INTO posts (title, content, category_id, status)
SELECT
    'Build a Study Routine That Actually Works',
    'A study routine works better when it fits the time you actually have. Choose a regular time, set one small task, and work for a clear block of time. Twenty to forty minutes is enough for a short review or a difficult problem.

Take a short break, then decide what you will work on next. At the end of the week, keep the sessions that helped and change the ones you kept skipping. A plan you can repeat is more useful than a packed timetable.',
    categories.id,
    'published'
FROM categories
WHERE categories.name = 'Study Skills'
  AND NOT EXISTS (
      SELECT 1 FROM posts
      WHERE posts.title = 'Build a Study Routine That Actually Works'
        AND posts.category_id = categories.id
  );

INSERT INTO posts (title, content, category_id, status)
SELECT
    'The Power of Retrieval Practice',
    'Closed-book recall is a useful way to check what you remember. After studying a topic, put your notes aside and explain it in your own words or answer a few questions.

Mark the points you struggled to remember, check the notes, and return to those points later. This also shows you which parts need another look instead of giving you a false sense of familiarity.',
    categories.id,
    'published'
FROM categories
WHERE categories.name = 'Study Skills'
  AND NOT EXISTS (
      SELECT 1 FROM posts
      WHERE posts.title = 'The Power of Retrieval Practice'
        AND posts.category_id = categories.id
  );

INSERT INTO posts (title, content, category_id, status)
SELECT
    'How to Think Like a Scientist',
    'Scientific thinking starts with careful observation. Describe what you see, separate it from an assumption, and turn the question into something that can be tested.

Make an explanation, write down what result would support it, and compare that expectation with evidence. If the result is different, review the explanation. A result that changes your answer is still useful.',
    categories.id,
    'published'
FROM categories
WHERE categories.name = 'Science & Technology'
  AND NOT EXISTS (
      SELECT 1 FROM posts
      WHERE posts.title = 'How to Think Like a Scientist'
        AND posts.category_id = categories.id
  );

INSERT INTO posts (title, content, category_id, status)
SELECT
    'Small Breaks, Better Focus',
    'It is normal for attention to drop during a long study session. A short break can help you start the next task with a clearer mind.

Use the break to stand, stretch, drink water, or look away from the screen. Avoid opening a feed you may spend too long in. Before returning, decide the exact first step you will take.',
    categories.id,
    'published'
FROM categories
WHERE categories.name = 'Learning & Wellbeing'
  AND NOT EXISTS (
      SELECT 1 FROM posts
      WHERE posts.title = 'Small Breaks, Better Focus'
        AND posts.category_id = categories.id
  );

UPDATE posts
SET content = 'A study routine works better when it fits the time you actually have. Choose a regular time, set one small task, and work for a clear block of time. Twenty to forty minutes is enough for a short review or a difficult problem.

Take a short break, then decide what you will work on next. At the end of the week, keep the sessions that helped and change the ones you kept skipping. A plan you can repeat is more useful than a packed timetable.'
WHERE title = 'Build a Study Routine That Actually Works';

UPDATE posts
SET content = 'Closed-book recall is a useful way to check what you remember. After studying a topic, put your notes aside and explain it in your own words or answer a few questions.

Mark the points you struggled to remember, check the notes, and return to those points later. This also shows you which parts need another look instead of giving you a false sense of familiarity.'
WHERE title = 'The Power of Retrieval Practice';

UPDATE posts
SET content = 'Scientific thinking starts with careful observation. Describe what you see, separate it from an assumption, and turn the question into something that can be tested.

Make an explanation, write down what result would support it, and compare that expectation with evidence. If the result is different, review the explanation. A result that changes your answer is still useful.'
WHERE title = 'How to Think Like a Scientist';

UPDATE posts
SET content = 'It is normal for attention to drop during a long study session. A short break can help you start the next task with a clearer mind.

Use the break to stand, stretch, drink water, or look away from the screen. Avoid opening a feed you may spend too long in. Before returning, decide the exact first step you will take.'
WHERE title = 'Small Breaks, Better Focus';
