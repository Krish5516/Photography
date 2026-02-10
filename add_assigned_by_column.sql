-- SQL script to add the missing assigned_by column to the tasks table
ALTER TABLE tasks ADD COLUMN assigned_by INT NULL AFTER created_by;
ALTER TABLE tasks ADD CONSTRAINT fk_tasks_assigned_by FOREIGN KEY (assigned_by) REFERENCES employees(id) ON DELETE SET NULL; 