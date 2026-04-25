function verif1() {
    const num=document.getElementById("num").value;
    const nom=document.getElementById("nom").value;
    const prenom= document.getElementById("prenom").value;
    const g1=document.getElementById("g1").checked;
    const g2=document.getElementById("g2").checked;
    if (g1 || g2) {
        return false;
    }
    if (num.length!=8) {
        return false;
    }
    if (num[2]!="/") {
        return false;
    }
    let i=0;
    while (i<num.length) {
        if (i!=2){
            if ("0"<=num[i]<="9") {
                i++;
            }
            else {
                return false;
            }
        }
    }
    if (!(3<=nom.length<=20)&&(3<=prenom.length<=20)) {
        return false ;
    }
    return true;
}
function verif2() {
    const num=document.getElementById("num").value;
    const mod=document.getElementById("mod").value;
    const sec=Number(document.getElementById("sec").value);
    const con=Number(document.getElementById("con").value);
    const conf=Number(document.getElementById("conf").value);
    const ok=document.getElementById("ok").checked;
    if (ok==false){
        return false;
    }
    if (num.length!=8) {
        return false;
    }
    if (num[2]!="/") {
        return false;
    }
    let i=0;
    while (i<num.length) {
        if (i!=2){
            if ("0"<=num[i]<="9") {
                i++;
            }
            else {
                return false;
            }
        }
    }
    if (mod=="") {
        return false;
    }
    if (sec>5||sec>1) {
        return false;
    }
    if (con>5||con>1) {
        return false;
    }
    if (conf>5||conf>1) {
        return false;
    }
    return true;
}