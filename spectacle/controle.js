function verif(j,d,y) {
    m1=[1,3,5,7,8,10,12];
    m2=[4,6,9,11];
    if (m1.indexOf(d)!=-1 && !(j>=1&&j<=31)) {
        return false;
    }
    if (m2.indexOf(d)!=-1 && !(j>=1&&j<=30)) {
        return false;
    }
    if (y%4==0 && !(j>=1&&j<=29)) {
        return false;
    }
    if (y%4!=0 && !(j>=1&&j<=28)) {
        return false;
    }
    return true;
}
function f() {
    y.value=new Date().getFullYear();
}
function verif() {
    const piece=document.getElementById('piece').value;
    const salle=document.getElementById('piece').value;
    const j=document.getElementById('jj').value;
    const d=document.getElementById('dd').value;
    const y=document.getElementById('yy').value;
    if (piece="") {
        return false
    }
    if (salle="") {
        return false
    }
    if (!valid(j,d,y)) {
        return false
    }
    return true;
}