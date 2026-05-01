function downloadTicket(){
    html2canvas(document.getElementById("ticket-container")).then(canvas => {
        let link = document.createElement("a");
        link.download = "SmartZooTicket.jpg";
        link.href = canvas.toDataURL("image/jpeg", 1.0);
        link.click();
    });
}
