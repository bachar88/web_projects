function Test1() {
    const stat=document.getElementById("id").value;
    const saison=document.getElementById("saison").value;
    const temp=Number(document.getElementById("temp").value);
    const pluie=Number(document.getElementById("pluie").value);
    const a1=document.getElementById("a1").checked;
    const a2=document.getElementById("a2").checked;
    if (a2==false && a1==false) {
        return false;
    }
    if (stat=="" || saison=="") {
        return false; 
    }
    if (temp<-5 || temp>50) {
        return false;
    }
    if (pluie<0) {
        return false;
    }
    return true;
}
function Test2() {
    const stat=document.getElementById("stat").value;
    const d1=document.getElementById("d1").checked;
    const d2=document.getElementById("d2").checked;
    if (d1==false && d2==false) {
        return false;
    }
    if (stat=="") {
        return false;
    }
    return true;
}