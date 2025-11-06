<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="jquery-3.7.1.min.js"></script>
</head>
<body>
<form id="register" novalidate class="container" method="post" action="form_control/register_form.php">
    <div class="mb-3">
        <h2>Registrace</h2>

        <label for="firstname" class="form-label">Jméno:</label>
        <input name="firstname" type="text" class="form-control" id="firstname" required="required">
        <div class="invalid-feedback" id="nameError">
            Jméno je menší jak 3 znaky
        </div>
    </div>
    <div class="mb-3">
        <label for="lastname" class="form-label">Přijmení:</label>
        <input name="lastname" type="text" class="form-control" id="lastname" required="required">
        <div class="invalid-feedback" id="nameError">
            Přijmení je menší jak 3 znaky
        </div>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input name="email" type="text" class="form-control" id="email" required="required">
        <div class="invalid-feedback" id="emailError">
            Nejedná se o emailovou adresu
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Heslo:</label>
        <input name="password" type="password" class="form-control" id="password" required="required">

    </div>
    <div class="mb-3">
        <label for="password_again" class="form-label">Heslo znovu:</label>
        <input name="password_again" type="password" class="form-control" id="password_again" required="required">
        <div class="invalid-feedback" id="samePasswordError">
            Hesla nejsou shodná
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Registrovat</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<!--
<script src="verification-jquery.js"></script>
-->
</body>
</html>