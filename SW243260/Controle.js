function isAlpha(ch) {
    let i=0;
    while (i<ch.length && ("A"<=ch[i].toUpperCase()<="Z" || "0"<=ch[i]<="9")) {
        i++;
    }
    return i>=ch.length;
}
function verifm(ch) {
    const ch1=ch.substring(0,ch.indexOf("@"));
    const ch2=ch.substring(ch.indexOf("@")+1,ch.indexOf("."));
    let ch3=ch.substring(ch.indexOf(".")+1);
    if (ch1.length<3 || ch2.length<3) {
        return false;
    }
    if (isAlpha(ch1)==false||isAlpha(ch2)==false) {
        return false;
    }
    if (ch3.length<2||ch3.length>4) {
        return false;
    }
    ch3=ch3.toUpperCase();
    let i=0;
    while (i<ch3.length&& "A"<=ch3[i] && ch3[i]<="Z") {
        i++;
    }
    return i>=ch3.length;
}
function verif2(ch) {
    let S=0;
    let s=0;
    let c=0;
    for (let i = 0; i <= ch.length; i++) {
        console.log(ch[i]);
        if ("A"<=ch[i]&&ch[i]<="Z") {
            S++;
        }
        else if ("a"<=ch[i]&&ch[i]<="z") {
            s++;
        }
        else if ("0"<=ch[i]&&ch[i]<="9") {
            c++;
        }
    }
    if (S==0|| s==0|| c==0) {
        return false;
    }
    return true;
}
function test() {
    const mail=document.getElementById('mail').value;
    const mdp=document.getElementById('mdp').value;
    const genre=document.getElementById('g').value;
    const c1=document.getElementById('1o').checked;
    const c2=document.getElementById('1n').checked;
    const c3=document.getElementById('1s').checked;
    const c4=document.getElementById('2o').checked;
    const c5=document.getElementById('2n').checked;
    const c6=document.getElementById('2s').checked;
    const c7=document.getElementById('3o').checked;
    const c8=document.getElementById('3n').checked;
    const c9=document.getElementById('3s').checked;
    if (mail.length>50||verifm(mail)==false) {
        alert("Email invalide !");
        return false;
    }
    if (mdp.length!=6|| verif2(mdp)==false) {
        alert("Mot de passe invalide");
        return false;
    }
    if (genre=="") {
        alert("Sélectionnez votre genre !");
        return false;
    }
    if (c1==false&&c2==false&&c3==false) {
        alert("Choisissez une reponse pour la question n°1");
        return false;
    }
    if (c4==false&&c5==false&&c6==false) {
        alert("Choisissez une reponse pour la question n°2");
        return false;
    }
    if (c7==false&&c8==false&&c9==false) {
        alert("Choisissez une reponse pour la question n°3");
        return false;
    }
}
function test2() {
    const th=document.getElementById("th").value;
    if (th=="") {
        alert("choisissez un thème");
        return false;
    }
    return true;
}