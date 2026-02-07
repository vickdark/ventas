<?php
require_once('../vendor/autoload.php');
include('../app/config.php');
include('../layout/sesion.php');

$nro_venta = $_GET['nro_venta'];
$id_cliente = $_GET['id_cliente'];

// Traer datos de la venta y cliente
$sql_venta = "SELECT v.*, c.nombre_cliente, c.nit_ci_cliente, c.celular_cliente, c.email_cliente 
              FROM tb_ventas as v 
              INNER JOIN tb_clientes as c ON v.id_cliente = c.id_cliente 
              WHERE v.nro_venta = '$nro_venta' AND v.id_cliente = '$id_cliente'";
$query_venta = $pdo->prepare($sql_venta);
$query_venta->execute();
$venta = $query_venta->fetch(PDO::FETCH_ASSOC);

// Traer detalles del carrito
$sql_carrito = "SELECT car.cantidad, car.id_producto, alm.nombre, alm.precio_venta, alm.codigo 
                FROM tb_carrito as car 
                INNER JOIN tb_almacen as alm ON car.id_producto = alm.id_producto 
                WHERE car.nro_venta = '$nro_venta'";
$query_carrito = $pdo->prepare($sql_carrito);
$query_carrito->execute();
$carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);


// Crear PDF class custom
class MYPDF extends TCPDF {
    //Page header
    public function Header() {
       // Logo
       // $image_file = K_PATH_IMAGES.'logo_example.jpg';
       // $this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
       // Set font
       // $this->SetFont('helvetica', 'B', 20);
       // Title
       // $this->Cell(0, 15, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// create new PDF document
$pdf = new MYPDF('P', 'mm', array(80, 200), true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema de Ventas');
$pdf->SetTitle('Comprobante de Venta');
$pdf->SetSubject('Comprobante');
$pdf->SetKeywords('TCPDF, PDF, venta, comprobante');

// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(5, 5, 5);
$pdf->SetHeaderMargin(0);
$pdf->SetFooterMargin(0);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 5);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set font
$pdf->SetFont('helvetica', '', 9);

// add a page
$pdf->AddPage();

// Contenido HTML
$html = '
<table style="font-size: 10px">
    <tr>
        <td style="text-align: center">
            <b style="font-size: 14px">SISTEMA DE VENTAS</b><br>
            <b style="font-size: 11px">"NOMBRE DE TU EMPRESA"</b><br>
            Dirección: Calle Principal #123<br>
            Teléfono: 123456789<br>
            Email: contacto@tuempresa.com<br>
            ------------------------------------------------
        </td>
    </tr>
    <tr>
        <td>
            <b>COMPROBANTE DE VENTA</b><br>
            <b>Nro Venta:</b> '.$venta['nro_venta'].'<br>
            <b>Fecha:</b> '.date('d/m/Y H:i', strtotime($venta['fyh_creacion'])).'<br>
            ------------------------------------------------<br>
            <b>DATOS DEL CLIENTE</b><br>
            <b>Cliente:</b> '.$venta['nombre_cliente'].'<br>
            <b>NIT/CI:</b> '.$venta['nit_ci_cliente'].'<br>
            <b>Tipo Pago:</b> '.$venta['tipo_pago'].'<br>
            ------------------------------------------------
        </td>
    </tr>
</table>

<table style="font-size: 10px" border="0">
    <thead>
        <tr style="background-color: #f2f2f2">
            <th width="35%"><b>Producto</b></th>
            <th width="15%" style="text-align: center"><b>Cant</b></th>
            <th width="25%" style="text-align: right"><b>P.Unit</b></th>
            <th width="25%" style="text-align: right"><b>SubTotal</b></th>
        </tr>
    </thead>
    <tbody>
    ';
    
$total_calculado = 0;
foreach ($carrito_datos as $producto) {
    $subtotal = $producto['cantidad'] * $producto['precio_venta'];
    $total_calculado += $subtotal;
    $html .= '
        <tr>
            <td>'.$producto['nombre'].'</td>
            <td style="text-align: center">'.$producto['cantidad'].'</td>
            <td style="text-align: right">$ '.number_format($producto['precio_venta'],0).'</td>
            <td style="text-align: right">$ '.number_format($subtotal,0).'</td>
        </tr>
    ';
}

$html .= '
    <tr>
        <td colspan="4">------------------------------------------------</td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: right; font-size: 12px"><b>TOTAL A PAGAR:</b></td>
        <td style="text-align: right; font-size: 12px"><b>$ '.number_format($total_calculado,0).'</b></td>
    </tr>
    <tr>
        <td colspan="4"><br>------------------------------------------------</td>
    </tr>
</table>

<table style="font-size: 9px; text-align: center">
    <tr>
        <td>
            <br>
            <b>¡GRACIAS POR SU PREFERENCIA!</b><br>
            Estimado cliente, verifique su mercancía.<br>
            No se aceptan devoluciones después de 24 hrs.<br>
            <br>
        </td>
    </tr>
</table>
';

// Definir el estilo del QR
$style = array(
    'border' => 0,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, //array(255,255,255)
    'module_width' => 1, // width of a single module in points
    'module_height' => 1 // height of a single module in points
);

// Generar QR con URL de validación
$qr_content = $URL . "/validar_venta.php?nro=" . $venta['nro_venta'];

// Escribir el HTML
$pdf->writeHTML($html, true, false, true, false, '');

// Añadir el QR al final
$pdf->write2DBarcode($qr_content, 'QRCODE,L', 25, $pdf->GetY(), 30, 30, $style, 'N');


//Close and output PDF document
$pdf->Output('comprobante_venta_'.$nro_venta.'.pdf', 'I');
