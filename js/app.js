let cart = [];
let total = 0;

function toggleCart() {
    document.getElementById("cart").classList.toggle("active");
}

function addToCart(name, price) {
    cart.push({ name, price });
    renderCart();
}

function renderCart() {
    const items = document.getElementById("cartItems");
    const totalHTML = document.getElementById("total");

    if (!items) return;

    items.innerHTML = "";
    total = 0;

    cart.forEach(p => {
        const div = document.createElement("div");
        div.innerText = `${p.name} - U$S ${p.price}`;
        items.appendChild(div);
        total += p.price;
    });

    totalHTML.innerText = total;
}

/* 🔌 LISTO PARA BACKEND FUTURO

fetch('/api/products')
fetch('/api/login')
fetch('/api/orders')

*/
