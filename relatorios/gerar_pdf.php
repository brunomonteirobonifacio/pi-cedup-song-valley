<?php
include "pdf.php";

if (isset($_POST['hidden_html']) && $_POST['hidden_html'] != '') {
    $file_name = 'relatorio_' . $_POST['table_name'] . '.pdf';
    $html = '<link rel="stylesheet" href="bootstrap.min.css">';
    $html .= $_POST['hidden_html'];

    $pdf = new Pdf();
    $pdf->load_html($html);
    $pdf->render();
    $pdf->stream($file_name, array("Attachment" => false));
}
