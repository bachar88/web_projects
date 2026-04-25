function NumDays(m,a) {
    switch (m) {
        case 0: case 2:case 4:case 6:case 7:case 9:case 11:
            return 31
    
        case 3:case 5:case 8:case 10:
            return 30;
        case 1:
            return a%4?29:28;
    }
}
function SubDates(dt1,dt2) {
    let nm=(dt1.getFullYear()-dt2.getFullYear())*12+(dt1.getMonth()-dt2.getMonth());
    let nj=dt1.getDate()-dt2.getDate();
    if (nj<0) {
        nm--;
        nj+=NumDays(dt1.getMonth(),dt1.getFullYear());
    }
    const na=Math.floor(nm/12);
    nm=nm%12;
    const t=[nj,nm,na];
    return t
}
function next(dt1,dt2) {
    let next=new Date(dt2.getFullYear(),dt1.getMonth(),dt1.getDate())
    if (next>dt2) {
        return anniv;
    }
    anniv.setFullYear(dt2.getFullYear()+1);
    return anniv;
}
function compute() {
    const dayp=document.getElementById("day");
    const year=document.getElementById("year");
    const month=document.getElementById("month");
    const dat=document.getElementById("date");
    const anniv=document.getElementById("anniv");
    const anniv_jour=document.getElementById("anniv-jour");
    const dt1=document.getElementById("db").value ;
    const curDate=new Date();
    const dt=new Date(dt1)
    const t1=["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"];
    dayp.textContent=t1[dt.getDay()];
    t=SubDays(dt1,curDate);
    dat.textContent=t[0];
    month.textContent=t[1];
    year.textContent=t[2];
    const next=next(dt1,curDate);
    anniv.textContent=next.toLocaleDateString("fr-FR");
    const diff=next-dt2;
    anniv_jour.textContent=Math.floor(diff/1000*60*60*24);
}     
