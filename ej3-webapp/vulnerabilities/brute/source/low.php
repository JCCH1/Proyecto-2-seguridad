<?php

if( isset( $_GET[ 'Login' ] ) ) {
	$user = $_GET[ 'username' ];
	$pass = $_GET[ 'password' ];

	// FIX: consulta parametrizada + verificacion con bcrypt (nunca MD5 plano)
	$stmt = mysqli_prepare( $GLOBALS["___mysqli_ston"], "SELECT user, password, avatar FROM users WHERE user = ?" );
	mysqli_stmt_bind_param( $stmt, "s", $user );
	mysqli_stmt_execute( $stmt );
	$result = mysqli_stmt_get_result( $stmt );
	$row = mysqli_fetch_assoc( $result );

	// password_verify compara contra el hash bcrypt almacenado
	if( $row && password_verify( $pass, $row['password'] ) ) {
		echo "<p>Welcome to the password protected area " . htmlspecialchars( $user ) . "</p>";
		echo "<img src=\"" . htmlspecialchars( $row['avatar'] ) . "\" />";
	} else {
		echo "<pre><br />Username and/or password incorrect.</pre>";
	}

	mysqli_stmt_close( $stmt );
}

?>
