<?php

include_once("invoice/printer.php");
include_once("pdf/printer.php");

// $pdfPrinter = new App\pdf\printer();
// $invoicePrinter = new App\invoice\Printer();

use App\pdf\Printer as PDFPrinter;
use App\invoice\Printer as InvoicePrinter;
$pdfPrinter = new PDFPrinter();
$invoicePrinter = new InvoicePrinter();
$invoicePrinter->print();
$pdfPrinter->print();