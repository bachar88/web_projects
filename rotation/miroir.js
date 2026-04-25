function rotation(c) {
    const car=String.fromCharCode(97+(c.charCodeAt(0)-97+13)%26);
    return car;
}
function miroir(ch) {
    if (ch=="") {
        return "";
    }
    else {
        return ch[ch.length-1]+miroir(ch.substr(0,ch.length-1));
    }
}
function estValide(ch){
    let i=0;
    while (i<ch.length && "a"<=ch[i] && "z">=ch[i]) {
        i++;
    }
    return i>=ch.length;
}
function crypter() {
    const ch=document.getElementById('ch').value;
    const msg=document.getElementById('msg');
    if ( ch=="") {
        msg.textContent="Veuillez introduire une chaine";
    }
    else if (!estValide(ch) || ch.length>=10) {
        msg.textContent="Introduire une chaine alphabétique";
    }
    else {
        let ch1="";
        for (let i = 0; i < ch.length; i++) {
            ch1=ch1+rotation(ch[i]);
        }
        const ch2=miroir(ch1);
        msg.textContent="La chaine cryptée est : "+ch2;
    }
    return false;
}