function estSuccessionParfaite(m,n) {
    const ch=String(m)+String(n);
    const t= new Array(ch.length).fill(0);
    for (let i = 0; i < ch.length; i++) {
        t[i]=Number(ch[i]);    
    }
    let n1=t.length;
    let ok;
    do {
        ok=false;
        for (let i = 0; i < n1-1; i++) {
            if (t[i]>t[i+1]) {
                const aux=t[i];
                t[i]=t[i+1];
                t[i+1]=aux;
                ok=true
            }
           
        }
        n1--
    } while (n1>1&&ok==true );
    let k=0;
    let ok1=true;
    n1=t.length
    do {
        if (t[k]+1==t[k+1]) {
            k++;
        }
        else{
            ok1=false
        }
    } while (k<n1-2 && ok1==true );
    return ok1;
}
function verifier() {
    const m=Number(document.getElementById('m').value);
    const n=Number(document.getElementById('n').value);
    const msg=document.getElementById('msg');
    console.log(estSuccessionParfaite(m,n));
    if (m<0 || n<0) {
        msg.textContent="Veuillez introduire deux entiers positifs.";
    }
    else if (!estSuccessionParfaite(m,n)) {
        msg.textContent=String(m)+" et "+String(n)+" ne forment pas une succession parfaite.";
    }
    else{
        msg.textContent=String(m)+" et "+String(n)+" forment une succession parfaite.";
    }

    return false;
}