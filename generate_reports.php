<?php
require 'vendor/autoload.php';
use PhpOffice\PhpWord\TemplateProcessor;

// Load the existing Word document template
$templatePath = 'assets/data/template.docx'; // Replace with the actual path to your template file
$templateProcessor = new TemplateProcessor($templatePath);

// Set the text to be added to the document
$text = 'Lorem ipsum dolor sit amet, consectetur <w:br/>adipiscing elit.';

// Add the text to the body of the document
$templateProcessor->setValue('body', $text);

// Save the modified document
$outputPath = 'assets/data/output.docx'; // Replace with the desired path and filename for the output file
try {
    $templateProcessor->saveAs($outputPath);
    echo "Modified document saved successfully. File saved as: $outputPath";
} catch (Exception $e) {
    echo "Error saving document: " . $e->getMessage();
}
?>