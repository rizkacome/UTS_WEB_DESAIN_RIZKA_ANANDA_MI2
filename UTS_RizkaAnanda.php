<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Pemesanan Makanan Online</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:linear-gradient(135deg,#1e3c72,#2a5298);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:30px;

}

.container{

width:100%;
max-width:1000px;
background:white;
border-radius:20px;
overflow:hidden;
box-shadow:0 20px 40px rgba(0,0,0,.3);

}

.header{

background:#ff5722;
color:white;
padding:25px;
text-align:center;

}

.header h1{
font-size:30px;
}

.content{

display:grid;
grid-template-columns:1fr 1fr;

}

.form{

padding:30px;
background:#fafafa;

}

.output{

padding:30px;

}

.input-group{

margin-bottom:18px;

}

label{

font-weight:600;
display:block;
margin-bottom:8px;

}

input,select,textarea{

width:100%;
padding:12px;
border-radius:10px;
border:1px solid #ccc;
font-size:15px;

}

button{

width:100%;
padding:15px;
border:none;
background:#ff5722;
color:white;
font-size:18px;
border-radius:10px;
cursor:pointer;
transition:.3s;

}

button:hover{

background:#e64a19;

}

.hasil{

background:#f7f7f7;
padding:15px;
margin-top:10px;
border-radius:10px;
border-left:5px solid #ff5722;

}

.hasil p{

margin:8px 0;

}

h2{

margin-bottom:20px;
color:#ff5722;

}

@media(max-width:800px){

.content{

grid-template-columns:1fr;

}

}

</style>
</head>

<body>

<div class="container">

<div class="header">
<h1>🍽 Sistem Pemesanan Makanan Online</h1>
<p>UTS Pemrograman Web</p>
</div>

<div class="content">

<div class="form">

<h2>Input Pesanan</h2>

<div class="input-group">
<label>Nama Pelanggan</label>
<input type="text" id="nama">
</div>

<div class="input-group">
<label>Alamat</label>
<textarea id="alamat"></textarea>
</div>

<div class="input-group">
<label>Pilihan Menu</label>

<select id="menu">

<option value="20000">Ayam Geprek - Rp20.000</option>
<option value="18000">Nasi Goreng - Rp18.000</option>
<option value="15000">Mie Ayam - Rp15.000</option>

</select>

</div>

<div class="input-group">

<label>Pilihan Minuman</label>

<select id="minuman">

<option value="5000">Es Teh - Rp5.000</option>
<option value="10000">Jus Jeruk - Rp10.000</option>
<option value="3000">Air Mineral - Rp3.000</option>

</select>

</div>

<div class="input-group">

<label>Jumlah Pesanan</label>

<input type="number" id="jumlah" value="1">

</div>

<div class="input-group">

<label>Metode Pembayaran</label>

<select id="bayar">

<option>Transfer Bank</option>
<option>COD</option>
<option>E-Wallet</option>

</select>

</div>

<button onclick="hitung()">Hitung Total</button>

</div>

<div class="output">

<h2>Output</h2>

<div class="hasil">

<p><b>Nama :</b> <span id="oNama">-</span></p>

<p><b>Alamat :</b> <span id="oAlamat">-</span></p>

<p><b>Menu :</b> <span id="oMenu">-</span></p>

<p><b>Minuman :</b> <span id="oMinuman">-</span></p>

<p><b>Jumlah :</b> <span id="oJumlah">-</span></p>

<p><b>Pembayaran :</b> <span id="oBayar">-</span></p>

<hr>

<p><b>Total Makanan :</b> Rp <span id="oMakanan">0</span></p>

<p><b>Total Minuman :</b> Rp <span id="oMinumanTotal">0</span></p>

<p><b>Total Belanja :</b> Rp <span id="oBelanja">0</span></p>

<p><b>Diskon :</b> Rp <span id="oDiskon">0</span></p>

<p style="font-size:20px;color:red;">
<b>Total Bayar :</b> Rp <span id="oBayarTotal">0</span>
</p>

</div>

</div>

</div>

</div>

<script>

function hitung(){

let nama=document.getElementById("nama").value;
let alamat=document.getElementById("alamat").value;

let menu=document.getElementById("menu");
let hargaMenu=parseInt(menu.value);
let namaMenu=menu.options[menu.selectedIndex].text;

let minuman=document.getElementById("minuman");
let hargaMinuman=parseInt(minuman.value);
let namaMinuman=minuman.options[minuman.selectedIndex].text;

let jumlah=parseInt(document.getElementById("jumlah").value);

let pembayaran=document.getElementById("bayar").value;

let totalMakanan=hargaMenu*jumlah;
let totalMinuman=hargaMinuman*jumlah;

let totalBelanja=totalMakanan+totalMinuman;

let diskon=0;

if(totalBelanja>100000){

diskon=totalBelanja*0.15;

}
else if(totalBelanja>=50000){

diskon=totalBelanja*0.10;

}

let totalBayar=totalBelanja-diskon;

document.getElementById("oNama").innerHTML=nama;
document.getElementById("oAlamat").innerHTML=alamat;
document.getElementById("oMenu").innerHTML=namaMenu;
document.getElementById("oMinuman").innerHTML=namaMinuman;
document.getElementById("oJumlah").innerHTML=jumlah;
document.getElementById("oBayar").innerHTML=pembayaran;

document.getElementById("oMakanan").innerHTML=totalMakanan.toLocaleString('id-ID');
document.getElementById("oMinumanTotal").innerHTML=totalMinuman.toLocaleString('id-ID');
document.getElementById("oBelanja").innerHTML=totalBelanja.toLocaleString('id-ID');
document.getElementById("oDiskon").innerHTML=diskon.toLocaleString('id-ID');
document.getElementById("oBayarTotal").innerHTML=totalBayar.toLocaleString('id-ID');

}

</script>

</body>
</html>
