function code() {
    const type=document.getElementById('type').value;
    const prc=document.getElementById('prc').value;
    const mat=document.getElementById('mat').value;
    const dt1=document.getElementById('dt').value;
    const email=document.getElementById('email').value;
    if (type=="") {
        alert("Erreur");
        return false;
    }
    if (type=="Autre" && ["A1","A","B","B+E","C","C+E","D","D+E","D+E","D1","H"].indexOf(prc)==-1) {
        alert("Erreur");
        return false;
    }
    if (mat.length<6 || mat.length>12 || nbch(mat)!=(mat.length)/2) {
        alert("Erreur");
        return false;
    }
    if (!(alfnum(mat))) {
        alert("Erreur");
        return false;
    }
    const cur_date=new Date();
    const dt=new Date(dt1);
    if (dt>cur_date) {
        alert("Erreur");
        return false;
    }
    if (email.indexOf("@")==-1 || !(isalfnum(email.substring(0,email.indexOf("@")))) || (email.substring(0,email.indexOf("@"))).length<3 || !(email.substring(email.indexOf("@"),email.indexOf("."))) || (email.substring(email.indexOf("@"),email.indexOf("."))).length<3 || !(email.substring(email.indexOf("."),email.length)) || email.indexOf(".")==-1 || ((email.substring(email.indexOf("."),email.length)).length!=2 && (email.substring(email.indexOf("."),email.length)).length==3)) {
        alert("Erreur");
        return false;
    }
    return true;
}
function activer(){
    const type=document.getElementById('type').value;
    const prc=document.getElementById('prc');
    if (type=="Autre") {
        prc.removeAttribute("disabled");
    }
    else{
        prc.setAttribute("disabled","");
    }
}
function init() {
    const date=document.getElementById('dt').value;
    const dt1= new Date();
    const dt=dt1.toISOString().substring(0,10);
    date.value=dt;
}