<h3>LOG MASUK</h3>
<form method="post" action="signin_semak.php">
<div>
Nom KP:<br>
<!--<input type="text"
name="id" placeholder="TAIP DI SINI"
maxLength="50" size="15%" required autofocus /> -->
<input type="text" name="id" placeholder="Taipkan 12 Digit nombor KP" pattern="[0-9]{12}"
oninvalid="this.setCustomValidity('Sistem hanya menerima 12 digit nombor KP. Sila taip semula.')"
oninput="this.setCustomValidity('')" size="22%" required>
<br>
Katalaluan:<br>
<input type="password" id="password" name="password"
placeholder="******" size="22%" required />
<br>
<label>
<input type="checkbox" onclick="togglePasswordVisibility()">Tunjukkan kata laluan
</label>
</div>
<br>
<div>
<button name="hantar" type="submit">LOGIN</button>
<button type="reset">RESET</button>
</div>
</form>
<!-- Tunjukkan kata laluan -->
<script>
function togglePasswordVisibility() {
    var passwordField = document.getElementById("password");

    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
</script>