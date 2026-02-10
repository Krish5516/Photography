# Database Fix Instructions

The error message indicates a column `assigned_by` is missing in the `tasks` table. There are two ways to fix this issue:

## Option 1: Run the Fix Script (Recommended)

1. Upload the included `fix_database.php` script to your web server
2. Navigate to `http://your-site.com/fix_database.php` to execute the script
3. You should see a success message when the column is added

## Option 2: Manual SQL Fix in phpMyAdmin

1. Log in to phpMyAdmin
2. Select your photography database
3. Go to the SQL tab and run the following commands:

```sql
-- Add the missing column
ALTER TABLE tasks ADD COLUMN assigned_by INT NULL AFTER created_by;

-- Add foreign key constraint
ALTER TABLE tasks 
ADD CONSTRAINT fk_tasks_assigned_by 
FOREIGN KEY (assigned_by) 
REFERENCES employees(id) 
ON DELETE SET NULL;

-- Set assigned_by equal to created_by for existing records
UPDATE tasks SET assigned_by = created_by;
```

## Code Changes Made

The following code changes have been made to ensure compatibility:

1. Updated `Task_model->get_all_with_related()` to join with `employees e2` on `t.created_by` instead of `t.assigned_by`
2. Added handling in the `Task_model->create()` method to copy `created_by` value to `assigned_by` when creating new tasks
3. Updated `Tasks` controller to use `created_by` instead of `assigned_by` when creating new tasks

After applying these changes, the system will work whether you've added the new column or not, allowing for a smooth transition. 