const operator = document.getElementById("operator");
const secondField = document.getElementById("secondField");

function toggleField(){
    if(operator.value === "sqrt"){
        secondField.style.display = "none";
    } else {
        secondField.style.display = "block";
    }
}

operator.addEventListener("change", toggleField);
window.onload = toggleField;
