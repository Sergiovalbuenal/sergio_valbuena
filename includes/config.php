<?php
/**
 * Configuración general del sitio
 * 
 * @package Portfolio
 * @author Sergio Valbuena
 * @version 1.0
 */

// Prevenir acceso directo
if (!defined('PORTFOLIO_INIT')) {
    define('PORTFOLIO_INIT', true);
}

// Constantes del sitio
define('SITE_TITLE', 'Sergio Valbuena - Portafolio Profesional');
define('SITE_DESCRIPTION', 'Portafolio profesional de Sergio Leandro Valbuena Loaiza - Ingeniero de Sistemas en formación');
define('SITE_AUTHOR', 'Sergio Leandro Valbuena Loaiza');
define('SITE_KEYWORDS', 'portafolio, curriculum, sistemas, desarrollo web, técnico, programador');

// Configuración de zona horaria
date_default_timezone_set('America/Bogota');

/**
 * Carga los datos del CV desde el archivo de datos
 * 
 * @return array Array asociativo con todos los datos del CV
 */
function getCV() {
    $cvDataFile = __DIR__ . '/../data/cv_data.php';
    
    if (!file_exists($cvDataFile)) {
        error_log("Error: No se encontró el archivo de datos del CV en: {$cvDataFile}");
        return [];
    }
    
    return include $cvDataFile;
}

/**
 * Calcula la edad a partir de una fecha de nacimiento
 * 
 * @param string $fechaNacimiento Fecha de nacimiento en formato válido
 * @return int|null Edad en años o null si la fecha es inválida
 */
function calcularEdad($fechaNacimiento) {
    try {
        $nacimiento = new DateTime($fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($nacimiento);
        return $edad->y;
    } catch (Exception $e) {
        error_log("Error al calcular edad: " . $e->getMessage());
        return null;
    }
}

/**
 * Formatea una fecha al español
 * 
 * @param string $fecha Fecha a formatear
 * @return string Fecha formateada en español
 */
function formatearFecha($fecha) {
    $meses = [
        'January' => 'Enero',
        'February' => 'Febrero',
        'March' => 'Marzo',
        'April' => 'Abril',
        'May' => 'Mayo',
        'June' => 'Junio',
        'July' => 'Julio',
        'August' => 'Agosto',
        'September' => 'Septiembre',
        'October' => 'Octubre',
        'November' => 'Noviembre',
        'December' => 'Diciembre'
    ];
    
    $timestamp = strtotime($fecha);
    if ($timestamp === false) {
        return $fecha;
    }
    
    $fecha_en = date('F Y', $timestamp);
    return strtr($fecha_en, $meses);
}

/**
 * Sanitiza una cadena para prevenir XSS
 * 
 * @param string $string Cadena a sanitizar
 * @return string Cadena sanitizada
 */
function sanitize($string) {
    if (!is_string($string)) {
        return '';
    }
    
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Obtiene el año actual
 * 
 * @return string Año actual en formato Y
 */
function getCurrentYear() {
    return date('Y');
}
