<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {
    
    protected $settings_table = 'settings';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get company information for invoices and other documents
     * 
     * @return object Company information
     */
    public function get_company_info() {
        // Default company information if not configured in database
        $default_info = (object) [
            'company_name' => 'Your Photography Company',
            'address' => '123 Photography Lane\nCity, State 12345',
            'phone' => '(123) 456-7890',
            'email' => 'info@yourphotography.com',
            'website' => 'www.yourphotography.com',
            'logo' => 'assets/images/logo.png',
            'tax_number' => '123-45-6789'
        ];
        
        // Try to get from settings table if available
        $this->db->where('setting_key', 'company_info');
        $query = $this->db->get($this->settings_table);
        $result = $query->row();
        
        if ($result && !empty($result->setting_value)) {
            try {
                $company_info = json_decode($result->setting_value);
                return $company_info;
            } catch (Exception $e) {
                // If there's an error parsing the JSON, return default
                return $default_info;
            }
        }
        
        return $default_info;
    }
    
    /**
     * Get a specific setting value
     * 
     * @param string $key The setting key
     * @param mixed $default Default value if setting not found
     * @return mixed Setting value or default
     */
    public function get($key, $default = NULL) {
        $this->db->where('setting_key', $key);
        $query = $this->db->get($this->settings_table);
        $result = $query->row();
        
        if ($result) {
            return $result->setting_value;
        }
        
        return $default;
    }
    
    /**
     * Save a setting
     * 
     * @param string $key Setting key
     * @param mixed $value Setting value
     * @return bool Success or failure
     */
    public function save($key, $value) {
        // Check if setting exists
        $this->db->where('setting_key', $key);
        $query = $this->db->get($this->settings_table);
        
        if ($query->num_rows() > 0) {
            // Update existing
            $this->db->where('setting_key', $key);
            return $this->db->update($this->settings_table, ['setting_value' => $value]);
        } else {
            // Insert new
            return $this->db->insert($this->settings_table, [
                'setting_key' => $key,
                'setting_value' => $value,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
} 