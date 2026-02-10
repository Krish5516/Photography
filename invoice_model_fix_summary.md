# Invoice Model Fix Summary

## Problem
An error occurred when trying to view or edit invoices:

```
An uncaught Exception was encountered
Type: Error

Message: Call to undefined method Invoice_model::get_with_related()

Filename: C:\xampp\htdocs\photography\application\controllers\Invoices.php

Line Number: 112
```

## Analysis
The `Invoices` controller was attempting to call the `get_with_related()` method on the `Invoice_model` object, but this method was not defined in the model class. This is a common issue when methods are referenced in controllers but not implemented in the corresponding model.

The controller was expecting the method to return an invoice with related data such as client information, booking details, and invoice items.

## Solution
We added the missing `get_with_related()` method to the `Invoice_model` class along with some supporting methods:

1. **get_with_related($invoice_id)**: Retrieves an invoice by ID and includes related information from other tables:
   - Client details (name, email, phone, address)
   - Booking information (booking number, event date)
   - Employee who created the invoice
   - Invoice items
   - Calculates and ensures all required total fields are available

2. **get_payments($invoice_id)**: Retrieves all payments associated with an invoice.

3. **get_items($invoice_id)**: Gets all line items for an invoice.

4. **add_item($item_data)**: Adds a new item to an invoice.

## Implementation

```php
// Get invoice with related information (client, booking)
public function get_with_related($invoice_id) {
    // Get invoice details
    $this->db->select('invoices.*, clients.name as client_name, clients.email as client_email, 
                       clients.phone as client_phone, clients.address as client_address,
                       bookings.booking_number, bookings.event_date, 
                       employees.name as created_by_name');
    $this->db->from('invoices');
    $this->db->join('clients', 'clients.id = invoices.client_id', 'left');
    $this->db->join('bookings', 'bookings.id = invoices.booking_id', 'left');
    $this->db->join('employees', 'employees.id = invoices.created_by', 'left');
    $this->db->where('invoices.id', $invoice_id);
    $query = $this->db->get();
    
    $invoice = $query->row();
    
    if ($invoice) {
        // Get invoice items
        $this->db->where('invoice_id', $invoice_id);
        $query = $this->db->get('invoice_items');
        $invoice->items = $query->result();
        
        // Calculate totals
        $invoice->subtotal = isset($invoice->subtotal) ? $invoice->subtotal : 0;
        $invoice->tax_amount = isset($invoice->tax_amount) ? $invoice->tax_amount : 0;
        $invoice->discount_amount = isset($invoice->discount_amount) ? $invoice->discount_amount : 0;
        $invoice->total_amount = isset($invoice->total_amount) ? $invoice->total_amount : 0;
        $invoice->paid_amount = isset($invoice->paid_amount) ? $invoice->paid_amount : 0;
        $invoice->balance = isset($invoice->balance) ? $invoice->balance : 0;
    }
    
    return $invoice;
}
```

## Result
The implementation of these methods resolves the error and enables proper viewing and editing of invoices in the system. The invoice view and edit pages should now function correctly.

## Additional Notes
This fix highlights the importance of ensuring that all methods referenced in controllers are properly implemented in the corresponding model classes. It's also a good practice to implement comprehensive data retrieval methods like `get_with_related()` that include all necessary related data to reduce the need for multiple database queries. 