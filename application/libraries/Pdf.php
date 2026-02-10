<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Include the main TCPDF library
require_once(APPPATH . 'libraries/tcpdf/tcpdf.php');

class Pdf extends TCPDF {
    
    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
    
    /**
     * Generate a PDF from a view
     *
     * @param string $view View to load for PDF content
     * @param array $data Data to pass to the view
     * @param string $filename Filename to use (without .pdf)
     * @param string $paper_size Paper size (e.g., 'A4', 'Letter')
     * @param string $orientation Page orientation ('P' for portrait or 'L' for landscape)
     * @param string $mode Output mode ('I' for inline, 'D' for download, 'F' for file save)
     * @param string $save_path Optional path to save the file
     * @return void
     */
    public function generate($view, $data = array(), $filename = '', $paper_size = 'A4', $orientation = 'P', $mode = 'I', $save_path = '') {
        $CI =& get_instance();
        
        // Load view into content
        $html = $CI->load->view($view, $data, true);
        
        // Set document information
        $this->SetCreator('Photography Management System');
        $this->SetAuthor('Photography Studio');
        $this->SetTitle('Invoice');
        $this->SetSubject('Invoice');
        $this->SetKeywords('Invoice, Photography');
        
        // Set default header data
        $this->setPrintHeader(false);
        $this->setPrintFooter(true);
        
        // Set default monospaced font
        $this->SetDefaultMonospacedFont('courier');
        
        // Set margins
        $this->SetMargins(15, 15, 15);
        
        // Set auto page breaks
        $this->SetAutoPageBreak(true, 15);
        
        // Set image scale factor
        $this->setImageScale(1.25);
        
        // Set some language-dependent strings
        $this->setLanguageArray(array('a_meta_charset' => 'UTF-8'));
        
        // Add a page
        $this->AddPage($orientation, $paper_size);
        
        // Write the HTML content
        $this->writeHTML($html, true, false, true, false, '');
        
        // Close and output PDF document
        if (!empty($save_path)) {
            // Save to file
            $this->Output($save_path, 'F');
            return true;
        } else {
            // Output to browser
            $this->Output($filename . '.pdf', $mode);
            exit;
        }
    }
} 

/* 
INSTALLATION INSTRUCTIONS FOR TCPDF:

1. Using Composer (recommended):
   - Run: composer require tecnickcom/tcpdf
   - Then update this file to use the composer autoload

2. Manual installation:
   - Download TCPDF from https://github.com/tecnickcom/TCPDF/releases
   - Extract to application/third_party/tcpdf
   - Uncomment the line below:
*/

// require_once(APPPATH . 'third_party/tcpdf/tcpdf.php'); 