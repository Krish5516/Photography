<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role_model extends MY_Model {
    
    protected $table = 'roles';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Check if a role has a specific permission
    public function has_permission($role_id, $permission) {
        $role = $this->get($role_id);
        
        if (!$role) {
            return FALSE;
        }
        
        $permissions = json_decode($role->permissions, TRUE);
        
        // Admin role with all permissions
        if (isset($permissions['all']) && $permissions['all'] === TRUE) {
            return TRUE;
        }
        
        // Parse permission string (e.g., 'clients.view')
        $permission_parts = explode('.', $permission);
        
        // Check if the module exists in permissions
        if (count($permission_parts) == 1) {
            // Just checking for module access
            return isset($permissions[$permission_parts[0]]) && $permissions[$permission_parts[0]] === TRUE;
        } else if (count($permission_parts) == 2) {
            // Check for specific action within module
            $module = $permission_parts[0];
            $action = $permission_parts[1];
            
            return isset($permissions[$module][$action]) && $permissions[$module][$action] === TRUE;
        }
        
        return FALSE;
    }
    
    // Get all roles with employee counts
    public function get_all_with_counts() {
        $this->db->select('r.*, COUNT(e.id) as employee_count');
        $this->db->from('roles r');
        $this->db->join('employees e', 'r.id = e.role_id', 'left');
        $this->db->group_by('r.id');
        $this->db->order_by('r.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Update role permissions
    public function update_permissions($role_id, $permissions) {
        $this->db->where('id', $role_id);
        $this->db->update($this->table, array('permissions' => json_encode($permissions)));
        return $this->db->affected_rows();
    }
} 