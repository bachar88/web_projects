//un module permettant de vérifier si une chaine passée en paramètre est composée seulement par des lettres et des espaces
function AlphaEspace(ch)
{
    ch=ch.toUpperCase()
    i=0
    ok=true
    while (ok && i<ch.length)
    {
        if(ch.charAt(i)>="A" && ch.charAt(i)<="Z" || ch.charAt(i)==" ")
        {
            i=i+1
        }
        else
        {
            ok=false
        }
    }
    return ok
}

function verif1()
{
    const sta=document.getElementById('stat').value;
    const reg=document.getElementById('reg').value;
    const dt=document.getElementById('dt').value;
    const time=document.getElementById('tt').value;
    const mag=document.getElementById('mag').value;
    const lat=document.getElementById('lat').value;
    const long=document.getElementById('lon').value;
    if (sta=="") {
        alert("selectionnez une station");
        return false;
    }
    if (reg=="" || reg.length>50 || AlphaEspace(reg)==false) {
        alert("region inmpossible");
        return false;
    }
    const date=new Date();
    const date1=date.toISOString();
    if (dt==""||dt>(date1.substring(0,10))) {
        alert("date indéfinie");
        return false;
    }
    if (dt==date1.substring(0,10)) {
        if (time==""||time>date1.substring(11,16)) {
            alert("heure indéfinie");
            return false;
        }
    }
    if (Number(mag)<1|| Number(mag)>10||(mag.substring(mag.indexOf(".")+1)).length>1) {
        alert("magnitude indéfinie");
        return false;
    }
    if (Number(lat)<=0 || (lat.substring(lat.indexOf(".")+1)).length>2) {
        alert("latitude indéfinie");
        return false;
    }
    if (Number(long)<=0 || (long.substring(long.indexOf(".")+1)).length>2) {
        alert("longitude indéfinie");
        return false;
    }
        //Compléter le reste de la fonction
    return true;
}

function verif2()
{
    const station=document.getElementById('station').value;
    const a1=document.getElementById('a1').checked;      
    const a2=document.getElementById('a2').checked;      
    const a3=document.getElementById('a3').checked;            
        //Compléter le reste de la fonction

    resultat=true
    if(station=="")
    {
        alert("la sélection d'une station est obligatoire");
        resultat=false;
    }
    if (a1==false &&a2==false &&a3==false ) {
        alert("la sélection d'une année est obligatoire");
        resultat=false;
    }

        //Compléter le reste de la fonction

    return resultat
}