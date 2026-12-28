document.documentElement.classList.add("js");
const T={"loc": "fr-FR", "add": "Ajouter", "empty": "Votre panier est vide.", "wa": "Bonjour, je souhaite commander :", "ref": "Commande n°", "cl": "Client", "dl": "Table ou adresse", "need": "Indiquez votre nom et votre téléphone pour passer la commande.", "sent": "Envoyez le message dans WhatsApp pour valider. Référence :", "send": "Envoi en cours…", "err": "Une erreur est survenue, veuillez réessayer.", "okord": "Commande envoyée ! Référence :", "okres": "Demande envoyée ! Référence :", "inf": "Bonjour, je souhaite des informations sur le restaurant La Montana.", "rs": "Demande de réservation :", "ok": "Merci ! Nous vous confirmons rapidement votre réservation.", "addr": "Yopougon, près du Palais de Justice, Abidjan", "cats": {"all": "Tout", "s": "Entrées", "m": "Plats", "d": "Desserts", "b": "Boissons"}, "dish": {"s1": ["Tartare de bœuf", "Couteau, jaune confit, câpres et toasts dorés"], "s2": ["Saint-Jacques snackées", "Purée de plantain, beurre noisette et citron vert"], "m1": ["Filet de bœuf Rossini", "Foie gras poêlé, jus truffé, pommes fondantes"], "m2": ["Capitaine rôti", "Beurre blanc au gingembre, légumes de saison"], "m3": ["Risotto aux champignons", "Parmesan 24 mois et huile de truffe"], "d1": ["Fondant au chocolat", "Cœur coulant, glace vanille"], "d2": ["Tarte fine à l’ananas", "Ananas rôti, caramel au rhum, crème légère"], "b1": ["Bissap signature", "Hibiscus, menthe fraîche et zeste d’orange"]}, "gal": ["La salle", "Le passe", "La cave", "La terrasse", "Le dessert", "Le chef"], "q": [["Une table d’exception, un service d’une grande délicatesse. Nous y reviendrons.", "Aminata K."], ["Le filet Rossini est tout simplement parfait, et l’ambiance est superbe.", "Jean-Marc D."], ["Le lieu idéal pour un dîner d’affaires ou une soirée en amoureux.", "Sarah L."]]},CFG={wa:"2250700000000",cur:"FCFA"};
const $=s=>document.querySelector(s),fmt=n=>n.toLocaleString(T.loc)+" "+CFG.cur;
const D=[["s1","s",6500],["s2","s",8000],["m1","m",16500],["m2","m",14000],["m3","m",12000],["d1","d",5500],["d2","d",6000],["b1","b",3500]];
let cart={};try{cart=JSON.parse(localStorage.getItem("montana")||"{}")}catch(e){}
const save=()=>{try{localStorage.setItem("montana",JSON.stringify(cart))}catch(e){}};
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}}),{threshold:.15});
const mqg=document.querySelector(".mqg");if(mqg)mqg.after(mqg.cloneNode(true));
const watch=()=>document.querySelectorAll(".reveal:not(.in)").forEach((el,i)=>{el.style.setProperty("--d",(i%4)*.1+"s");io.observe(el)});
function menu(c){
  $("#grid").innerHTML=D.filter(x=>c==="all"||x[1]===c).map(x=>`<article class="dish reveal"><div class="ph" style="--img:url(img/${x[0]}.jpg)" role="img" aria-label="${T.dish[x[0]][0]}"></div><div class="dt"><h3>${T.dish[x[0]][0]}</h3><p>${T.dish[x[0]][1]}</p><div class="row"><b>${fmt(x[2])}</b><button class="btn sm" data-add="${x[0]}">${T.add}</button></div></div></article>`).join("");
  document.querySelectorAll(".chip").forEach(b=>b.setAttribute("aria-pressed",String(b.dataset.c===c)));watch();
}
$("#chips").innerHTML=Object.keys(T.cats).map(k=>`<button class="chip" data-c="${k}">${T.cats[k]}</button>`).join("");
$("#gal").innerHTML=T.gal.map((g,i)=>`<figure class="g reveal" style="margin:0"><div class="ph" style="--img:url(img/g${i+1}.jpg)" role="img" aria-label="${g}"></div><span>${g}</span></figure>`).join("");
$("#sl").innerHTML=T.q.map((q,i)=>`<blockquote class="sl${i?"":" on"}" style="margin:0"><p>${q[0]}</p><cite>${q[1]}</cite></blockquote>`).join("");
$("#dots").innerHTML=T.q.map((q,i)=>`<button aria-label="${i+1}" aria-current="${i===0}"></button>`).join("");
let cur=0,timer;const slides=document.querySelectorAll(".sl"),dots=document.querySelectorAll("#dots button");
function go(i){cur=(i+slides.length)%slides.length;slides.forEach((s,k)=>s.classList.toggle("on",k===cur));dots.forEach((d,k)=>d.setAttribute("aria-current",String(k===cur)))}
const run=()=>{clearInterval(timer);timer=setInterval(()=>go(cur+1),5500)};
dots.forEach((d,i)=>d.onclick=()=>{go(i);run()});$("#sl").onmouseenter=()=>clearInterval(timer);$("#sl").onmouseleave=run;run();
let lastN=null;
function draw(){
  const ids=Object.keys(cart),n=ids.reduce((s,i)=>s+cart[i],0),price=id=>D.find(x=>x[0]===id)[2];
  $("#count").textContent=n;$("#count").hidden=!n;
  if(lastN!==null&&n!==lastN){const c=$("#count");c.classList.remove("pop");void c.offsetWidth;c.classList.add("pop")}lastN=n;
  $("#items").innerHTML=ids.length?ids.map(id=>`<div class="ci"><span>${T.dish[id][0]}</span><b>${fmt(price(id)*cart[id])}</b><span class="q"><button data-dec="${id}" aria-label="-">-</button><span>${cart[id]}</span><button data-inc="${id}" aria-label="+">+</button></span></div>`).join(""):`<p>${T.empty}</p>`;
  const total=ids.reduce((s,id)=>s+price(id)*cart[id],0);$("#total").textContent=fmt(total);
  $("#order").style.opacity=ids.length?1:.4;$("#omsg").textContent="";save();
}
const drawer=t=>{$("#drawer").classList.toggle("open",t);$("#ov").classList.toggle("open",t)};
document.addEventListener("click",e=>{
  const b=e.target.closest("[data-add],[data-inc],[data-dec],[data-c]");
  if(b){if(b.dataset.c)return menu(b.dataset.c);
    const id=b.dataset.add||b.dataset.inc||b.dataset.dec;
    if(b.dataset.dec){cart[id]--;if(cart[id]<1)delete cart[id]}else cart[id]=(cart[id]||0)+1;
    draw();if(b.dataset.add)drawer(true)}
  if(e.target.closest("#cartbtn"))drawer(true);
  if(e.target.closest("#ov,#close"))drawer(false);
  if(e.target.closest("#clear")){cart={};draw()}
  if(e.target.closest("nav a"))$("nav").classList.remove("open");
});
document.addEventListener("keydown",e=>{if(e.key==="Escape")drawer(false)});
$("#order").onclick=async()=>{
  const ids=Object.keys(cart);if(!ids.length)return;
  const n=$("#cn").value.trim(),t=$("#ct").value.trim(),d=$("#cd").value.trim();
  if(!n||!t){$("#omsg").textContent=T.need;(n?$("#ct"):$("#cn")).focus();return}
  const price=id=>D.find(x=>x[0]===id)[2];
  const items=ids.map(id=>({id,nom:T.dish[id][0],qte:cart[id],prix:price(id)}));
  const total=items.reduce((s,i)=>s+i.prix*i.qte,0);
  const btn=$("#order");btn.disabled=true;$("#omsg").textContent=T.send;
  try{
    const r=await fetch("commandes.php",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({nom:n,tel:t,adresse:d,items})});
    const j=await r.json();
    if(!r.ok||!j.ok){console.error("commande.php",r.status,j);$("#omsg").textContent=(j&&j.error)||T.err;throw 0}
    cart={};draw();
    $("#omsg").textContent=T.okord+" "+j.ref+" — "+fmt(j.total||total);
  }catch(e){if(e!==0)console.error(e);$("#omsg").textContent=T.err}
  btn.disabled=false;
};
$("#burger").onclick=()=>$("nav").classList.toggle("open");
const hbg=$(".hbg"),hd=$("header");
addEventListener("scroll",()=>{hd.classList.toggle("solid",scrollY>40);hbg.style.setProperty("--py",scrollY*.25+"px")},{passive:true});
$("#date").min=new Date().toISOString().slice(0,10);
$("#rf").onsubmit=async e=>{e.preventDefault();const f=e.target,v=n=>f.elements[n].value.trim();
  const btn=f.querySelector("button");btn.disabled=true;$("#okmsg").textContent=T.send;
  try{
    const r=await fetch("reservations.php",{method:"POST",headers:{"Content-Type":"application/json"},
      body:JSON.stringify({nom:v("nom"),tel:v("tel"),date:v("date"),heure:v("heure"),pers:+v("pers")||2,note:v("note")})});
    const j=await r.json();
    if(!r.ok||!j.ok){console.error("reservations.php",r.status,j);$("#omsg").textContent=(j&&j.error)||T.err;throw 0}
    $("#okmsg").textContent=T.okres+" "+j.ref+" — "+T.ok;f.reset();
  }catch(err){if(err!==0)console.error(err);$("#okmsg").textContent=T.err}
  btn.disabled=false};
