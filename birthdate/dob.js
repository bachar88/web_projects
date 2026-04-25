function numberdays(a,m){
    switch(m){
        case 0:case 2:case 4:case 6:case 7:case 9:case 11:
            return 31
        case 3:case 5:case 8:case 10:
            return 30
        case 1:
            return a%4==0?29:28
    }
}
function substractDates(dt1, dt2){
        let nm = (dt2.getFullYear() - dt1.getFullYear()) * 12 + (dt2.getMonth() - dt1.getMonth());
        let nj = dt2.getDate() - dt1.getDate();
        if (nj < 0) {
           nm--;
           nj += numberdays(dt1.getFullYear(), dt1.getMonth());
        }
        let na = Math.floor(nm / 12);
        nm = nm % 12;
        let t=[na,nm,nj]
        return t
}
function  nextBirthDate(dt){
    let currdate=new Date()
    let anniv=new Date(currdate.getFullYear(),dt.getMonth(),dt.getDate())
    if (anniv>currdate){
        return anniv
    }
    anniv.setFullYear(currdate.getFullYear()+1)
    return anniv
}
function compute(){
    const dayp=document.getElementById("day")
    const year=document.getElementById("year")
    const month=document.getElementById("month")
    const dat=document.getElementById("date")
    const anniv=document.getElementById("anniv")
    const anniv_jour=document.getElementById("anniv-jour")
    const dt1=document.getElementById("db").value
    const date=new Date(dt1);
    const dt2 = new Date();
    const next=nextBirthDate(date);
    let day=date.getDay();
    let days=["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"];
    dayp.textContent=days[day];
    let t=substractDates(date, dt2);
    year.textContent=t[0]
    month.textContent=t[1]
    dat.textContent=t[2]
    anniv.textContent=next.toLocaleDateString("fr-FR")
    const timeDifference = next - dt2;
    anniv_jour.textContent=Math.floor(timeDifference/(1000*60*60*24));
}