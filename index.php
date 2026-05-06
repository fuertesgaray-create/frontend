<?php
$API = "https://psiquiatriaapi-production.up.railway.app";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ERP Psiquiatría</title>

<style>
body {
    font-family: Arial;
    background:#0f172a;
    color:white;
    margin:0;
    display:flex;
    justify-content:center;
}

.main {
    width:900px;
    padding:20px;
}

header {
    text-align:center;
    padding:20px;
    font-size:24px;
    color:#facc15;
}

.menu {
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:10px;
    margin-bottom:20px;
}

button {
    padding:10px 15px;
    border:none;
    border-radius:6px;
    background:#facc15;
    cursor:pointer;
    font-weight:bold;
}

button:hover {
    background:#eab308;
}

.card {
    background:#1e293b;
    padding:15px;
    margin:10px 0;
    border-radius:10px;
}

input {
    padding:8px;
    margin:5px;
    border-radius:6px;
    border:none;
}

.form {
    background:#020617;
    padding:10px;
    border-radius:10px;
    margin-top:10px;
}

.success { background:green; padding:10px; }
.error { background:red; padding:10px; }
</style>
</head>

<body>

<div class="main">

<header>🧠 ERP Psiquiatría</header>

<div class="menu">
<button onclick="test()">🔌 Test</button>
<button onclick="citas()">📅 Citas</button>
<button onclick="consultas()">🩺 Consultas</button>
<button onclick="tratamientos()">💊 Tratamientos</button>
<button onclick="recetas()">📋 Recetas</button>
<button onclick="derivaciones()">🔀 Derivaciones</button>
<button onclick="join2()">📊 Join 2</button>
<button onclick="join3()">📊 Join 3</button>
</div>

<div id="contenido"></div>

</div>

<script>
const API = "<?= $API ?>";

// ================= TEST =================
async function test(){
 try{
   let r = await fetch(API + "/api/Citas");
   if(!r.ok) throw new Error(r.status);
   contenido.innerHTML="<div class='success'>✅ API Conectada</div>";
 }catch(e){
   contenido.innerHTML="<div class='error'>❌ Error conexión</div>";
 }
}

// ================= CITAS =================
async function citas(){
 let r = await fetch(API+"/api/Citas");
 let d = await r.json();

 let html="<h2>CITAS</h2>";

 d.forEach(x=>{
  html+=`
  <div class="card">
    <b>${x.codigo}</b><br>
    Paciente: ${x.codigoPaciente}<br>
    Psiquiatra: ${x.codigoPsiquiatra}<br>
    Fecha: ${new Date(x.fecha).toLocaleString()}<br>
    Estado: ${x.estado}
    <br><button onclick="eliminar('${x.codigo}')">Eliminar</button>
  </div>`;
 });

 html+=`
 <div class="form">
 <h3>Agregar Cita</h3>
 <input id="c1" placeholder="Codigo">
 <input id="c2" placeholder="Paciente">
 <input id="c3" placeholder="Psiquiatra">
 <input id="c4" type="datetime-local">
 <button onclick="addCita()">Guardar</button>
 </div>
 `;

 contenido.innerHTML=html;
}

// ✔️ FIX COMPLETO
async function addCita(){
 try{
  const data = {
    codigo: c1.value,
    codigoPaciente: c2.value,
    codigoPsiquiatra: c3.value,
    fecha: new Date(c4.value).toISOString()
  };

  console.log("Enviando:", data);

  let res = await fetch(API+"/api/Citas",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
  });

  let txt = await res.text();

  if(!res.ok) throw new Error(txt);

  alert("✅ Guardado");
  citas();

 }catch(e){
  console.error(e);
  alert("❌ Error: "+e.message);
 }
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
  <b>${x.codigo}</b><br>
  Cita: ${x.codigoCita}<br>
  Obs: ${x.observacion}
  </div>`;
 });

 html+=`
 <div class="form">
 <h3>Agregar Consulta</h3>
 <input id="co1" placeholder="Codigo">
 <input id="co2" placeholder="Codigo Cita">
 <input id="co3" placeholder="Observacion">
 <button onclick="addConsulta()">Guardar</button>
 </div>
 `;

 contenido.innerHTML=html;
}

async function addConsulta(){
 try{
  let res = await fetch(API+"/api/Consultas",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      codigo: co1.value,
      codigoCita: co2.value,
      observacion: co3.value
    })
  });

  let txt = await res.text();
  if(!res.ok) throw new Error(txt);

  alert("✅ Consulta guardada");
  consultas();

 }catch(e){
  alert("❌ Error: "+e.message);
 }
}

// ================= TRATAMIENTOS =================
async function tratamientos(){
 let r=await fetch(API+"/api/Tratamientos");
 let d=await r.json();

 let html="<h2>TRATAMIENTOS</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  <b>${x.codigo}</b><br>
  Consulta: ${x.codigoConsulta}<br>
  ${x.descripcion}
  </div>`;
 });

 html+=`
 <div class="form">
 <h3>Agregar Tratamiento</h3>
 <input id="t1" placeholder="Codigo">
 <input id="t2" placeholder="Codigo Consulta">
 <input id="t3" placeholder="Descripcion">
 <button onclick="addTratamiento()">Guardar</button>
 </div>
 `;

 contenido.innerHTML=html;
}

