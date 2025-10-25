import { Tyrax } from "../src/tyrux/main.js";
import { Ctr } from "../src/ctr/ctr.js";
import { Twal } from "../src/ctr/twal.js";
import CtrTable from "../src/ctr/CtrTable.js";

const tableBody = document.getElementById("result-table");
let counter = 0;

let table = CtrTable.init("#attendance");

addEventListener("DOMContentLoaded", ()=>{
showAttendance();
});


function showAttendance(){
Tyrax.get({
    url: "attendance/get",
    response: (send)=>{
let data = send.data;
data.forEach(col => {
  table.add_row([
    col.firstname,
    col.lastname,
    col.course,
    col.section
  ])  
});
    }
})
}

function addToTable(data) {
    counter++;
    const row = document.createElement("tr");
    const time = new Date().toLocaleTimeString();
    row.innerHTML = `
        <td>${counter}</td>
        <td>${data}</td>
        <td>${time}</td>
      `;

    // Remove "No data yet" message if exists
    if (counter === 1) tableBody.innerHTML = "";
    tableBody.prepend(row);
}

const html5QrCode = new Html5Qrcode("reader");
function onScanSuccess(decodedText) {
    Tyrax.post({
        url: "attendance/add",
        request: { id: decodedText },
        response: (send) => {
            if(send.code == 200){
                Twal.ok("Record added").then(() => Ctr.reload());
            }else{
                Twal.err(send.message).then(() => Ctr.reload());
            }
        }
    })
    addToTable(decodedText);
    html5QrCode.stop();
    //setTimeout(() => { location.reload() }, 1000);
}

function onScanError(error) {
    // Optional: console.log(error);
}

// Initialize scanner

html5QrCode.start(
  { facingMode: "environment" },
  { fps: 10, qrbox: { width: 250, height: 250 } },
  onScanSuccess,
  onScanError
).then(() => {
  const videoElement = document.querySelector("#reader video");
  if (videoElement) {
    videoElement.style.transform = "scaleX(1)"; // or scaleX(-1)
  }
});
