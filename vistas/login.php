<div class="main-container">

	<form class="box login" action="" method="POST" autocomplete="off">
		<h5 class="title is-5 has-text-centered is-uppercase">Sistema de inventario</h5>

		<div class="field">
			<label class="label">Usuario</label>
			<div class="control">
				<input class="input" type="text" name="login_usuario" pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required>
					<!-- 
					El atributo pattern="[a-zA-Z0-9]{4,20}" define una expresión regular que valida un campo de entrada.

					[a-zA-Z0-9]: Acepta letras (mayúsculas y minúsculas) y números.
					{4,20}: Limita la longitud del valor entre 4 y 20 caracteres. -->
			</div>
		</div>

		<div class="field">
			<label class="label">Clave</label>
			<div class="control">
				<input class="input" type="password" name="login_clave" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
			</div>
		</div>

		<p class="has-text-centered mb-4 mt-3">
			<button type="submit" class="button is-info is-rounded">Iniciar sesion</button>
		</p>

		<?php
		if (isset($_POST['login_usuario']) && isset($_POST['login_clave'])) {
			require_once "./php/main.php";
			require_once "./php/iniciar_sesion.php";
		}
		?>
	</form>


</div>