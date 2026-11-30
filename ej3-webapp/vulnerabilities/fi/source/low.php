<?php

// Get the page to display
$file = $_GET[ 'page' ];

// FIX: whitelist de archivos permitidos (evita LFI y path traversal)
$allowed = array( "include.php", "file1.php", "file2.php", "file3.php" );
if( !in_array( $file, $allowed, true ) ) {
	echo "ERROR: Archivo no permitido.";
	exit;
}

?>