$("#mapb").href="https://www.google.com/maps/search/?api=1&query="+encodeURIComponent(T.addr);
$("#wafloat").href="https://wa.me/"+CFG.wa+"?text="+encodeURIComponent(T.inf);
const pg=$("#progress"),hideLoader=()=>$("#loader").classList.add("hide");
addEventListener("load",()=>setTimeout(hideLoader,500));setTimeout(hideLoader,3000);
const updPg=()=>{const h=document.documentElement;pg.style.transform="scaleX("+(h.scrollTop/Math.max(1,h.scrollHeight-h.clientHeight))+")"};
addEventListener("scroll",updPg,{passive:true});updPg();
const tt=$("#totop");addEventListener("scroll",()=>tt.classList.toggle("show",scrollY>600),{passive:true});tt.onclick=e=>{e.preventDefault();scrollTo({top:0,behavior:"smooth"})};
const heroEl=document.querySelector(".hero");
if(heroEl&&!matchMedia("(prefers-reduced-motion: reduce)").matches){
  heroEl.addEventListener("mousemove",e=>{const r=heroEl.getBoundingClientRect();
    heroEl.style.setProperty("--dx",(e.clientX-r.left-r.width/2)+"px");
    heroEl.style.setProperty("--dy",(e.clientY-r.top-r.height/2)+"px")});
}
if(!matchMedia("(prefers-reduced-motion: reduce)").matches){
  document.querySelectorAll(".btn").forEach(b=>{
    let tx=0,ty=0,cx=0,cy=0,raf=null;
    const loop=()=>{cx+=(tx-cx)*.16;cy+=(ty-cy)*.16;b.style.transform=`translate(${cx}px,${cy}px)`;
      if(Math.abs(tx-cx)+Math.abs(ty-cy)>.05)raf=requestAnimationFrame(loop);else{raf=null;b.style.transform=""}};
    b.addEventListener("mousemove",e=>{const r=b.getBoundingClientRect();
      tx=(e.clientX-r.left-r.width/2)*.12;ty=(e.clientY-r.top-r.height/2)*.3;if(!raf)raf=requestAnimationFrame(loop)});
    b.addEventListener("mouseleave",()=>{tx=ty=0;if(!raf)raf=requestAnimationFrame(loop)});
  });
}
menu("all");draw();watch();
