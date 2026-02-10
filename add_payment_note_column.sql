ALTER TABLE `payments` 
ADD COLUMN `payment_note` TEXT NULL 
COMMENT 'Notes about the payment' 
AFTER `payment_method`; 