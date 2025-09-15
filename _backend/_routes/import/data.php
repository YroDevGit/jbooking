<?php //route: import/data

use PhpOffice\PhpSpreadsheet\IOFactory;
use Classes\Request;
use Classes\Response;

try {
    $fileTmpPath = Request::file("file", "tmp_name");
    if (!$fileTmpPath) {
        Response::code(404)->message("File not found")->send();
    }

    // Load the Excel file
    $spreadsheet = IOFactory::load($fileTmpPath);
    $worksheet = $spreadsheet->getActiveSheet();

    $arr = [];
    foreach ($worksheet->getRowIterator() as $row) {
        $rowData = [];
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        foreach ($cellIterator as $cell) {
            $rowData[] = $cell->getValue();
        }
        $arr[] = $rowData; 
    }

    Response::code(200)->data($arr)->send();

} catch (Exception $e) {
    Response::code(500)->message("Error loading file: " . $e->getMessage())->send();
}
