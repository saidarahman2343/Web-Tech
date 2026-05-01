const taxRate = 0.05;

const priceInput = document.getElementById("price");
const discountInput = document.getElementById("discount");
const finalPriceBox = document.getElementById("finalPrice");

priceInput.addEventListener("input", calculate);
discountInput.addEventListener("input", calculate);

function calculate(){

    let price = parseFloat(priceInput.value);
    let discount = parseFloat(discountInput.value);

    if(price < 0){
        price = 0;
        priceInput.value = 0;
    }

    if(discount < 0){
        discount = 0;
        discountInput.value = 0;
    }

    if(discount > 100){
        discount = 100;
        discountInput.value = 100;
    }

    let discountAmount = price * (discount/100);

    let discountedPrice = price - discountAmount;

    let tax = discountedPrice * taxRate;

    let finalPrice = discountedPrice + tax;

    finalPriceBox.value = finalPrice.toFixed(2);

    if(finalPrice < 500 && finalPrice > 0){
        alert("You unlocked a Budget Deal!");
    }
}