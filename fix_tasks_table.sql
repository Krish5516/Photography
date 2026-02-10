-- SQL Script to fix the tasks table structure
-- Check if assigned_by column exists, if not add it
SET @columnExists = 0;
SELECT COUNT(*) INTO @columnExists 
FROM information_schema.columns 
WHERE table_schema = DATABASE() 
AND table_name = 'tasks' 
AND column_name = 'assigned_by';

-- If the column doesn't exist, add it
SET @addColumnSQL = IF(@columnExists = 0, 
                      'ALTER TABLE tasks ADD COLUMN assigned_by INT NULL AFTER created_by;', 
                      'SELECT "Column already exists" AS message;');
PREPARE stmt FROM @addColumnSQL;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Create temp views for task queries to work with either column
-- This will make the transition smooth while code is being updated
DROP VIEW IF EXISTS tasks_view;
CREATE VIEW tasks_view AS
SELECT 
    t.*,
    t.created_by AS assigned_by_column
FROM 
    tasks t;

-- Update any existing views or indices referencing assigned_by
-- This is a placeholder - add specific statements if necessary 