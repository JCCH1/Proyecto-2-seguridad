<?php

if( isset( $_POST[ 'btnSign' ] ) ) {
	// Get input
	$message = trim( $_POST[ 'mtxMessage' ] );
	$name    = trim( $_POST[ 'txtName' ] );

	// FIX: escapar HTML para evitar XSS almacenado
	$message = htmlspecialchars( $message );
	$name    = htmlspecialchars( $name );

	// Sanitizar para la BD (contra SQLi)
	$message = mysqli_real_escape_string( $GLOBALS["___mysqli_ston"], $message );
	$name    = mysqli_real_escape_string( $GLOBALS["___mysqli_ston"], $name );

	// Update database
	$query  = "INSERT INTO guestbook ( comment, name ) VALUES ( '$message', '$name' );";
	$result = mysqli_query( $GLOBALS["___mysqli_ston"], $query ) or die( '<pre>' . mysqli_error( $GLOBALS["___mysqli_ston"] ) . '</pre>' );
}

?>
