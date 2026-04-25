const topp = document.getElementById('topp');
const mid = document.getElementById('mid');
const bot = document.getElementById('bot');
const f = document.getElementById('f');
const msg1 = document.getElementById('msg1');
const msg2 = document.getElementById('msg2');
const msg3 = document.getElementById('msg3');
function make() {
    msg1.textContent=topp.value;
    msg2.textContent=mid.value;
    msg3.textContent=bot.value;
}

f.addEventListener('input',make);