ALTER TABLE Course
  ADD COLUMN IF NOT EXISTS Title VARCHAR(100) NOT NULL DEFAULT '' AFTER CourseID;

UPDATE Course SET Title = 'HTML Basics' WHERE CourseID = 1 AND Title = '';
UPDATE Course SET Title = 'CSS Basics' WHERE CourseID = 2 AND Title = '';
UPDATE Course SET Title = 'CSS Layout' WHERE CourseID = 3 AND Title = '';
UPDATE Course SET Title = 'JavaScript Basics' WHERE CourseID = 4 AND Title = '';
UPDATE Course SET Title = 'PHP Basics' WHERE CourseID = 5 AND Title = '';
UPDATE Course SET Title = 'Database Design with MySQL' WHERE CourseID = 6 AND Title = '';
