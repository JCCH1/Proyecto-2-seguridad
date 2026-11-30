<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = trim( $_REQUEST[ 'ip' ] );

	// FIX: validar que sea una IP válida (rechaza inyecciones)
	if( filter_var( $target, FILTER_VALIDATE_IP ) === false ) {
		echo "<pre>Entrada invalida: debe ser una direccion IP valida.</pre>";
	} else {
		// FIX: escapar el argumento para el shell (defensa en profundidad)
		$target = escapeshellarg( $target );

		if( stristr( php_uname( 's' ), 'Windows NT' ) ) {
			$cmd = shell_exec( 'ping ' . $target );
		} else {
			$cmd = shell_exec( 'ping -c 4 ' . $target );
		}

		echo "<pre>{$cmd}</pre>";
	}
}

?>
