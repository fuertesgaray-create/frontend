<?php
$API = "https://psiquiatriaapi-production.up.railway.app";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ERP Psiquiatría</title>

<style>
body { font-family: Arial; background:#0f172a; color:white; margin:0;}
header { background:#1e293b; padding:15px; text-align:center; color:#facc15; }
button { margin:5px; padding:10px; background:#facc15; border:none; cursor:pointer; }
.container { padding:20px; }
.card { background:#1e293b; padding:10px; margin:10px 0; border-radius:8px; }
input { padding:5px; margin:5px; }
.error { background:red; padding:10px; }
.success { background:green; padding:10px; }
</style>

</head>
<body>

<header>🧠 ERP Psiquiatría Completo</header>

<div class="container">

<!-- BOTONES -->
<button onclick="test()">🔌 Test API</button>
<button onclick="citas()">📅 Citas</button>
<button onclick="consultas()">🩺 Consultas</button>
<button onclick="tratamientos()">💊 Tratamientos</button>
<button onclick="recetas()">📋 Recetas</button>
<button onclick="derivaciones()">🔀 Derivaciones</button>
<button onclick="join2()">📊 Join 2</button>
<button onclick="join3()">📊 Join 3</button>

<div id="contenido"></div>

</div>

<script>
const API = "<?= $API ?>";

// ================= TEST =================
async function test(){
 try{
   let r = await fetch(API + "/api/Citas");
   if(!r.ok) throw new Error(r.status);
   contenido.innerHTML="<div class='success'>API OK</div>";
 }catch(e){
   contenido.innerHTML="<div class='error'>Error conexión</div>";
 }
}

// ================= CITAS =================
async function citas(){
 let r = await fetch(API + "/api/Citas");
 let d = await r.json();

 let html="<h2>CITAS</h2>";

 d.forEach(x=>{
  html+=`
  <div class="card">
    ${x.codigo} - ${x.codigoPaciente} - ${x.codigoPsiquiatra}
    <br>${x.fecha}
    <br>${x.estado}
    <br><button onclick="eliminar('${x.codigo}')">Eliminar</button>
  </div>`;
 });

 html+=`
 <h3>Agregar</h3>
 <input id="c1" placeholder="Codigo">
 <input id="c2" placeholder="Paciente">
 <input id="c3" placeholder="Psiquiatra">
 <input id="c4" type="datetime-local">
 <button onclick="addCita()">Guardar</button>
 `;

 contenido.innerHTML=html;
}

async function addCita(){
 await fetch(API+"/api/Citas",{
  method:"POST",
  headers:{'Content-Type':'application/json'},
  body:JSON.stringify({
    codigo:c1.value,
    codigoPaciente:c2.value,
    codigoPsiquiatra:c3.value,
    fecha:c4.value
  })
 });
 citas();
}

async function eliminar(cod){
 await fetch(API+"/api/Citas/"+cod,{method:"DELETE"});
 citas();
}

// ================= CONSULTAS =================
async function consultas(){
 let r=await fetch(API+"/api/Consultas");
 let d=await r.json();

 let html="<h2>CONSULTAS</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  ${x.codigo} - ${x.codigoCita}
  <br>${x.observacion}
  </div>`;
 });

 html+=`
 <h3>Agregar</h3>
 <input id="co1" placeholder="Codigo">
 <input id="co2" placeholder="Cita">
 <input id="co3" placeholder="Observacion">
 <button onclick="addConsulta()">Guardar</button>
 `;

 contenido.innerHTML=html;
}

async function addConsulta(){
 await fetch(API+"/api/Consultas",{
  method:"POST",
  headers:{'Content-Type':'application/json'},
  body:JSON.stringify({
    codigo:co1.value,
    codigoCita:co2.value,
    observacion:co3.value
  })
 });
 consultas();
}

// ================= TRATAMIENTOS =================
async function tratamientos(){
 let r=await fetch(API+"/api/Tratamientos");
 let d=await r.json();

 let html="<h2>TRATAMIENTOS</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  ${x.codigo} - ${x.codigoConsulta}
  <br>${x.descripcion}
  </div>`;
 });

 html+=`
 <input id="t1" placeholder="Codigo">
 <input id="t2" placeholder="Consulta">
 <input id="t3" placeholder="Descripcion">
 <button onclick="addTratamiento()">Guardar</button>
 `;

 contenido.innerHTML=html;
}

async function addTratamiento(){
 await fetch(API+"/api/Tratamientos",{
  method:"POST",
  headers:{'Content-Type':'application/json'},
  body:JSON.stringify({
    codigo:t1.value,
    codigoConsulta:t2.value,
    descripcion:t3.value
  })
 });
 tratamientos();
}

// ================= RECETAS =================
async function recetas(){
 let r=await fetch(API+"/api/Recetas");
 let d=await r.json();

 let html="<h2>RECETAS</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  ${x.codigo} - ${x.codigoTratamiento}
  <br>${x.codigoMedicamento}
  <br>${x.dosis}
  </div>`;
 });

 html+=`
 <input id="r1" placeholder="Codigo">
 <input id="r2" placeholder="Tratamiento">
 <input id="r3" placeholder="Medicamento">
 <input id="r4" placeholder="Dosis">
 <button onclick="addReceta()">Guardar</button>
 `;

 contenido.innerHTML=html;
}

async function addReceta(){
 await fetch(API+"/api/Recetas",{
  method:"POST",
  headers:{'Content-Type':'application/json'},
  body:JSON.stringify({
    codigo:r1.value,
    codigoTratamiento:r2.value,
    codigoMedicamento:r3.value,
    dosis:r4.value
  })
 });
 recetas();
}

// ================= DERIVACIONES =================
async function derivaciones(){
 let r=await fetch(API+"/api/Derivaciones");
 let d=await r.json();

 let html="<h2>DERIVACIONES</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  ${x.codigo} - ${x.codigoPaciente}
  <br>${x.especialidadOrigen} → ${x.especialidadDestino}
  </div>`;
 });

 html+=`
 <input id="d1" placeholder="Codigo">
 <input id="d2" placeholder="Paciente">
 <input id="d3" placeholder="Origen">
 <input id="d4" placeholder="Destino">
 <input id="d5" type="datetime-local">
 <button onclick="addDerivacion()">Guardar</button>
 `;

 contenido.innerHTML=html;
}

async function addDerivacion(){
 await fetch(API+"/api/Derivaciones",{
  method:"POST",
  headers:{'Content-Type':'application/json'},
  body:JSON.stringify({
    codigo:d1.value,
    codigoPaciente:d2.value,
    especialidadOrigen:d3.value,
    especialidadDestino:d4.value,
    fecha:d5.value
  })
 });
 derivaciones();
}

// ================= REPORTES =================
async function join2(){
 let r=await fetch(API+"/api/Reportes/join2");
 let d=await r.json();

 let html="<h2>JOIN 2</h2>";
 d.forEach(x=>{
  html+=`<div class="card">${JSON.stringify(x)}</div>`;
 });

 contenido.innerHTML=html;
}

async function join3(){
 let r=await fetch(API+"/api/Reportes/join3");
 let d=await r.json();

 let html="<h2>JOIN 3</h2>";
 d.forEach(x=>{
  html+=`<div class="card">${JSON.stringify(x)}</div>`;
 });

 contenido.innerHTML=html;
}

</script>

</body>
</html>