async function addTratamiento(){
 try{
  let res = await fetch(API+"/api/Tratamientos",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      codigo: t1.value,
      codigoConsulta: t2.value,
      descripcion: t3.value
    })
  });

  let txt = await res.text();
  if(!res.ok) throw new Error(txt);

  alert("✅ Tratamiento guardado");
  tratamientos();

 }catch(e){
  alert("❌ Error: "+e.message);
 }
}

// ================= RECETAS =================
async function recetas(){
 let r=await fetch(API+"/api/Recetas");
 let d=await r.json();

 let html="<h2>RECETAS</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  <b>${x.codigo}</b><br>
  Tratamiento: ${x.codigoTratamiento}<br>
  Medicamento: ${x.codigoMedicamento}<br>
  Dosis: ${x.dosis}
  </div>`;
 });

 html+=`
 <div class="form">
 <h3>Agregar Receta</h3>
 <input id="r1" placeholder="Codigo">
 <input id="r2" placeholder="Tratamiento">
 <input id="r3" placeholder="Medicamento">
 <input id="r4" placeholder="Dosis">
 <button onclick="addReceta()">Guardar</button>
 </div>
 `;

 contenido.innerHTML=html;
}

async function addReceta(){
 try{
  let res = await fetch(API+"/api/Recetas",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      codigo: r1.value,
      codigoTratamiento: r2.value,
      codigoMedicamento: r3.value,
      dosis: r4.value
    })
  });

  let txt = await res.text();
  if(!res.ok) throw new Error(txt);

  alert("✅ Receta guardada");
  recetas();

 }catch(e){
  alert("❌ Error: "+e.message);
 }
}

// ================= DERIVACIONES =================
async function derivaciones(){
 let r=await fetch(API+"/api/Derivaciones");
 let d=await r.json();

 let html="<h2>DERIVACIONES</h2>";

 d.forEach(x=>{
  html+=`<div class="card">
  <b>${x.codigo}</b><br>
  Paciente: ${x.codigoPaciente}<br>
  ${x.especialidadOrigen} → ${x.especialidadDestino}
  </div>`;
 });

 html+=`
 <div class="form">
 <h3>Agregar Derivación</h3>
 <input id="d1" placeholder="Codigo">
 <input id="d2" placeholder="Paciente">
 <input id="d3" placeholder="Origen">
 <input id="d4" placeholder="Destino">
 <input id="d5" type="datetime-local">
 <button onclick="addDerivacion()">Guardar</button>
 </div>
 `;

 contenido.innerHTML=html;
}

async function addDerivacion(){
 try{
  let res = await fetch(API+"/api/Derivaciones",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      codigo: d1.value,
      codigoPaciente: d2.value,
      especialidadOrigen: d3.value,
      especialidadDestino: d4.value,
      fecha: new Date(d5.value).toISOString()
    })
  });

  let txt = await res.text();
  if(!res.ok) throw new Error(txt);

  alert("✅ Derivación guardada");
  derivaciones();

 }catch(e){
  alert("❌ Error: "+e.message);
 }
}

// ================= JOIN 2 =================
async function join2(){
 let r=await fetch(API+"/api/Reportes/join2");
 let d=await r.json();

 let html="<h2>JOIN 2</h2>";

 d.forEach(x=>{
  html+=`
  <div class="card">
    Cita: ${x.codigoCita}<br>
    Paciente: ${x.codigoPaciente}<br>
    Obs: ${x.observacion}<br>
    Fecha: ${new Date(x.fecha).toLocaleString()}
  </div>`;
 });

 contenido.innerHTML=html;
}

// ================= JOIN 3 =================
async function join3(){
 let r=await fetch(API+"/api/Reportes/join3");
 let d=await r.json();

 let html="<h2>JOIN 3</h2>";

 d.forEach(x=>{
  html+=`
  <div class="card">
    Cita: ${x.codigoCita}<br>
    Paciente: ${x.codigoPaciente}<br>
    Psiquiatra: ${x.codigoPsiquiatra}<br>
    Obs: ${x.observacion}<br>
    Tratamiento: ${x.tratamiento}<br>
    Fecha: ${new Date(x.fecha).toLocaleString()}
  </div>`;
 });

 contenido.innerHTML=html;
}

</script>

</body>
</html>