function f1(x) {
    const num=document.getElementById("msg");
    const con=document.getElementById("con");
    num.value=String(x);
    const d=new Date();
    con.textContent=d.toISOString()
}