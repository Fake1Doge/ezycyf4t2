<!-- BUTANG TUKAR SAIZ & WARNA -->
<button onClick="zoomIn()">A</button>
<button onClick="zoomOut()">a</button>
<button id= "color">WARNA</button>
<button onClick="reset()">RESET</button>
<!-- WARNA-->
<script>
document.getElementById('color').onclick = changeColor;
<!-- tukar warna di sini -->
var currentColor = "black";
function changeColor() {
    if(currentColor == "black"){
        document.body.style.color = "blue";
        currentColor = "blue";
    }else if(currentColor == "blue") {
        document.body.style.color = "red";
        currentColor = "red";
    } else {
        document.body.style.color = "black";
        currentColor = "black";
    }
}
</script>
<!-- CODING SAIZ -->
<script>
var fontSize = 1;
function zoomIn() {
    fontSize += 0.1;
    document.body.style.fontSize = fontSize + "em";
}
function zoomOut() {
    fontSize -= 0.1;
    document.body.style.fontSize = fontSize + "em";
}
</script>
<script>
function reset() {
    document.body.style.color = "black";
    document.body.style.fontSize = "";
    currentColor = "black";
    fontSize = 1;
}
</script>