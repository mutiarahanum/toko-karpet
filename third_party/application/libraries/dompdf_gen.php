<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'dompdf/autoload.inc.php'; // Pastikan jalur ini benar

use Dompdf\Dompdf;
use Dompdf\Options;

class Dompdf_gen {
    protected $dompdf;

    public function __construct() {
        // Set options untuk DOMPDF
        $options = new Options();
        $options->set('defaultFont', 'Courier');
        $this->dompdf = new Dompdf($options); // Inisialisasi objek Dompdf
    }

    public function loadHtml($html) {
        $this->dompdf->loadHtml($html);
    }

    public function setPaper($size, $orientation) {
        $this->dompdf->setPaper($size, $orientation);
    }

    public function render() {
        $this->dompdf->render();
    }

    public function stream($filename = "document.pdf", $options = []) {
        $this->dompdf->stream($filename, $options);
    }
}