<?php
require('lib/fpdf.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];
    $about = $_POST['about'];

    // Create a PDF instance
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);

    // Title
    $pdf->Cell(200, 10, "Curriculum Vitae", 0, 1, 'C');
    $pdf->Ln(10);

    // Name and Contact
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(200, 10, $name, 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(200, 10, "Email: " . $email, 0, 1);
    $pdf->Cell(200, 10, "Phone: " . $phone, 0, 1);
    $pdf->Ln(10);

    // About Me
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(200, 10, "About Me", 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 10, $about);
    $pdf->Ln(5);

    // Education
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(200, 10, "Education", 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 10, $education);
    $pdf->Ln(5);

    // Experience
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(200, 10, "Experience", 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 10, $experience);
    $pdf->Ln(5);

    // Skills
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(200, 10, "Skills", 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 10, $skills);

    // Output PDF
    $file_name = 'cv_' . time() . '.pdf';
    $pdf->Output('F', $file_name);

    // Provide download link
    echo "<h2>Your CV has been generated!</h2>";
    echo "<a href='$file_name' download>Download CV</a>";
}
?>
