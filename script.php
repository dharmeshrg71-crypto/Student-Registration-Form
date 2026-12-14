<?php
header("Content-Type: application/javascript");
?>

document.addEventListener("DOMContentLoaded", function () {
    const address = document.getElementById("address");
    const addressCount = document.getElementById("addressCount");

    if (address && addressCount) {
        address.addEventListener("input", function () {
            let count = address.value.length;
            addressCount.textContent = count + " characters";
        });
    }
});
