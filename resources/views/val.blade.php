<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Love Proposal 💖</title>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

<style>

body{
margin:0;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:radial-gradient(circle,#ffb3d9,#ff3b7a);
font-family:system-ui;
overflow:hidden;
}

.heart-bg span{
position:absolute;
font-size:22px;
animation:float 6s linear infinite;
opacity:.5;
}

@keyframes float{
0%{transform:translateY(100vh)}
100%{transform:translateY(-10vh)}
}

.card{
width:340px;
background:white;
border-radius:25px;
padding:25px;
text-align:center;
box-shadow:0 20px 40px rgba(0,0,0,.3);
animation:pop .7s ease;
z-index:2;
}

@keyframes pop{
from{transform:scale(.7)}
to{transform:scale(1)}
}

.logo{
font-size:60px;
animation:pulse 1s infinite alternate;
}

@keyframes pulse{
to{transform:scale(1.15)}
}

.zone{height:160px;position:relative}

button{
padding:14px 30px;
border-radius:30px;
border:none;
font-size:16px;
font-weight:600;
cursor:pointer;
}

#yes{
background:#ff3b7a;
color:white;
animation:pulse 1s infinite alternate;
}

#no{
background:#ddd;
position:absolute;
left:60%;
top:60%;
}

input{
width:100%;
padding:12px;
border-radius:12px;
border:1px solid #ddd;
margin-top:10px;
}

.send{
margin-top:12px;
background:#ff3b7a;
color:white;
width:100%;
}

#after,#final{display:none}

.big{
font-size:80px;
animation:pulse 1s infinite alternate;
}

</style>
</head>

<body>

<div class="heart-bg" id="bg"></div>

<div class="card">

<div class="logo">❤️</div>

<h2 id="text"></h2>

<div class="zone" id="zone">
<button id="yes">Yes</button>
<button id="no">No</button>
</div>

<div id="after">
<p>You just made my heart yours 💕</p>
<input id="phone" placeholder="Your mobile number 📱" maxlength="10">
<button class="send" onclick="send()">Send</button>
</div>

<div id="final">
<div class="big">💖</div>
<p>I’ll call you soon baby 😘</p>
</div>

</div>

<script>

const msg="Lokesh will you be my Valentine ?";
let i=0;
const h=document.getElementById("text");

(function type(){
if(i<msg.length){
h.innerHTML+=msg.charAt(i++);
setTimeout(type,80);
}
})();

const no=document.getElementById("no");
const zone=document.getElementById("zone");

no.onmouseover=()=>{
no.style.left=Math.random()*120+"px";
no.style.top=Math.random()*120+"px";
}

document.getElementById("yes").onclick=()=>{
zone.style.display="none";
document.getElementById("after").style.display="block";
confetti();
}

function send(){

fetch("/send-number",{
method:"POST",
headers:{
"Content-Type":"application/json",
"X-CSRF-TOKEN":"{{ csrf_token() }}"
},
body:JSON.stringify({phone:phone.value})
});

document.getElementById("after").style.display="none";
document.getElementById("final").style.display="block";

confetti();
}

function confetti(){
const end=Date.now()+2000;
(function f(){
confettiInstance({
particleCount:15,
spread:360,
origin:{x:Math.random(),y:Math.random()},
colors:['#ff3b7a','#ffd1e6','#fff']
});
if(Date.now()<end)requestAnimationFrame(f);
})();
}

const confettiInstance=confetti.create(document.body,{resize:true});

for(let i=0;i<25;i++){
let s=document.createElement("span");
s.innerHTML="❤️";
s.style.left=Math.random()*100+"vw";
s.style.animationDuration=3+Math.random()*4+"s";
document.getElementById("bg").appendChild(s);
}

</script>

</body>
</html>
