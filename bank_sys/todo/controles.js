function isDigit(account) {
  for (let i = 0; i < account.length; i++) {
    const valid = (account[i] >= "0" && account[i] <= "9");
    if (!valid) {
      return false;
    }
  }
  return true;
}

function isAlpha(ch) {
  for (let i = 0; i < ch.length; i++) {
    const valid = (ch[i] >= "A" && ch[i] <= "Z") ||
      (ch[i] >= "a" && ch[i] <= "z") || (ch[i] == ' ');
    if (!valid) {
      return false;
    }
  }
  return true;
}


function verifCompte() {
  // TODO
  const date=document.getElementById("sdt").value;
  if (date=="") {
    return false;
  }
  return true;
}

function fillDates() {
  // TODO
  const dt= new Date();
  const date = "01/"+String((dt.getMonth)+1)+"/"+String(dt.getFullYear) ;
  console.log(date);
  const dd=document.getElementById("sdt");
  dd.value=date;
}

function verifCIN() {
  // TODO
  const cin=document.getElementById('numcin-prefix').value;
  if (cin[0]=="0" || cin[0]=="1") {
    return true;
  }
  return false;
}

function verifInfosCompte() {
  // TODO
  const cin=document.getElementById("numcin").value;
  const nom=document.getElementById("nom").value;
  const prenom=document.getElementById("prenom").value;
  const tel=document.getElementById("tel").value;
  const t1=document.getElementById("typecpt-1").checked;
  const t2=document.getElementById("typecpt-2").checked;
  const mnt=Number(document.getElementById("mnt").value);
  if (cin.length!=8 || isDigit(cin)==false) {
    return false;
  }
  if (isAlpha(nom)==false || isAlpha(prenom)==false || nom.length<3|| prenom.length<3) {
    return false ;
  }
  if (tel.length!=8 || isDigit(tel)==false || tel[0] in ["0","1","3","6","7","8"]) {
    return false;
  }
  if (!t1 && !t2) {
    return false;
  }
  if (mnt<=10) {
    return false;
  }
  return true;
}
function typeOperationChanged() {
  // TODO
  const type=document.getElementById("typeop").value;
  console.log(type);
  const num=document.getElementById("compte-dest");
  if (type=="VIR") {
    num.style.display="inline";
  }
  else{
    num.style.display="none";
  }
}

function verifOpCompte() {
  // TODO
  const num=document.getElementById("numcpt").value;
  const type=document.getElementById("typeop").value;
  const mnt=document.getElementById("mnt").value;
  if (num.length!=5) {
    return false;
  }
  if (type=="") {
    return false;
  }
  if (mnt.isDigit()==false || Number(mnt)<=0) {
    return false;
  }
  if (type=="VIR") {
    const numv=document.getElementById("numcpt-vir").value;
    if (numv.length!=5) {
      return false;
    }
  }
  return true;
}