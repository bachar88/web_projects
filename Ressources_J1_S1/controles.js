function verif1() {
    const cat=document.getElementById('cat').value;
    const desc=document.getElementById('desc').value;
    const s=document.getElementById('S').checked;
    const m=document.getElementById('M').checked;
    const l=document.getElementById('L').checked;
    const xl=document.getElementById('XL').checked;
    const prix=document.getElementById('prix').value;
    if (cat=="") {
        return false;
    }
    if (!(s||m||l||xl)) {
       return false; 
    }
    if (!(desc.length<=100)&&(desc.length>=10)) {
        return false;
    }
    if (!((toUpperCase(desc[0])<="Z")&&(toUpperCase(desc[0])>="A")&&(toUpperCase(desc[(ch.length)-1])>="A")&&(toUpperCase(desc[(ch.length)-1])<="Z"))  ){
        return false;
    }
    if (prix<100 || prix>2000) {
        return false;
    }
    return true;
}
function verif2() {
    const code=document.getElementById('code').value;
    const cin=document.getElementById('cin').value;
    const dur=document.getElementById('dur').value;
    if (Number(code)<1) {
        return false;
    }
    if (cin.length!=8 || (cin[0]!="0" && cin[0]!="1")) {
        return false;
    }
    if (Number(dur)<1 || Number(dur)>4) {
        return false;
    }
    return true;
}